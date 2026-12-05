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
        $tz = self::timezone();
        $from = new \DateTime($fromDate . ' 00:00:00', $tz);
        $to = new \DateTime($toDate . ' 00:00:00', $tz);
        $endFetch = (clone $to)->modify('+1 day');

        $rows = self::fetchFlow($customerId, $from->format('Y-m-d'), $endFetch->format('Y-m-d'));
        $points = [];
        foreach ($rows as $r) {
            if (isset($r['amount']) && $r['amount'] !== null) {
                $points[] = [strtotime($r['rec_date_time']), (float)$r['amount']];
            }
        }

        $readingAt = function ($ts) use ($points) {
            foreach ($points as $p) {
                if ($p[0] >= $ts && $p[0] < $ts + 3 * 3600) return $p[1];
                if ($p[0] >= $ts + 3 * 3600) break;
            }
            return null;
        };
        $last = $points ? end($points) : null;
        $now = time();

        $out = [];
        for ($d = clone $from; $d <= $to; $d->modify('+1 day')) {
            $t0 = $d->getTimestamp();
            $t1 = (clone $d)->modify('+1 day')->getTimestamp();
            $a0 = $readingAt($t0);
            $a1 = $readingAt($t1);
            $partial = false;
            if ($a1 === null && $t1 > $now && $last && $last[0] > $t0) {
                $a1 = $last[1];
                $partial = true;
            }
            $out[$d->format('Y-m-d')] = [
                'value' => ($a0 !== null && $a1 !== null) ? round($a1 - $a0, 2) : null,
                'partial' => $partial,
            ];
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
