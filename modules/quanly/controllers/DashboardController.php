<?php

namespace app\modules\quanly\controllers;

use app\modules\quanly\base\QuanlyBaseController;

// Import tất cả các model quản lý
use app\modules\quanly\models\hocau\Nhamaynuoc;
use app\modules\quanly\models\hocau\Ongtruyendan;
use app\modules\quanly\models\hocau\Ongphanphoi;
use app\modules\quanly\models\hocau\Donghotong;
use app\modules\quanly\models\hocau\Donghonhamay;
use app\modules\quanly\models\hocau\Van;
use app\modules\quanly\models\hocau\Moinoi;
use app\modules\quanly\models\hocau\Hamkythuat;
use app\modules\quanly\models\hocau\Cocmoc;
use app\modules\quanly\models\hocau\Suco;

// Import danh mục cho biểu đồ
use app\modules\quanly\models\danhmuc\DmLoaiong;
use app\modules\quanly\models\danhmuc\DmSucoNguyennhan;
use app\modules\quanly\models\danhmuc\DmHieudongho;
use app\modules\quanly\models\danhmuc\DmTinhtrang;
use app\modules\quanly\models\danhmuc\DmLoaiham;
use app\modules\quanly\models\danhmuc\DmLoaimoinoi;

use app\modules\quanly\components\DongHoNuocApi;

use Yii;
use yii\helpers\Url;

class DashboardController extends QuanlyBaseController
{
    public function behaviors()
    {
        $behaviors = parent::behaviors();
        // Disable CSRF cho API endpoint (JS goi truc tiep)
        $behaviors['verifier'] = [
            'class' => \yii\filters\VerbFilter::class,
            'actions' => [
                'api-rt-custom' => ['GET', 'POST'],
            ],
        ];
        return $behaviors;
    }

    public function beforeAction($action)
    {
        if ($action->id === 'api-rt-custom') {
            Yii::$app->controller->enableCsrfValidation = false;
        }
        return parent::beforeAction($action);
    }

