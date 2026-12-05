<?php

namespace app\modules\quanly\components;

use Yii;

/**
 * Client API Đồng hồ nước thông minh (api.donghonuocthongminh.vn).
 * Cấu hình tài khoản + danh sách đồng hồ: config/donghonuoc.php
 *
 * Ghi chú dữ liệu:
 * - Dữ liệu theo giờ; rec_date_time là giờ UTC (…Z), tham số start_date/end_date là ngày giờ VN.
 * - amount = chỉ số tổng (m³) tại thời điểm ghi.
 */
class DongHoNuocApi
{
    private static $config;

    public static function config()
    {
        if (self::$config === null) {
            self::$config = require Yii::getAlias('@app/config/donghonuoc.php');
        }
        return self::$config;
    }

    public static function stations()
    {
        return self::config()['stations'];
    }

    public static function timezone()
    {
        return new \DateTimeZone(self::config()['timezone']);
    }

    /** Dữ liệu theo giờ trong khoảng ngày (Y-m-d, giờ VN), sắp xếp tăng dần theo thời gian */
    public static function fetchFlow($customerId, $startDate, $endDate)
    {
        $res = self::request('/water-flows/water-flow-by-hour', [
            'start_date' => $startDate,
            'end_date' => $endDate,
            'customer_id' => $customerId,
        ]);
        $rows = $res['data']['data'] ?? [];
        usort($rows, function ($a, $b) {
            return strcmp($a['rec_date_time'], $b['rec_date_time']);
        });
        return $rows;
    }

    /**
     * Sản lượng theo ngày (m³) của 1 đồng hồ:
     *   sản lượng ngày D = chỉ số lúc 00:00 ngày D+1 − chỉ số lúc 00:00 ngày D (giờ VN).
     * Nếu thiếu bản ghi đúng 00:00 thì lấy bản ghi gần nhất sau đó trong vòng 3 giờ.
     * Ngày chưa kết thúc (hôm nay) tính tới bản ghi mới nhất và đánh dấu partial.
     *
     * @return array [Y-m-d => ['value' => float|null, 'partial' => bool]]
     */
    public static function dailyVolumes($customerId, $fromDate, $toDate)
    {
        $endFetch = (new \DateTime($toDate, self::timezone()))->modify('+1 day');
        $rows = self::fetchFlow($customerId, $fromDate, $endFetch->format('Y-m-d'));
        return self::computeDaily($rows, $fromDate, $toDate);
    }

    /**
     * Sản lượng theo ngày của tất cả đồng hồ trong khoảng ngày, cache theo từng tháng:
     * tháng đã qua (quá 2 ngày) cache 30 ngày, tháng hiện tại cache 5 phút.
     * Các tháng chưa có cache được gọi API song song.
     *
     * @return array [logger => [Y-m-d => ['value', 'partial']] | null nếu lỗi]
     */
    public static function dailyVolumesRange($fromDate, $toDate)
    {
        $tz = self::timezone();
        $cache = Yii::$app->cache;
        $today = new \DateTime('today', $tz);
        $months = [];
        for ($m = new \DateTime(substr($fromDate, 0, 7) . '-01', $tz); $m->format('Y-m') <= substr($toDate, 0, 7); $m->modify('+1 month')) {
            $months[] = $m->format('Y-m');
        }

        $monthData = [];   // [logger][Y-m] => daily|null
        $jobs = [];
        foreach (self::stations() as $st) {
            foreach ($months as $ym) {
                $key = 'dhn_m_' . $st['customer_id'] . '_' . $ym;
                $hit = $cache->get($key);
                if ($hit !== false) {
                    $monthData[$st['logger']][$ym] = $hit;
                    continue;
                }
                $first = new \DateTime($ym . '-01', $tz);
                $next = (clone $first)->modify('+1 month');
                $jobs[$st['logger'] . '|' . $ym] = [
                    'customer_id' => $st['customer_id'], 'key' => $key,
                    'first' => $first->format('Y-m-d'),
                    'last' => (clone $next)->modify('-1 day')->format('Y-m-d'),
                    'end_fetch' => min($next->format('Y-m-d'), (clone $today)->modify('+1 day')->format('Y-m-d')),
                    'closed' => $today >= (clone $next)->modify('+2 day'),
                ];
            }
        }

        if ($jobs) {
            $results = self::fetchFlowMulti(array_map(function ($j) {
                return [$j['customer_id'], $j['first'], $j['end_fetch']];
            }, $jobs));
            foreach ($jobs as $id => $j) {
                [$logger, $ym] = explode('|', $id);
                if ($results[$id] === null) {
                    $monthData[$logger][$ym] = null;
                    continue;
                }
                $daily = self::computeDaily($results[$id], $j['first'], $j['last']);
                $cache->set($j['key'], $daily, $j['closed'] ? 30 * 86400 : 300);
                $monthData[$logger][$ym] = $daily;
            }
        }

        $out = [];
        foreach (self::stations() as $st) {
            $lg = $st['logger'];
            $tinCayTu = $st['tin_cay_tu'] ?? null;   // số liệu trước ngày này không dùng (đồng hồ thay/reset)
            $res = [];
            foreach ($months as $ym) {
                $daily = $monthData[$lg][$ym] ?? null;
                if ($daily === null) { $res = null; break; }
                foreach ($daily as $day => $v) {
                    if ($day < $fromDate || $day > $toDate) continue;
                    $res[$day] = ($tinCayTu && $day < $tinCayTu) ? ['value' => null, 'partial' => false] : $v;
                }
            }
            $out[$lg] = $res;
        }
        return $out;
    }

