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

        // Sản lượng IoT: cache 5 phút theo khoảng ngày
        $volumes = Yii::$app->cache->getOrSet('dhn_tt_' . $from . '_' . $to, function () use ($from, $to) {
            $res = [];
            foreach (DongHoNuocApi::stations() as $st) {
                try {
                    $res[$st['logger']] = DongHoNuocApi::dailyVolumes($st['customer_id'], $from, $to);
                } catch (\Throwable $e) {
                    Yii::warning('DHN that thoat ' . $st['logger'] . ': ' . $e->getMessage(), __METHOD__);
                    $res[$st['logger']] = null;
                }
            }
            return $res;
        }, 300);

        $days = [];
        for ($d = new \DateTime($from, $tz); $d->format('Y-m-d') <= $to; $d->modify('+1 day')) {
            $days[] = $d->format('Y-m-d');
        }

        $stations = [];
        foreach (DongHoNuocApi::stations() as $st) {
            $m = $manual[$st['logger']] ?? [];
            $item = [
                'logger' => $st['logger'],
                'ten' => $st['ten_ngan'] ?? $st['ten'],
                'ten_day_du' => $st['ten'],
                'so_dongho_kh' => isset($m['so_dongho_kh']) ? (int)$m['so_dongho_kh'] : null,
                'san_luong_kh' => isset($m['san_luong_kh']) ? (float)$m['san_luong_kh'] : null,
                'volumes' => $volumes[$st['logger']] ?? null,
            ];
            if ($item['volumes'] === null) $item['error'] = 'Không lấy được dữ liệu đồng hồ';
            $stations[] = $item;
        }

        // Đồng hồ nguồn tổng (cấu hình 'tru_vung'): SL vùng = SL đồng hồ − SL các đồng hồ vùng con nó cấp
        $byLogger = array_column(DongHoNuocApi::stations(), null, 'logger');
        foreach ($stations as &$item) {
            $tru = $byLogger[$item['logger']]['tru_vung'] ?? [];
            if (!$tru || $item['volumes'] === null) continue;
            $tenTru = [];
            foreach ($tru as $lg) $tenTru[] = preg_replace('/^Đồng hồ\s+/u', '', $byLogger[$lg]['ten_ngan'] ?? $lg);
            $item['ghi_chu'] = 'Đã trừ ' . implode(', ', $tenTru);
            $net = [];
            foreach ($days as $day) {
                $v = $item['volumes'][$day] ?? ['value' => null, 'partial' => false];
                $val = $v['value'];
                $partial = !empty($v['partial']);
                foreach ($tru as $lg) {
                    $sub = $volumes[$lg][$day] ?? null;
                    if ($val === null || $sub === null || $sub['value'] === null) { $val = null; break; }
                    $val -= $sub['value'];
                    $partial = $partial || !empty($sub['partial']);
                }
                $net[$day] = ['value' => $val === null ? null : round($val, 2), 'partial' => $partial, 'tong' => $v['value']];
            }
            $item['volumes'] = $net;
        }
        unset($item);
        // Sắp xếp theo cỡ đồng hồ (D40, D50, D80, D100) như file Excel
        usort($stations, function ($a, $b) {
            preg_match('/D(\d+)/', $a['ten'], $ma);
            preg_match('/D(\d+)/', $b['ten'], $mb);
            return ((int)($ma[1] ?? 0)) <=> ((int)($mb[1] ?? 0));
        });

        return ['db_ready' => $dbReady, 'from' => $from, 'to' => $to, 'days' => $days, 'stations' => $stations];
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