    public function actionIndex()
    {
        // --- PHẦN 1: KPI 10 ĐỐI TƯỢNG (STATUS = 1) ---
        if(Yii::$app->user->identity->id == 12){
            return $this->redirect('quanly/nhat-ky/bao-cao');
        }


        $cntNhaMay     = Nhamaynuoc::find()->where(['status' => 1])->count();
        $urlNhaMay     = Url::to(['hocau/nhamaynuoc/index']);

        $lenTruyenDan  = Ongtruyendan::find()->where(['status' => 1])->sum('shape_leng') ?? 0;
        $lenTruyenDan  = round($lenTruyenDan / 1000, 2);
        $urlTruyenDan  = Url::to(['hocau/ongtruyendan/index']);

        $lenPhanPhoi   = Ongphanphoi::find()->where(['status' => 1])->sum('shape_leng') ?? 0;
        $lenPhanPhoi   = round($lenPhanPhoi / 1000, 2);
        $urlPhanPhoi   = Url::to(['hocau/ongphanphoi/index']);

        $cntDHTong     = Donghotong::find()->where(['status' => 1])->count();
        $urlDHTong     = Url::to(['hocau/dongho-tong/index']);

        $cntDHKhuVuc   = Donghonhamay::find()->where(['status' => 1])->count();
        $urlDHKhuVuc   = Url::to(['hocau/donghonhamay/index']);

        $cntVan        = Van::find()->where(['status' => 1])->count();
        $urlVan        = Url::to(['hocau/van/index']);

        $cntMoiNoi     = Moinoi::find()->where(['status' => 1])->count();
        $urlMoiNoi     = Url::to(['hocau/moinoi/index']);

        $cntHam        = Hamkythuat::find()->where(['status' => 1])->count();
        $urlHam        = Url::to(['hocau/hamkythuat/index']);

        $cntCoc        = Cocmoc::find()->where(['status' => 1])->count();
        $urlCoc        = Url::to(['hocau/cocmoc/index']);

        $cntSuCo       = Suco::find()->where(['status' => 1])->count();
        $urlSuCo       = Url::to(['hocau/suco/index', 'SucoSearch[status]' => 1]);

        // --- PHẦN 2: DỮ LIỆU BIỂU ĐỒ (STATUS = 1) ---

        // CHART 1: VẬT LIỆU ỐNG PHÂN PHỐI
        $dmLoaiOng = DmLoaiong::find()->all();
        $pipeLabels = []; $pipeValues = []; $pipeIds = [];
        foreach ($dmLoaiOng as $loai) {
            $count = Ongphanphoi::find()
                ->where(['loaiong_id' => $loai->id, 'status' => 1])
                ->count();
            if ($count > 0) {
                $pipeLabels[] = $loai->ten;
                $pipeValues[] = $count;
                $pipeIds[] = $loai->id;
            }
        }

        // CHART 2: THỊ PHẦN ĐỒNG HỒ KHÁCH HÀNG
        $dmDongHo = DmHieudongho::find()->all();
        $meterLabels = []; $meterValues = []; $meterIds = [];
        foreach ($dmDongHo as $hieu) {
            $cnt = Donghonhamay::find()
                ->where(['hieudongho_id' => $hieu->id, 'status' => 1])
                ->count();
            if ($cnt > 0) {
                $meterLabels[] = $hieu->ten;
                $meterValues[] = $cnt;
                $meterIds[] = $hieu->id;
            }
        }

        // CHART 3: NGUYÊN NHÂN SỰ CỐ
        $dmNguyenNhan = DmSucoNguyennhan::find()->all();
        $incidentLabels = []; $incidentValues = []; $incidentIds = [];
        foreach ($dmNguyenNhan as $nn) {
            $cnt = Suco::find()
                ->where(['nguyennhansuco_id' => $nn->id, 'status' => 1])
                ->count();
            if ($cnt > 0) {
                $incidentLabels[] = $nn->ten;
                $incidentValues[] = $cnt;
                $incidentIds[] = $nn->id;
            }
        }

        // CHART 4: TÌNH TRẠNG VAN
        $dmTinhTrang = DmTinhtrang::find()->all();
        $valveLabels = []; $valveValues = []; $valveIds = [];
        foreach ($dmTinhTrang as $tt) {
            $cnt = Van::find()
                ->where(['tinhtrang_id' => $tt->id, 'status' => 1])
                ->count();
            if ($cnt > 0) {
                $valveLabels[] = $tt->ten;
                $valveValues[] = $cnt;
                $valveIds[] = $tt->id;
            }
        }

        // CHART 5: LOẠI HẦM KỸ THUẬT
        $dmLoaiHam = DmLoaiham::find()->all();
        $hamLabels = []; $hamValues = []; $hamIds = [];
        foreach ($dmLoaiHam as $lh) {
            $cnt = Hamkythuat::find()
                ->where(['loaiham_id' => $lh->id, 'status' => 1])
                ->count();
            if ($cnt > 0) {
                $hamLabels[] = $lh->ten;
                $hamValues[] = $cnt;
                $hamIds[] = $lh->id;
            }
        }

        // CHART 6: LOẠI MỐI NỐI
        $dmLoaiMoiNoi = DmLoaimoinoi::find()->all();
        $moinoiLabels = []; $moinoiValues = []; $moinoiIds = [];
        foreach ($dmLoaiMoiNoi as $mn) {
            $cnt = Moinoi::find()
                ->where(['loaimoinoi_id' => $mn->id, 'status' => 1])
                ->count();
            if ($cnt > 0) {
                $moinoiLabels[] = $mn->ten;
                $moinoiValues[] = $cnt;
                $moinoiIds[] = $mn->id;
            }
        }

        // BẢNG SỰ CỐ MỚI NHẤT (STATUS = 1)
        $recentIncidents = Suco::find()
            ->where(['status' => 1])
            ->with(['nguyennhansuco', 'loaisuco'])
            ->orderBy(['created_at' => SORT_DESC])
            ->limit(8)
            ->all();

        return $this->render('index1', [
            'cntNhaMay' => $cntNhaMay, 'urlNhaMay' => $urlNhaMay,
            'lenTruyenDan' => $lenTruyenDan, 'urlTruyenDan' => $urlTruyenDan,
            'lenPhanPhoi' => $lenPhanPhoi, 'urlPhanPhoi' => $urlPhanPhoi,
            'cntDHTong' => $cntDHTong, 'urlDHTong' => $urlDHTong,
            'cntDHKhuVuc' => $cntDHKhuVuc, 'urlDHKhuVuc' => $urlDHKhuVuc,
            'cntVan' => $cntVan, 'urlVan' => $urlVan,
            'cntMoiNoi' => $cntMoiNoi, 'urlMoiNoi' => $urlMoiNoi,
            'cntHam' => $cntHam, 'urlHam' => $urlHam,
            'cntCoc' => $cntCoc, 'urlCoc' => $urlCoc,
            'cntSuCo' => $cntSuCo, 'urlSuCo' => $urlSuCo,

            'pipeLabels' => json_encode($pipeLabels), 'pipeValues' => json_encode($pipeValues), 'pipeIds' => json_encode($pipeIds),
            'meterLabels' => json_encode($meterLabels), 'meterValues' => json_encode($meterValues), 'meterIds' => json_encode($meterIds),
            'incidentLabels' => json_encode($incidentLabels), 'incidentValues' => json_encode($incidentValues), 'incidentIds' => json_encode($incidentIds),
            'valveLabels' => json_encode($valveLabels), 'valveValues' => json_encode($valveValues), 'valveIds' => json_encode($valveIds),
            'hamLabels' => json_encode($hamLabels), 'hamValues' => json_encode($hamValues), 'hamIds' => json_encode($hamIds),
            'moinoiLabels' => json_encode($moinoiLabels), 'moinoiValues' => json_encode($moinoiValues), 'moinoiIds' => json_encode($moinoiIds),

            'recentIncidents' => $recentIncidents
        ]);
    }
    // ================================================================
    // BẢNG THEO DÕI SẢN LƯỢNG & THẤT THOÁT NƯỚC - CÁI SAO
    // Sản lượng phân vùng lấy từ đồng hồ IoT (donghonuocthongminh.vn),
    // số ĐH khách hàng + sản lượng KH nhập tay (bảng dhn_thatthoat_dongho, xem sql/dhn_thatthoat_dongho.sql).
    // Các chỉ tiêu thất thoát được tính ở phía trình duyệt để sửa ô nhập tay là thấy ngay.
    // ================================================================