    /**
     * Áp dụng quan hệ nguồn tổng (cấu hình 'tru_vung' trong config):
     * sản lượng vùng của đồng hồ nguồn = số đo của nó − tổng số đo các đồng hồ vùng con.
     *
     * @param array $series [logger => [key => ['value', 'partial']] | null]
     * @return array ['zones' => [logger => [key => ['value','partial','tong']]|null],
     *                'tong'  => [key => ['value','partial']]]  (tong = tổng đầu vào = các đồng hồ không nằm trong vùng con nào)
     */
    public static function applyZones(array $series, array $keys)
    {
        $stations = self::stations();
        $children = [];
        foreach ($stations as $st) {
            foreach ($st['tru_vung'] ?? [] as $lg) $children[$lg] = true;
        }

        $zones = [];
        foreach ($stations as $st) {
            $lg = $st['logger'];
            $own = $series[$lg] ?? null;
            if ($own === null) { $zones[$lg] = null; continue; }
            $tru = $st['tru_vung'] ?? [];
            $net = [];
            foreach ($keys as $k) {
                $v = $own[$k] ?? ['value' => null, 'partial' => false];
                $val = $v['value'];
                $partial = !empty($v['partial']);
                foreach ($tru as $sub) {
                    $sv = $series[$sub][$k] ?? null;
                    if ($val === null || $sv === null || $sv['value'] === null) { $val = null; break; }
                    $val -= $sv['value'];
                    $partial = $partial || !empty($sv['partial']);
                }
                $net[$k] = ['value' => $val === null ? null : round($val, 2), 'partial' => $partial, 'tong' => $v['value']];
            }
            $zones[$lg] = $net;
        }

        $tong = [];
        foreach ($keys as $k) {
            $val = 0; $partial = false;
            foreach ($stations as $st) {
                if (isset($children[$st['logger']])) continue;
                $v = $series[$st['logger']][$k] ?? null;
                if ($v === null || $v['value'] === null) { $val = null; break; }
                $val += $v['value'];
                $partial = $partial || !empty($v['partial']);
            }
            $tong[$k] = ['value' => $val === null ? null : round($val, 2), 'partial' => $partial];
        }
        return ['zones' => $zones, 'tong' => $tong];
    }

    /** Chỉ số (amount) tại thời điểm $ts hoặc bản ghi gần nhất sau đó trong vòng 3 giờ */
    public static function readingAt(array $points, $ts)
    {
        foreach ($points as $p) {
            if ($p[0] >= $ts && $p[0] < $ts + 3 * 3600) return $p[1];
            if ($p[0] >= $ts + 3 * 3600) break;
        }
        return null;
    }

    /** [[timestamp, amount]] tăng dần từ các bản ghi API (bỏ chỉ số âm, vd -1 khi đồng hồ lỗi/reset) */
    public static function amountPoints(array $rows)
    {
        $points = [];
        foreach ($rows as $r) {
            if (isset($r['amount']) && $r['amount'] !== null && $r['amount'] >= 0) {
                $points[] = [strtotime($r['rec_date_time']), (float)$r['amount']];
            }
        }
        return $points;
    }

    /** Tính sản lượng từng ngày từ bản ghi theo giờ (đã gồm bản ghi 00:00 của ngày sau $toDate) */
    public static function computeDaily(array $rows, $fromDate, $toDate)
    {
        $tz = self::timezone();
        $from = new \DateTime($fromDate . ' 00:00:00', $tz);
        $to = new \DateTime($toDate . ' 00:00:00', $tz);
        $points = self::amountPoints($rows);
        $last = $points ? end($points) : null;
        $now = time();

        $out = [];
        for ($d = clone $from; $d <= $to; $d->modify('+1 day')) {
            $t0 = $d->getTimestamp();
            $t1 = (clone $d)->modify('+1 day')->getTimestamp();
            $a0 = self::readingAt($points, $t0);
            $a1 = self::readingAt($points, $t1);
            $partial = false;
            if ($a1 === null && $t1 > $now && $last && $last[0] > $t0) {
                $a1 = $last[1];
                $partial = true;
            }
            // Chỉ số giảm trong ngày = đồng hồ bị reset/thay → không tính được sản lượng ngày đó
            $out[$d->format('Y-m-d')] = [
                'value' => ($a0 !== null && $a1 !== null && $a1 >= $a0) ? round($a1 - $a0, 2) : null,
                'partial' => $partial,
            ];
        }
        return $out;
    }

    /**
     * Gọi water-flow-by-hour song song (tối đa 6 kết nối cùng lúc).
     * @param array $jobs [id => [customer_id, start_date, end_date]]
     * @return array [id => rows đã sắp xếp | null nếu lỗi]
     */
    public static function fetchFlowMulti(array $jobs, $retry = true)
    {
        $cfg = self::config();
        $token = self::token();
        $out = [];
        $failed401 = [];

        foreach (array_chunk($jobs, 6, true) as $chunk) {
            $mh = curl_multi_init();
            $handles = [];
            foreach ($chunk as $id => [$cid, $start, $end]) {
                $ch = curl_init($cfg['base_url'] . '/water-flows/water-flow-by-hour?' . http_build_query([
                    'start_date' => $start, 'end_date' => $end, 'customer_id' => $cid,
                ]));
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_HTTPHEADER => ['Accept: application/json', 'Authorization: Bearer ' . $token],
                    CURLOPT_CONNECTTIMEOUT => 10,
                    CURLOPT_TIMEOUT => 60,
                ]);
                curl_multi_add_handle($mh, $ch);
                $handles[$id] = $ch;
            }
            do {
                $status = curl_multi_exec($mh, $running);
                if ($running) curl_multi_select($mh, 1.0);
            } while ($running && $status === CURLM_OK);

            foreach ($handles as $id => $ch) {
                $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                $body = curl_multi_getcontent($ch);
                curl_multi_remove_handle($mh, $ch);
                curl_close($ch);
                if ($code === 401) { $failed401[$id] = $chunk[$id]; continue; }
                if ($code !== 200) {
                    Yii::warning("DHN multi $id HTTP $code", __METHOD__);
                    $out[$id] = null;
                    continue;
                }
                $rows = (json_decode($body, true) ?: [])['data']['data'] ?? [];
                usort($rows, function ($a, $b) { return strcmp($a['rec_date_time'], $b['rec_date_time']); });
                $out[$id] = $rows;
            }
            curl_multi_close($mh);
        }

        if ($failed401) {
            if ($retry) {
                Yii::$app->cache->delete('dhn_token');
                $out = self::fetchFlowMulti($failed401, false) + $out;
            } else {
                foreach ($failed401 as $id => $_) $out[$id] = null;
            }
        }
        return $out;
    }

    /** GET có Bearer token; tự đăng nhập lại 1 lần nếu token hết hạn (401) */
    public static function request($path, array $query, $retry = true)
    {
        $cfg = self::config();
        [$code, $body] = self::http('GET', $cfg['base_url'] . $path . '?' . http_build_query($query), null, self::token());

        if ($code === 401 && $retry) {
            Yii::$app->cache->delete('dhn_token');
            return self::request($path, $query, false);
        }
        if ($code !== 200) {
            throw new \RuntimeException("HTTP $code: " . substr($body, 0, 200));
        }
        return json_decode($body, true) ?: [];
    }

    private static function token()
    {
        $token = Yii::$app->cache->get('dhn_token');
        if ($token) return $token;

        $cfg = self::config();
        [$code, $body] = self::http('POST', $cfg['base_url'] . '/auth/login', json_encode([
            'username' => $cfg['username'],
            'password' => $cfg['password'],
        ]));
        $data = json_decode($body, true);
        if (($code !== 200 && $code !== 201) || empty($data['access_token'])) {
            throw new \RuntimeException("Đăng nhập API đồng hồ nước thất bại (HTTP $code)");
        }
        $token = $data['access_token'];

        // Lấy hạn token từ JWT (exp), trừ hao 10 phút; mặc định 1 ngày
        $ttl = 86400;
        $payload = json_decode(base64_decode(strtr(explode('.', $token)[1] ?? '', '-_', '+/')), true);
        if (!empty($payload['exp'])) {
            $ttl = max(60, min($ttl, $payload['exp'] - time() - 600));
        }
        Yii::$app->cache->set('dhn_token', $token, $ttl);
        return $token;
    }

    private static function http($method, $url, $jsonBody = null, $token = null)
    {
        $headers = ['Accept: application/json'];
        if ($jsonBody !== null) $headers[] = 'Content-Type: application/json';
        if ($token) $headers[] = 'Authorization: Bearer ' . $token;

        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_CONNECTTIMEOUT => 10,
            CURLOPT_TIMEOUT => 30,
        ]);
        if ($jsonBody !== null) curl_setopt($ch, CURLOPT_POSTFIELDS, $jsonBody);
        $body = curl_exec($ch);
        if ($body === false) {
            $err = curl_error($ch);
            curl_close($ch);
            throw new \RuntimeException('cURL: ' . $err);
        }
        $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        return [$code, $body];
    }
}