    const TT_TABLE = 'dhn_thatthoat_dongho';

    /**
     * GET /quanly/dashboard/api-that-thoat?from=Y-m-d&to=Y-m-d
     * → {db_ready, days:[Y-m-d], stations:[{logger, ten, so_dongho_kh, san_luong_kh, volumes:{ngay:{value,partial}}, error?}]}
     */
    public function actionApiThatThoat($from = null, $to = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $tz = DongHoNuocApi::timezone();
        $today = new \DateTime('today', $tz);
        $isDate = function ($s) { return is_string($s) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $s); };
        $to = $isDate($to) ? $to : (clone $today)->modify('-1 day')->format('Y-m-d');
        $from = $isDate($from) ? $from : (new \DateTime($to, $tz))->modify('-1 day')->format('Y-m-d');
        if ($from > $to) [$from, $to] = [$to, $from];
        // Giới hạn 31 ngày, không lấy ngày tương lai
        if ($to > $today->format('Y-m-d')) $to = $today->format('Y-m-d');
        $minFrom = (new \DateTime($to, $tz))->modify('-30 day')->format('Y-m-d');
        if ($from < $minFrom) $from = $minFrom;

        $manual = $this->ttManualValues();
        $dbReady = $manual !== null;

        $days = [];
        for ($d = new \DateTime($from, $tz); $d->format('Y-m-d') <= $to; $d->modify('+1 day')) {
            $days[] = $d->format('Y-m-d');
        }

        // Sản lượng IoT theo ngày; D100 (nguồn tổng) trừ các vùng con theo cấu hình 'tru_vung'
        $zoned = DongHoNuocApi::applyZones(DongHoNuocApi::dailyVolumesRange($from, $to), $days)['zones'];

        $stations = [];
        foreach (DongHoNuocApi::stations() as $st) {
            $m = $manual[$st['logger']] ?? [];
            $item = [
                'logger' => $st['logger'],
                'ten' => $st['ten_ngan'] ?? $st['ten'],
                'ten_day_du' => $st['ten'],
                'so_dongho_kh' => isset($m['so_dongho_kh']) ? (int)$m['so_dongho_kh'] : null,
                'san_luong_kh' => isset($m['san_luong_kh']) ? (float)$m['san_luong_kh'] : null,
                'volumes' => $zoned[$st['logger']] ?? null,
            ];
            if ($item['volumes'] === null) $item['error'] = 'Không lấy được dữ liệu đồng hồ';
            if ($ghiChu = $this->dhnGhiChu($st)) $item['ghi_chu'] = $ghiChu;
            $stations[] = $item;
        }
        $this->dhnSortBySize($stations);

        return ['db_ready' => $dbReady, 'from' => $from, 'to' => $to, 'days' => $days, 'stations' => $stations];
    }

    /** "Đã trừ D80, D50, D40" cho đồng hồ nguồn tổng, null với đồng hồ thường */
    private function dhnGhiChu(array $st)
    {
        if (empty($st['tru_vung'])) return null;
        $byLogger = array_column(DongHoNuocApi::stations(), null, 'logger');
        $ten = [];
        foreach ($st['tru_vung'] as $lg) {
            $ten[] = preg_replace('/^Đồng hồ\s+/u', '', $byLogger[$lg]['ten_ngan'] ?? $lg);
        }
        return 'Đã trừ ' . implode(', ', $ten);
    }

    /** Sắp xếp theo cỡ đồng hồ (D40, D50, D80, D100) như file Excel; $desc = true thì ngược lại */
    private function dhnSortBySize(array &$items, $desc = false)
    {
        usort($items, function ($a, $b) use ($desc) {
            preg_match('/D(\d+)/', $a['ten'], $ma);
            preg_match('/D(\d+)/', $b['ten'], $mb);
            $c = ((int)($ma[1] ?? 0)) <=> ((int)($mb[1] ?? 0));
            return $desc ? -$c : $c;
        });
    }

    // ================================================================
    // SẢN LƯỢNG ĐỒNG HỒ PHÂN VÙNG CÁI SAO (thay khối SCADA Hồ Cốc)
    // ================================================================

    /** Trang riêng: sản lượng 4 đồng hồ phân vùng Cái Sao (dữ liệu lấy qua api-san-luong-dhn) */
    public function actionSanLuongDongHo()
    {
        return $this->render('san-luong-dong-ho');
    }

    /**
     * GET /quanly/dashboard/api-san-luong-dhn?mode=ngay|thang|nam|realtime&from=Y-m-d&to=Y-m-d
     *
     * ngay/thang/nam → {mode, from, to, periods:[{key,label,so_ngay}], tong:{values,partial},
     *                    zones:[{logger,ten,ten_day_du,ghi_chu?,values:[],partial:[],thieu:[],error?}]}
     *   Sản lượng kỳ = tổng sản lượng các ngày có số liệu; thieu = số ngày thiếu số liệu trong kỳ.
     * realtime → {mode, hours:[HH:00], tong:{...}, zones:[{..., flow_now, sl_tu_0h, last_update, hourly:[], flow:[]}]}
     */
    public function actionApiSanLuongDhn($mode = 'ngay', $from = null, $to = null)
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        if ($mode === 'realtime') return $this->dhnRealtime();

        $tz = DongHoNuocApi::timezone();
        $today = new \DateTime('today', $tz);
        $todayStr = $today->format('Y-m-d');
        $dataStart = DongHoNuocApi::config()['du_lieu_tu'] ?? '2025-01-01';
        $isDate = function ($s) { return is_string($s) && preg_match('/^\d{4}-\d{2}-\d{2}$/', $s); };

        // Mặc định & giới hạn từng chế độ
        if ($mode === 'thang') {
            $to = $isDate($to) ? $to : $todayStr;
            $from = $isDate($from) ? $from : (new \DateTime(substr($to, 0, 7) . '-01', $tz))->modify('-11 month')->format('Y-m-d');
            if ($from > $to) [$from, $to] = [$to, $from];
            $from = substr($from, 0, 7) . '-01';
            $to = (new \DateTime(substr($to, 0, 7) . '-01', $tz))->modify('+1 month -1 day')->format('Y-m-d');
            $min = (new \DateTime(substr($to, 0, 7) . '-01', $tz))->modify('-23 month')->format('Y-m-d');
        } elseif ($mode === 'nam') {
            $to = $isDate($to) ? $to : $todayStr;
            $from = $isDate($from) ? $from : $dataStart;
            if ($from > $to) [$from, $to] = [$to, $from];
            $from = substr($from, 0, 4) . '-01-01';
            $to = substr($to, 0, 4) . '-12-31';
            $min = (substr($to, 0, 4) - 4) . '-01-01';
        } else {
            $mode = 'ngay';
            $to = $isDate($to) ? $to : $todayStr;
            $from = $isDate($from) ? $from : (new \DateTime($to, $tz))->modify('-29 day')->format('Y-m-d');
            if ($from > $to) [$from, $to] = [$to, $from];
            $min = (new \DateTime($to, $tz))->modify('-91 day')->format('Y-m-d');
        }
        if ($from < $min) $from = $min;
        // Chỉ gọi API trong khoảng có dữ liệu, không lấy tương lai
        $qFrom = max($from, $dataStart);
        $qTo = min($to, $todayStr);

        $days = [];
        if ($qFrom <= $qTo) {
            for ($d = new \DateTime($qFrom, $tz); $d->format('Y-m-d') <= $qTo; $d->modify('+1 day')) {
                $days[] = $d->format('Y-m-d');
            }
        }
        $raw = $days ? DongHoNuocApi::dailyVolumesRange($qFrom, $qTo) : [];
        $zoned = DongHoNuocApi::applyZones($raw, $days);

        // Kỳ tổng hợp
        $periodOf = function ($day) use ($mode) {
            return $mode === 'ngay' ? $day : ($mode === 'thang' ? substr($day, 0, 7) : substr($day, 0, 4));
        };
        $periods = [];
        if ($mode === 'ngay') {
            for ($d = new \DateTime($from, $tz); $d->format('Y-m-d') <= $to; $d->modify('+1 day')) {
                $k = $d->format('Y-m-d');
                $periods[$k] = ['key' => $k, 'label' => $d->format('d/m'), 'so_ngay' => 0];
            }
        } elseif ($mode === 'thang') {
            for ($d = new \DateTime($from, $tz); $d->format('Y-m-d') <= $to; $d->modify('+1 month')) {
                $k = $d->format('Y-m');
                $periods[$k] = ['key' => $k, 'label' => $d->format('m/Y'), 'so_ngay' => 0];
            }
        } else {
            for ($y = (int)substr($from, 0, 4); $y <= (int)substr($to, 0, 4); $y++) {
                $periods[(string)$y] = ['key' => (string)$y, 'label' => 'Năm ' . $y, 'so_ngay' => 0];
            }
        }
        // Số ngày trong kỳ nằm trong khoảng có dữ liệu (không tính tương lai), dùng để tính trung bình/ngày
        foreach ($days as $day) {
            if (isset($periods[$periodOf($day)])) $periods[$periodOf($day)]['so_ngay']++;
        }

        // Cộng dồn chuỗi ngày [day => {value,partial}] theo kỳ
        $aggregate = function ($series) use ($periods, $days, $periodOf) {
            $vals = $part = $thieu = [];
            foreach ($periods as $k => $_) { $vals[$k] = null; $part[$k] = false; $thieu[$k] = 0; }
            foreach ($days as $day) {
                $k = $periodOf($day);
                if (!array_key_exists($k, $vals)) continue;
                $v = $series[$day] ?? null;
                if ($v === null || $v['value'] === null) { $thieu[$k]++; continue; }
                $vals[$k] = round(($vals[$k] ?? 0) + $v['value'], 2);
                $part[$k] = $part[$k] || !empty($v['partial']);
            }
            return ['values' => array_values($vals), 'partial' => array_values($part), 'thieu' => array_values($thieu)];
        };

        // So sánh cùng ngày: ngày mà cả 4 vùng đều có số liệu (cho biểu đồ tỷ trọng)
        $val = function ($lg, $day) use ($zoned) { return $zoned['zones'][$lg][$day]['value'] ?? null; };
        $commonDays = array_values(array_filter($days, function ($day) use ($val) {
            foreach (DongHoNuocApi::stations() as $st) {
                if ($val($st['logger'], $day) === null) return false;
            }
            return true;
        }));

        $zones = [];
        foreach (DongHoNuocApi::stations() as $st) {
            $lg = $st['logger'];
            $tongCung = $chung = 0;
            foreach ($days as $day) {
                $v = $val($lg, $day);
                if ($v !== null) $tongCung += $zoned['tong'][$day]['value'] ?? 0;
            }
            foreach ($commonDays as $day) $chung += $val($lg, $day);
            $z = [
                'logger' => $lg,
                'ten' => $st['ten_ngan'] ?? $st['ten'],
                'ten_day_du' => $st['ten'],
                'tong_cung_ngay' => round($tongCung, 2),   // tổng Cái Sao của những ngày vùng này có số liệu
                'sl_ngay_chung' => round($chung, 2),       // sản lượng vùng trong các ngày cả 4 vùng có số liệu
            ] + $aggregate($zoned['zones'][$lg] ?? []);
            if ($days && ($raw[$st['logger']] ?? null) === null) $z['error'] = 'Không lấy được dữ liệu đồng hồ';
            if ($ghiChu = $this->dhnGhiChu($st)) $z['ghi_chu'] = $ghiChu;
            $zones[] = $z;
        }
        $this->dhnSortBySize($zones, true);

        return [
            'mode' => $mode, 'from' => $from, 'to' => $to,
            'periods' => array_values($periods),
            'so_ngay_chung' => count($commonDays),
            'tong' => $aggregate($zoned['tong']),
            'zones' => $zones,
        ];
    }

    /** Realtime hôm nay: lưu lượng tức thời + sản lượng từng giờ của từng vùng (cache 2 phút) */
    private function dhnRealtime()
    {
        return Yii::$app->cache->getOrSet('dhn_dash_rt_v1', function () {
            $tz = DongHoNuocApi::timezone();
            $now = new \DateTime('now', $tz);
            $today = new \DateTime('today', $tz);
            $t0 = $today->getTimestamp();
            $curHour = (int)$now->format('G');

            $jobs = [];
            foreach (DongHoNuocApi::stations() as $st) {
                $jobs[$st['logger']] = [$st['customer_id'], (clone $today)->modify('-1 day')->format('Y-m-d'), $today->format('Y-m-d')];
            }
            $rows = DongHoNuocApi::fetchFlowMulti($jobs);

            $hours = $hourKeys = [];
            for ($h = 0; $h <= $curHour; $h++) { $hours[] = sprintf('%02d:00', $h); $hourKeys[] = $h; }

            $hourly = $flow = $now0h = $flowNow = $last = [];
            foreach (DongHoNuocApi::stations() as $st) {
                $lg = $st['logger'];
                if ($rows[$lg] === null) { $hourly[$lg] = $now0h[$lg] = $flowNow[$lg] = null; continue; }
                $points = DongHoNuocApi::amountPoints($rows[$lg]);
                // Sản lượng giờ h = chỉ số đầu giờ h+1 − chỉ số đầu giờ h (giờ hiện tại: tới bản ghi mới nhất)
                $lastP = $points ? end($points) : null;
                foreach ($hourKeys as $h) {
                    $a0 = $this->dhnExactAt($points, $t0 + $h * 3600);
                    $a1 = $this->dhnExactAt($points, $t0 + ($h + 1) * 3600);
                    $partial = false;
                    if ($a1 === null && $h === $curHour && $lastP && $lastP[0] > $t0 + $h * 3600) { $a1 = $lastP[1]; $partial = true; }
                    $hourly[$lg][$h] = ['value' => ($a0 !== null && $a1 !== null && $a1 >= $a0) ? round($a1 - $a0, 3) : null, 'partial' => $partial];
                }
                $a00 = DongHoNuocApi::readingAt($points, $t0);
                $now0h[$lg] = ['x' => ['value' => ($a00 !== null && $lastP && $lastP[1] >= $a00) ? round($lastP[1] - $a00, 2) : null, 'partial' => true]];

                $byHour = [];
                $lastRow = null;
                foreach ($rows[$lg] as $r) {
                    $ts = strtotime($r['rec_date_time']);
                    if ($ts >= $t0 && isset($r['short_l'])) {
                        $byHour[(int)(new \DateTime('@' . $ts))->setTimezone($tz)->format('G')] = (float)$r['short_l'];
                        $lastRow = $r;
                    }
                }
                $flow[$lg] = array_map(function ($h) use ($byHour) { return $byHour[$h] ?? null; }, $hourKeys);
                $flowNow[$lg] = ['x' => ['value' => $lastRow ? (float)$lastRow['short_l'] : null, 'partial' => false]];
                $last[$lg] = $lastRow['rec_date_time'] ?? null;
            }

            $zH = DongHoNuocApi::applyZones($hourly, $hourKeys);
            $z0 = DongHoNuocApi::applyZones($now0h, ['x']);
            $zF = DongHoNuocApi::applyZones($flowNow, ['x']);

            $zones = [];
            foreach (DongHoNuocApi::stations() as $st) {
                $lg = $st['logger'];
                $z = [
                    'logger' => $lg,
                    'ten' => $st['ten_ngan'] ?? $st['ten'],
                    'ten_day_du' => $st['ten'],
                    'last_update' => $last[$lg] ?? null,
                    'flow_now' => $zF['zones'][$lg]['x']['value'] ?? null,
                    'sl_tu_0h' => $z0['zones'][$lg]['x']['value'] ?? null,
                    'hourly' => $zH['zones'][$lg] ? array_values(array_column($zH['zones'][$lg], 'value')) : [],
                    'flow' => $flow[$lg] ?? [],
                ];
                if ($rows[$lg] === null) $z['error'] = 'Không lấy được dữ liệu đồng hồ';
                if ($ghiChu = $this->dhnGhiChu($st)) $z['ghi_chu'] = $ghiChu;
                $zones[] = $z;
            }
            $this->dhnSortBySize($zones, true);

            return [
                'mode' => 'realtime',
                'updated' => $now->format('c'),
                'hours' => $hours,
                'tong' => [
                    'flow_now' => $zF['tong']['x']['value'],
                    'sl_tu_0h' => $z0['tong']['x']['value'],
                    'hourly' => array_values(array_column($zH['tong'], 'value')),
                ],
                'zones' => $zones,
            ];
        }, 120);
    }

    /** Chỉ số tại đúng mốc giờ (cho phép lệch 10 phút) */
    private function dhnExactAt(array $points, $ts)
    {
        foreach ($points as $p) {
            if (abs($p[0] - $ts) <= 600) return $p[1];
            if ($p[0] > $ts + 600) break;
        }
        return null;
    }

    /**
     * POST /quanly/dashboard/luu-that-thoat
     * Body JSON: {rows:[{logger, so_dongho_kh, san_luong_kh}]}
     */
    public function actionLuuThatThoat()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;
        if (!Yii::$app->request->isPost) {
            Yii::$app->response->statusCode = 405;
            return ['success' => false, 'msg' => 'Method not allowed'];
        }
        if ($this->ttManualValues() === null) {
            Yii::$app->response->statusCode = 500;
            return ['success' => false, 'msg' => 'Chưa tạo bảng ' . self::TT_TABLE . ' (chạy file sql/dhn_thatthoat_dongho.sql)'];
        }

        $rows = Yii::$app->request->getBodyParam('rows', []);
        $validLoggers = array_column(DongHoNuocApi::stations(), 'logger');
        $toNum = function ($v, $int) {
            if ($v === null || $v === '') return null;
            if (!is_numeric($v) || $v < 0) throw new \InvalidArgumentException('Giá trị phải là số không âm');
            return $int ? (int)round($v) : round((float)$v, 2);
        };

        $db = Yii::$app->db;
        $tx = $db->beginTransaction();
        try {
            foreach ((array)$rows as $r) {
                $logger = $r['logger'] ?? '';
                if (!in_array($logger, $validLoggers, true)) continue;
                $db->createCommand()->upsert(self::TT_TABLE, [
                    'logger' => $logger,
                    'so_dongho_kh' => $toNum($r['so_dongho_kh'] ?? null, true),
                    'san_luong_kh' => $toNum($r['san_luong_kh'] ?? null, false),
                    'updated_at' => date('Y-m-d H:i:s'),
                    'updated_by' => Yii::$app->user->id,
                ])->execute();
            }
            $tx->commit();
        } catch (\InvalidArgumentException $e) {
            $tx->rollBack();
            Yii::$app->response->statusCode = 400;
            return ['success' => false, 'msg' => $e->getMessage()];
        } catch (\Throwable $e) {
            $tx->rollBack();
            Yii::error('Luu that thoat: ' . $e->getMessage(), __METHOD__);
            Yii::$app->response->statusCode = 500;
            return ['success' => false, 'msg' => 'Lỗi lưu dữ liệu'];
        }
        return ['success' => true];
    }

    /** Số liệu nhập tay theo logger; null nếu bảng chưa được tạo */
    private function ttManualValues()
    {
        $db = Yii::$app->db;
        if ($db->getTableSchema(self::TT_TABLE, true) === null) return null;
        $rows = $db->createCommand('SELECT logger, so_dongho_kh, san_luong_kh FROM ' . self::TT_TABLE)->queryAll();
        return array_column($rows, null, 'logger');
    }

    /**
     * actionApiRtCustom — GET: tra ve config, POST: luu/xoa
     * Route: /quanly/dashboard/api-rt-custom
     *
     * GET  → {"tbn":[{id,label,thu_tu},...], "nm":[...], "nt5":[...]}
     * POST → {"action":"add",    "card_id":"tbn","channel_id":"Wincc01_Level","label":"Mực Nước Hồ"}
     * POST → {"action":"delete", "card_id":"tbn","channel_id":"Wincc01_Level"}
     * POST → {"action":"reorder","card_id":"tbn","items":[{"channel_id":"...","thu_tu":0},...]}
     */
    public function actionApiRtCustom()
    {
        Yii::$app->response->format = \yii\web\Response::FORMAT_JSON;

        $db = Yii::$app->db;

        // ── GET: tra ve toan bo config ────────────────────────
        if (Yii::$app->request->isGet) {
            $rows = $db->createCommand(
                'SELECT card_id, channel_id, label, thu_tu
                 FROM rt_custom_config
                 ORDER BY card_id ASC, thu_tu ASC, id ASC'
            )->queryAll();

            $result = array('tbn' => array(), 'nm' => array(), 'nt5' => array());
            foreach ($rows as $row) {
                $cid = $row['card_id'];
                if (isset($result[$cid])) {
                    $result[$cid][] = array(
                        'id'    => $row['channel_id'],
                        'label' => $row['label'],
                    );
                }
            }
            return $result;
        }

        // ── POST: add / delete / reorder ──────────────────────
        if (Yii::$app->request->isPost) {
            $body    = Yii::$app->request->rawBody;
            $data    = json_decode($body, true);
            $action  = isset($data['action'])     ? trim($data['action'])     : '';
            $cardId  = isset($data['card_id'])     ? trim($data['card_id'])    : '';
            $chanId  = isset($data['channel_id']) ? trim($data['channel_id']) : '';
            $label   = isset($data['label'])       ? trim($data['label'])      : '';

            $validCards = array('tbn', 'nm', 'nt5');
            if (!in_array($cardId, $validCards)) {
                Yii::$app->response->statusCode = 400;
                return array('success' => false, 'msg' => 'card_id khong hop le');
            }

            if ($action === 'add') {
                if (empty($chanId) || empty($label)) {
                    Yii::$app->response->statusCode = 400;
                    return array('success' => false, 'msg' => 'Thieu channel_id hoac label');
                }
                // Validate channel_id: chi cho phep alphanumeric va underscore
                if (!preg_match('/^[a-zA-Z0-9_]+$/', $chanId)) {
                    Yii::$app->response->statusCode = 400;
                    return array('success' => false, 'msg' => 'channel_id khong hop le');
                }
                // thu_tu = max hien tai + 1
                $maxThuTu = (int)$db->createCommand(
                    'SELECT COALESCE(MAX(thu_tu), -1) FROM rt_custom_config WHERE card_id = :cid',
                    array(':cid' => $cardId)
                )->queryScalar();

                try {
                    $db->createCommand()->insert('rt_custom_config', array(
                        'card_id'    => $cardId,
                        'channel_id' => $chanId,
                        'label'      => mb_substr($label, 0, 100),
                        'thu_tu'     => $maxThuTu + 1,
                    ))->execute();
                    return array('success' => true);
                } catch (\Exception $e) {
                    // UNIQUE constraint: channel da ton tai trong card nay
                    Yii::$app->response->statusCode = 409;
                    return array('success' => false, 'msg' => 'Channel da co trong card nay');
                }
            }

            if ($action === 'delete') {
                if (empty($chanId)) {
                    Yii::$app->response->statusCode = 400;
                    return array('success' => false, 'msg' => 'Thieu channel_id');
                }
                $db->createCommand()->delete('rt_custom_config', array(
                    'card_id'    => $cardId,
                    'channel_id' => $chanId,
                ))->execute();
                return array('success' => true);
            }

            Yii::$app->response->statusCode = 400;
            return array('success' => false, 'msg' => 'action khong hop le');
        }

        Yii::$app->response->statusCode = 405;
        return array('success' => false, 'msg' => 'Method not allowed');
    }

}