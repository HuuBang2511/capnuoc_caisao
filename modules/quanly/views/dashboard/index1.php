<?php
/* @var $this yii\web\View */
use yii\helpers\Url;

$this->title = 'Trung Tâm Điều Hành Hạ Tầng Cấp Nước';

$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js');
?>

<style>
    :root {
        --bg-body: #f4f6f9;
        --card-bg: #ffffff;
        --primary-color: #3699ff;
        --success-color: #1bc5bd;
        --warning-color: #ffa800;
        --danger-color:  #f64e60;
        --info-color:    #8950fc;
        --dark-color:    #181c32;
        --text-muted:    #b5b5c3;
        --sl-blue:   #3699ff;
        --sl-cyan:   #00d4ff;
        --sl-green:  #1bc5bd;
        --sl-amber:  #ffa800;
        --sl-rose:   #f64e60;
    }

    body { background-color:var(--bg-body); font-family:'Segoe UI',sans-serif; }

    /* ── KPI CARDS ─────────────────────────────────────────────── */
    .kpi-row { display:grid; grid-template-columns:repeat(5,1fr); gap:1.5rem; margin-bottom:1.5rem; }
    .kpi-card {
        background:var(--card-bg); border-radius:12px; padding:1.25rem;
        box-shadow:0 0 20px 0 rgba(76,87,125,.02); transition:all .3s ease;
        text-decoration:none; color:inherit; position:relative; overflow:hidden;
        border-bottom:4px solid transparent; display:flex; flex-direction:column;
        justify-content:space-between; height:100%;
    }
    .kpi-card:hover { transform:translateY(-5px); box-shadow:0 10px 30px 0 rgba(76,87,125,.1); }
    .border-blue   { border-bottom-color:var(--primary-color); }
    .border-green  { border-bottom-color:var(--success-color); }
    .border-orange { border-bottom-color:var(--warning-color); }
    .border-red    { border-bottom-color:var(--danger-color); }
    .border-purple { border-bottom-color:var(--info-color); }
    .kpi-icon-wrapper { display:flex; justify-content:space-between; align-items:flex-start; margin-bottom:10px; }
    .kpi-icon { width:45px; height:45px; border-radius:10px; display:flex; align-items:center; justify-content:center; font-size:1.4rem; }
    .bg-light-blue   { background:#e1f0ff; color:var(--primary-color); }
    .bg-light-green  { background:#c9f7f5; color:var(--success-color); }
    .bg-light-orange { background:#fff4de; color:var(--warning-color); }
    .bg-light-red    { background:#ffe2e5; color:var(--danger-color); }
    .bg-light-purple { background:#eee5ff; color:var(--info-color); }
    .kpi-value { font-size:1.8rem; font-weight:800; color:var(--dark-color); line-height:1.2; }
    .kpi-title { font-size:.85rem; font-weight:600; color:var(--text-muted); text-transform:uppercase; letter-spacing:.5px; margin-top:5px; }
    .kpi-unit  { font-size:.8rem; font-weight:500; color:var(--text-muted); }

    /* ── CHART PANEL (GIS - white) ──────────────────────────────── */
    .chart-panel {
        background:var(--card-bg); border-radius:12px; padding:1.5rem;
        box-shadow:0 0 20px 0 rgba(76,87,125,.02);
        height:100%; min-height:380px; display:flex; flex-direction:column;
    }
    .panel-header {
        display:flex; justify-content:space-between; align-items:center;
        margin-bottom:1rem; border-bottom:1px dashed #ebedf3; padding-bottom:.5rem;
    }
    .panel-title { font-weight:700; font-size:1rem; color:var(--dark-color); margin:0; display:flex; align-items:center; }
    .panel-title i { margin-right:8px; opacity:.7; }
    .chart-wrapper { flex-grow:1; position:relative; width:100%; }

    /* ── SẢN LƯỢNG SECTION ──────────────────────────────────────── */
    .sl-section {
        background:#ffffff; border-radius:16px; padding:1.75rem; margin-bottom:1.5rem;
        border:1px solid #e2e8f0; box-shadow:0 0 20px 0 rgba(76,87,125,.08);
    }
    .sl-section-header {
        display:flex; flex-wrap:wrap; gap:10px;
        justify-content:space-between; align-items:flex-start;
        margin-bottom:1.5rem; padding-bottom:1rem; border-bottom:1px solid #e2e8f0;
    }
    .sl-section-title {
        font-size:1rem; font-weight:700; color:#181c32;
        display:flex; align-items:center; gap:10px; margin:0; flex-shrink:0;
    }
    .sl-section-title .icon-badge {
        width:32px; height:32px; border-radius:8px;
        background:linear-gradient(135deg,#3699ff,#00d4ff);
        display:flex; align-items:center; justify-content:center;
        font-size:.85rem; color:#fff; flex-shrink:0;
    }
    .sl-tabs { display:flex; flex-wrap:wrap; gap:5px; }
    .sl-tab {
        padding:6px 14px; border-radius:8px; border:1px solid #e2e8f0;
        background:#f8fafc; color:#64748b; font-size:.78rem; font-weight:600;
        cursor:pointer; transition:all .2s; letter-spacing:.3px;
    }
    .sl-tab:hover, .sl-tab.active { background:#3699ff; border-color:#3699ff; color:#fff; }

    /* KPI mini */
    /* ĐÃ SỬA: grid-template-columns thành 5 cột */
    .sl-kpi-grid { display:grid; grid-template-columns:repeat(5,1fr); gap:12px; margin-bottom:1.5rem; }
    .sl-kpi {
        background:#f8fafc; border:1px solid #e2e8f0;
        border-radius:10px; padding:14px 16px; position:relative; overflow:hidden;
        transition:all .2s; animation:fadeInUp .4s ease both;
    }
    .sl-kpi::before {
        content:''; position:absolute; top:0; left:0; right:0; height:3px;
        background:var(--kpi-color, var(--sl-blue));
    }
    .sl-kpi:hover { background:#eff6ff; border-color:#93c5fd; }
    .sl-kpi:nth-child(1){ animation-delay:.05s; }
    .sl-kpi:nth-child(2){ animation-delay:.1s;  }
    .sl-kpi:nth-child(3){ animation-delay:.15s; }
    .sl-kpi:nth-child(4){ animation-delay:.2s;  }
    .sl-kpi:nth-child(5){ animation-delay:.25s; }
    .sl-kpi-label { font-size:.7rem; color:#64748b; font-weight:600; text-transform:uppercase; letter-spacing:.6px; margin-bottom:6px; }
    .sl-kpi-val   { font-size:1.55rem; font-weight:800; color:#181c32; line-height:1.1; }
    .sl-kpi-unit  { font-size:.72rem; color:#94a3b8; margin-left:3px; font-weight:400; }
    .sl-kpi-sub   { font-size:.68rem; color:#94a3b8; margin-top:3px; }
    .sl-kpi-trend { font-size:.72rem; margin-top:5px; display:flex; align-items:center; gap:4px; }
    .trend-up   { color:#1bc5bd; }
    .trend-down { color:#f64e60; }

    /* Chart cards */
    .sl-chart-grid   { display:grid; grid-template-columns:2fr 1fr; gap:14px; margin-bottom:14px; }
    /* Lớp CSS mới cho bố cục song song trên dưới */
    .sl-chart-stack  { display:flex; flex-direction:column; gap:14px; margin-bottom:14px; }
    .sl-chart-grid-3 { display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; }
    .sl-card {
        background:#f8fafc; border:1px solid #e2e8f0;
        border-radius:12px; padding:16px; display:flex; flex-direction:column; width: 100%;
    }
    .sl-card-title {
        font-size:.78rem; font-weight:700; color:#3699ff; text-transform:uppercase;
        letter-spacing:.5px; margin-bottom:12px; display:flex; align-items:center; gap:7px;
    }
    .sl-card-title span.dot {
        width:8px; height:8px; border-radius:50%;
        background:var(--dot-color, var(--sl-blue)); flex-shrink:0;
    }
    .sl-canvas-wrap { flex:1; position:relative; min-height:180px; }

    /* ── REALTIME — 5 BLOCKS ────────────────────────────────────── */
    .rt-grid-top {
        display:grid; grid-template-columns:1fr 1fr 1fr; gap:14px; margin-bottom:14px;
    }
    .rt-grid-bottom {
        display:grid; grid-template-columns:1.6fr 1fr; gap:14px;
    }
    .rt-station-card {
        background:#f8fafc; border:1px solid #e2e8f0; border-radius:12px;
        padding:14px; display:flex; flex-direction:column;
    }
    .rt-station-card-title {
        font-size:.75rem; font-weight:700; text-transform:uppercase; letter-spacing:.6px;
        margin-bottom:10px; display:flex; align-items:center; gap:8px; padding-bottom:8px;
        border-bottom:1px solid #e2e8f0;
    }
    .rt-station-card-title .dot {
        width:8px; height:8px; border-radius:50%; flex-shrink:0;
        animation:pulse-dot 2s infinite;
    }
    .rt-field-row {
        display:flex; justify-content:space-between; align-items:center;
        padding:5px 0; border-bottom:1px solid #f1f5f9;
    }
    .rt-field-row:last-child { border-bottom:none; }
    .rt-field-label { font-size:.73rem; color:#64748b; font-weight:500; }
    .rt-field-ts    { font-size:.65rem; color:#94a3b8; }
    .rt-field-val   { font-size:.8rem; font-weight:700; }

    /* Bảng 24 trạm */
    .rt-table { width:100%; border-collapse:collapse; font-size:.8rem; }
    .rt-table th {
        padding:7px 10px; text-align:left;
        color:#fff; font-weight:700; font-size:.68rem;
        text-transform:uppercase; letter-spacing:.5px;
        background:#3699ff; border-bottom:1px solid rgba(54,153,255,.15);
    }
    .rt-table td { padding:7px 10px; border-bottom:1px solid #f1f5f9; color:#334155; }
    .rt-table tr:last-child td { border-bottom:none; }
    .rt-table tr:hover td { background:#eff6ff; }
    .rt-table th:first-child { border-radius:6px 0 0 0; }
    .rt-table th:last-child  { border-radius:0 6px 0 0; }
    .ap-badge {
        display:inline-flex; align-items:center; gap:4px;
        padding:2px 7px; border-radius:5px; font-weight:700; font-size:.73rem;
    }
    .ap-high  { background:rgba(54,153,255,.15); color:#3699ff; }
    .ap-med   { background:rgba(27,197,189,.15);  color:#1bc5bd; }
    .ap-low   { background:rgba(255,168,0,.15);   color:#ffa800; }
    .ap-alert { background:rgba(246,78,96,.15);   color:#f64e60; }
    .ap-none  { background:rgba(100,116,139,.12); color:#64748b; }
    .ll-val   { color:#ffa800; font-weight:600; font-size:.75rem; }
    .ll-neg   { color:#f64e60; font-size:.72rem; }

    /* ── GEAR CONFIG DROPDOWN ───────────────────────────────────── */
    .rt-card-header {
        display:flex; justify-content:space-between; align-items:center;
        margin-bottom:10px; padding-bottom:8px; border-bottom:1px solid #e2e8f0;
    }
    .rt-gear-wrap { position:relative; }
    .rt-gear-btn {
        background:none; border:1px solid #e2e8f0; border-radius:6px;
        width:26px; height:26px; display:flex; align-items:center; justify-content:center;
        cursor:pointer; color:#94a3b8; font-size:.75rem; transition:all .2s;
        padding:0;
    }
    .rt-gear-btn:hover { border-color:#3699ff; color:#3699ff; background:#eff6ff; }
    .rt-gear-dropdown {
        display:none; position:absolute; right:0; top:30px; z-index:100;
        background:#fff; border:1px solid #e2e8f0; border-radius:8px;
        padding:8px 0; min-width:170px;
        box-shadow:0 4px 20px rgba(0,0,0,.1);
    }
    .rt-gear-dropdown.open { display:block; }
    .rt-gear-item {
        display:flex; align-items:center; gap:8px;
        padding:6px 14px; font-size:.75rem; color:#334155;
        cursor:pointer; transition:background .15s; white-space:nowrap;
    }
    .rt-gear-item:hover { background:#f8fafc; }
    .rt-gear-item input[type=checkbox] { accent-color:#3699ff; cursor:pointer; }
    .rt-field-row.rt-hidden { display:none; }
    /* custom row: nút xóa */
    .rt-custom-del {
        background:none; border:none; color:#f64e60; cursor:pointer;
        font-size:.7rem; padding:0 0 0 6px; line-height:1; opacity:.6;
        transition:opacity .15s;
    }
    .rt-custom-del:hover { opacity:1; }
    /* add-form trong gear dropdown */
    .rt-gear-add-form {
        padding:8px 12px; border-top:1px solid #f1f5f9; margin-top:4px;
    }
    .rt-gear-add-form input {
        width:100%; border:1px solid #e2e8f0; border-radius:5px;
        padding:4px 7px; font-size:.72rem; color:#334155; margin-bottom:5px;
        outline:none; box-sizing:border-box;
    }
    .rt-gear-add-form input:focus { border-color:#3699ff; }
    .rt-gear-add-btn {
        width:100%; background:#3699ff; color:#fff; border:none;
        border-radius:5px; padding:4px 0; font-size:.72rem; font-weight:600;
        cursor:pointer; transition:background .15s;
    }
    .rt-gear-add-btn:hover { background:#2563eb; }

    /* ── CỘT MỞ RỘNG BẢNG 24 TRẠM ──────────────────────────────── */
    .rt-table th.col-extra,
    .rt-table td.col-extra { text-align:right; }
    .rt-table th.col-hidden,
    .rt-table td.col-hidden { display:none; }
    .rt-tbl-gear-wrap { display:flex; align-items:center; gap:8px; }
    .rt-tbl-gear-btn {
        background:none; border:1px solid #e2e8f0; border-radius:6px;
        padding:3px 7px; cursor:pointer; color:#94a3b8; font-size:.72rem;
        transition:all .2s; white-space:nowrap;
    }
    .rt-tbl-gear-btn:hover { border-color:#3699ff; color:#3699ff; background:#eff6ff; }
    .rt-tbl-dropdown {
        display:none; position:absolute; right:0; top:32px; z-index:200;
        background:#fff; border:1px solid #e2e8f0; border-radius:8px;
        padding:8px 0; min-width:160px;
        box-shadow:0 4px 20px rgba(0,0,0,.1);
    }
    .rt-tbl-dropdown.open { display:block; }

    /* Loading */
    .sl-loading {
        display:flex; align-items:center; justify-content:center;
        min-height:160px; color:#94a3b8; font-size:.85rem; gap:10px;
    }
    .sl-spinner { width:20px; height:20px; border:2px solid #e2e8f0; border-top-color:#3699ff; border-radius:50%; animation:spin .8s linear infinite; }
    @keyframes spin { to { transform:rotate(360deg); } }

    /* Sản lượng đồng hồ phân vùng Cái Sao */
    .sl-kpi-note { font-size:.66rem; color:#94a3b8; margin-top:2px; }
    .sl-kpi-warn { font-size:.66rem; color:#d97706; margin-top:2px; }
    .sl-tbl-wrap { max-height:340px; overflow:auto; border:1px solid #e2e8f0; border-radius:10px; }
    .sl-table { width:100%; border-collapse:collapse; font-size:.8rem; }
    .sl-table th { position:sticky; top:0; background:#f8fafc; color:#475569; font-weight:700; padding:8px 10px; border-bottom:1px solid #e2e8f0; text-align:right; white-space:nowrap; }
    .sl-table th:first-child, .sl-table td:first-child { text-align:left; }
    .sl-table td { padding:6px 10px; border-bottom:1px solid #f1f5f9; text-align:right; font-variant-numeric:tabular-nums; }
    .sl-table tr:hover td { background:#f8fafc; }
    .sl-table td.na { color:#cbd5e1; }
    .sl-table td.tong, .sl-table th.tong { font-weight:700; color:#181c32; }
    .sl-table .sw { display:inline-block; width:9px; height:9px; border-radius:2px; margin-right:5px; vertical-align:middle; }
    .sl-foot { font-size:.72rem; color:#94a3b8; margin-top:8px; }
    @keyframes fadeInUp { from { opacity:0; transform:translateY(12px); } to { opacity:1; transform:translateY(0); } }
    @keyframes pulse-dot {
        0%,100%{ opacity:1; transform:scale(1); }
        50%    { opacity:.4; transform:scale(1.3); }
    }

    /* ── BẢNG THẤT THOÁT ─────────────────────────────────────────── */
    .tt-section {
        background:#ffffff; border-radius:16px; padding:1.75rem; margin-bottom:1.5rem;
        border:1px solid #e2e8f0; box-shadow:0 0 20px 0 rgba(76,87,125,.08);
    }
    .tt-header {
        display:flex; flex-wrap:wrap; gap:8px;
        justify-content:space-between; align-items:flex-start;
        margin-bottom:1.25rem; padding-bottom:1rem; border-bottom:1px solid #e2e8f0;
    }
    .tt-title {
        font-size:1.05rem; font-weight:700; color:#181c32;
        display:flex; align-items:center; gap:10px; margin:0;
    }
    .tt-title .icon-badge {
        width:34px; height:34px; border-radius:8px;
        background:linear-gradient(135deg,#f64e60,#ff8a00);
        display:flex; align-items:center; justify-content:center;
        font-size:.85rem; color:#fff; flex-shrink:0;
    }
    .tt-controls { display:flex; align-items:center; gap:8px; flex-wrap:wrap; }
    .tt-date-input {
        padding:4px 8px; border-radius:7px; font-size:.75rem;
        border:1px solid rgba(54,153,255,.25); background:rgba(255,255,255,.05);
        color:#334155; outline:none; cursor:pointer; color-scheme:light;
    }
    .tt-date-input:focus { border-color:#3699ff; }
    .tt-report-btn {
        display:inline-flex; align-items:center; gap:6px;
        padding:5px 12px; border-radius:7px; font-size:.75rem; font-weight:600;
        border:1px solid #e2e8f0; background:#f8fafc;
        color:#64748b; cursor:pointer; transition:all .2s; text-decoration:none;
    }
    .tt-report-btn:hover { background:#3699ff; border-color:#3699ff; color:#fff; }
    .tt-report-btn.green { border-color:#1bc5bd; color:#1bc5bd; background:#f0fdf9; }
    .tt-report-btn.green:hover { background:#1bc5bd; border-color:#1bc5bd; color:#fff; }
    .tt-days-btn {
        padding:5px 12px; border-radius:7px; font-size:.75rem; font-weight:600;
        border:1px solid #e2e8f0; background:#f8fafc; color:#64748b; cursor:pointer; transition:all .2s;
    }
    .tt-days-btn.active, .tt-days-btn:hover { background:#3699ff; border-color:#3699ff; color:#fff; }
    .tt-loading {
        display:flex; align-items:center; justify-content:center;
        min-height:120px; color:#94a3b8; font-size:.85rem; gap:8px;
    }
    .tt-wrap { overflow-x:auto; }
    .tt-table { width:100%; border-collapse:separate; border-spacing:0; font-size:.82rem; }
    .tt-table thead tr th {
        padding:10px 14px; text-align:right; font-size:.72rem; font-weight:700;
        color:#fff; text-transform:uppercase; letter-spacing:.5px;
        background:#3699ff; border-bottom:1px solid rgba(54,153,255,.15); white-space:nowrap;
    }
    .tt-table thead tr th:first-child { text-align:left; }
    .tt-table tbody tr td:first-child {
        text-align:left; font-weight:600; color:#334155;
        white-space:nowrap; padding:11px 14px; border-right:1px solid #e2e8f0;
        background:#ffffff; position:sticky; left:0; z-index:2; min-width:160px; max-width:200px;
    }
    .tt-table thead tr th:first-child { position:sticky; left:0; z-index:3; background:#3699ff; }
    .tt-table tbody tr td { padding:11px 14px; text-align:right; border-bottom:1px solid #f1f5f9; color:#334155; }
    .tt-table tbody tr:hover td { background:#eff6ff; }
    .tt-table tbody tr:last-child td { border-bottom:none; }
    .tt-row-raw td:first-child { border-left:3px solid #3699ff; }
    .tt-row-cap td:first-child { border-left:3px solid #1bc5bd; }
    .tt-row-kh  td:first-child { border-left:3px solid #ffa800; }
    .tt-row-nrw td:first-child { border-left:3px solid #f64e60; }
    .tt-row-tl  td:first-child { border-left:3px solid #8950fc; }
    .val-raw  { color:#60a5fa; font-weight:600; }
    .val-cap  { color:#1bc5bd; font-weight:600; }
    .val-kh   { color:#ffa800; font-weight:600; }
    .val-nrw  { color:#f87171; font-weight:600; }
    .val-tl   { font-weight:700; }
    .val-tl-ok   { color:#22c55e; }
    .val-tl-warn { color:#fbbf24; }
    .val-tl-bad  { color:#f87171; }
    .tt-today      { background:#dbeafe !important; }
    .tt-today-head { background:#2563eb !important; color:#fff !important; }
    .tt-sum-col    { background:#eff6ff !important; color:#3699ff !important; font-weight:700; }

    /* ── RESPONSIVE ─────────────────────────────────────────────── */
    /* Cập nhật Responsive cho 5 KPI */
    @media (max-width:1200px) { .kpi-row { grid-template-columns:repeat(3,1fr); } .sl-kpi-grid { grid-template-columns:repeat(3,1fr); } }
    @media (max-width:992px)  { .sl-chart-grid,.sl-chart-grid-3,.rt-grid-top,.rt-grid-bottom { grid-template-columns:1fr; } }
    @media (max-width:768px)  { .kpi-row { grid-template-columns:repeat(2,1fr); } .sl-kpi-grid { grid-template-columns:repeat(2,1fr); } }
    @media (max-width:576px)  { .kpi-row { grid-template-columns:1fr; } }
    @media (max-width:575px) {
        .sl-section,.tt-section { padding:1.25rem 1rem; }
        .sl-tab,.tt-days-btn { padding:4px 10px; font-size:.72rem; }
        .sl-kpi-grid { grid-template-columns:repeat(2,1fr); gap:8px; }
        .sl-kpi-val  { font-size:1.25rem; }
        .tt-wrap { overflow-x:auto; -webkit-overflow-scrolling:touch; margin:0 -1rem; padding:0; }
        .tt-table { font-size:.75rem; min-width:420px; }
    }

    /* ── Bảng thất thoát Cái Sao (theo mẫu Excel) ── */
    .ttc-wrap { overflow-x:auto; }
    .ttc-table { border-collapse:collapse; width:100%; font-size:.82rem; white-space:nowrap; }
    .ttc-table th, .ttc-table td { border:1px solid #cbd5e1; padding:6px 8px; }
    .ttc-table thead th { background:#f1f5f9; color:#334155; font-weight:700; text-align:center; white-space:normal; line-height:1.25; }
    .ttc-table thead th.ttc-date { background:#e2e8f0; font-size:.9rem; }
    .ttc-table thead th.ttc-date.partial { background:#fef3c7; }
    .ttc-table td { text-align:right; }
    .ttc-table td.ttc-name { text-align:left; font-weight:600; color:#1e293b; }
    .ttc-table td.ttc-stt { text-align:center; color:#64748b; }
    .ttc-in { background:#bae6fd; padding:0 !important; }
    .ttc-in input { width:100%; min-width:80px; border:0; background:transparent; text-align:right; padding:6px 8px; font:inherit; color:#0c4a6e; font-weight:600; }
    .ttc-in input:focus { outline:2px solid #0284c7; background:#e0f2fe; }
    .ttc-in input.dirty { outline:2px dashed #ea580c; outline-offset:-3px; }
    .ttc-calc { background:#fde68a; color:#422006; }
    .ttc-calc.na { color:#a16207; text-align:center; }
    .ttc-calc.neg { color:#b91c1c; }
    .ttc-total td { font-weight:800; }
    .ttc-total .ttc-in { background:#7dd3fc; }
    .ttc-total .ttc-calc { background:#fbbf24; }
    .tt-legend { display:flex; flex-wrap:wrap; gap:16px; align-items:center; margin-top:10px; font-size:.78rem; color:#475569; }
    .tt-sw { display:inline-block; width:28px; height:12px; margin-right:6px; vertical-align:middle; border:1px solid #94a3b8; }
    .tt-sw-input { background:#bae6fd; }
    .tt-sw-calc { background:#fde68a; }
    #tt-msg.ok { color:#15803d; font-weight:600; }
    #tt-msg.err { color:#b91c1c; font-weight:600; }
    .tt-report-btn:disabled { opacity:.5; cursor:not-allowed; }
</style>

<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold text-dark"><i class="fas fa-layer-group text-primary me-2"></i>Dashboard Tổng Hợp</h3>
        <button class="btn btn-sm btn-light text-primary fw-bold shadow-sm" onclick="location.reload()">
            <i class="fas fa-sync me-1"></i> Làm mới
        </button>
    </div>

    <!-- ══ BẢNG THẤT THOÁT NƯỚC ══════════════════════════════════ -->
    <div class="tt-section">
        <div class="tt-header">
            <h4 class="tt-title">
                <span class="icon-badge"><i class="fa-solid fa-droplet-slash"></i></span>
                Bảng Theo Dõi Sản Lượng & Thất Thoát Nước
            </h4>
            <div class="tt-controls">
                <input type="date" id="tt-date-from" class="tt-date-input" title="Từ ngày"
                    value="<?= date('Y-m-d', strtotime('-2 day')) ?>">
                <span style="color:#94a3b8;font-size:.75rem;">→</span>
                <input type="date" id="tt-date-to" class="tt-date-input" title="Đến ngày"
                    value="<?= date('Y-m-d', strtotime('-1 day')) ?>" max="<?= date('Y-m-d') ?>">
                <button class="tt-days-btn" onclick="loadTT()" title="Xem theo ngày chọn">
                    <i class="fa-solid fa-search"></i>
                </button>
                <button class="tt-report-btn green" id="tt-save-btn" onclick="saveTT()" title="Lưu số liệu nhập tay (ô xanh)" disabled>
                    <i class="fa-solid fa-floppy-disk"></i><span>Lưu</span>
                </button>
            </div>
        </div>
        <div id="tt-content">
            <div class="tt-loading"><div class="sl-spinner"></div> Đang tải...</div>
        </div>
        <div class="tt-legend">
            <span><i class="tt-sw tt-sw-input"></i>Nhập tay (bấm vào ô để sửa, rồi bấm Lưu)</span>
            <span><i class="tt-sw tt-sw-calc"></i>Lấy dữ liệu từ 4 đồng hồ IoT, tự tính toán</span>
            <span id="tt-msg"></span>
        </div>
    </div>

    <!-- ══ SẢN LƯỢNG ĐỒNG HỒ PHÂN VÙNG CÁI SAO (4 đồng hồ IoT) ════ -->
    <div class="sl-section">
        <div class="sl-section-header">
            <h4 class="sl-section-title">
                <span class="icon-badge"><i class="fa-solid fa-gauge-high"></i></span>
                Sản Lượng Đồng Hồ Phân Vùng Cái Sao
                <span id="sl-live-dot" style="width:8px;height:8px;border-radius:50%;background:#1bc5bd;animation:pulse-dot 2s infinite;" title="Số liệu từ donghonuocthongminh.vn"></span>
            </h4>
            <div style="display:flex;align-items:center;gap:8px;flex-wrap:wrap;">
                <div id="sl-date-filter" class="tt-controls" style="display:flex; align-items:center; gap:8px;">
                    <input type="date" id="sl-date-from" class="tt-date-input" title="Từ ngày">
                    <span style="color:#94a3b8;font-size:.75rem;">→</span>
                    <input type="date" id="sl-date-to" class="tt-date-input" title="Đến ngày">
                    <button class="tt-days-btn" onclick="applySLFilter()" title="Lọc dữ liệu">
                        <i class="fa-solid fa-search"></i>
                    </button>
                </div>
                <div class="sl-tabs">
                    <button class="sl-tab active" onclick="switchSLTab('ngay',this)">Theo Ngày</button>
                    <button class="sl-tab" onclick="switchSLTab('thang',this)">Theo Tháng</button>
                    <button class="sl-tab" onclick="switchSLTab('nam',this)">Theo Năm</button>
                    <button class="sl-tab" onclick="switchSLTab('realtime',this)">Realtime</button>
                </div>
                <button type="button" class="tt-report-btn" onclick="exportSL()" title="Tải số liệu đang xem (CSV, mở bằng Excel)">
                    <i class="fa-solid fa-file-excel"></i><span>Xuất Excel</span>
                </button>
            </div>
        </div>

        <!-- 5 ô KPI: Tổng Cái Sao + 4 vùng, điền bằng JS -->
        <div class="sl-kpi-grid" id="sl-kpi-row"></div>

        <div id="sl-content">
            <div class="sl-loading"><div class="sl-spinner"></div> Đang tải số liệu đồng hồ...</div>
        </div>
    </div>

    <!-- ══ KPI 5 đối tượng hàng 1 ════════════════════════════════ -->
    <div class="kpi-row">
        <a href="<?= $urlNhaMay ?>" class="kpi-card border-blue">
            <div class="kpi-icon-wrapper">
                <div class="kpi-icon bg-light-blue"><i class="fa-solid fa-industry"></i></div>
                <span class="badge bg-light text-dark">Hoạt động</span>
            </div>
            <div>
                <span class="kpi-value"><?= number_format($cntNhaMay) ?></span>
                <div class="kpi-title">Nhà máy nước</div>
            </div>
        </a>
        <a href="<?= $urlTruyenDan ?>" class="kpi-card border-blue">
            <div class="kpi-icon-wrapper">
                <div class="kpi-icon bg-light-blue"><i class="fa-solid fa-code-branch"></i></div>
                <span class="badge bg-primary text-white">Chính</span>
            </div>
            <div>
                <span class="kpi-value"><?= number_format($lenTruyenDan,1) ?> <span class="kpi-unit">km</span></span>
                <div class="kpi-title">Ống truyền dẫn</div>
            </div>
        </a>
        <a href="<?= $urlPhanPhoi ?>" class="kpi-card border-purple">
            <div class="kpi-icon-wrapper">
                <div class="kpi-icon bg-light-purple"><i class="fa-solid fa-network-wired"></i></div>
                <span class="badge bg-info text-white">Mạng lưới</span>
            </div>
            <div>
                <span class="kpi-value"><?= number_format($lenPhanPhoi,1) ?> <span class="kpi-unit">km</span></span>
                <div class="kpi-title">Ống phân phối</div>
            </div>
        </a>
        <a href="<?= $urlDHTong ?>" class="kpi-card border-green">
            <div class="kpi-icon-wrapper"><div class="kpi-icon bg-light-green"><i class="fa-solid fa-gauge-high"></i></div></div>
            <div>
                <span class="kpi-value"><?= number_format($cntDHTong) ?></span>
                <div class="kpi-title">Đồng hồ tổng</div>
            </div>
        </a>
        <a href="<?= $urlDHKhuVuc ?>" class="kpi-card border-green">
            <div class="kpi-icon-wrapper">
                <div class="kpi-icon bg-light-green"><i class="fa-solid fa-users-viewfinder"></i></div>
                <span class="badge bg-success text-white">Khách hàng</span>
            </div>
            <div>
                <span class="kpi-value"><?= number_format($cntDHKhuVuc) ?></span>
                <div class="kpi-title">Đồng hồ hộ dân</div>
            </div>
        </a>
    </div>

    <!-- ══ KPI 5 đối tượng hàng 2 ════════════════════════════════ -->
    <div class="kpi-row">
        <a href="<?= $urlVan ?>" class="kpi-card border-orange">
            <div class="kpi-icon-wrapper"><div class="kpi-icon bg-light-orange"><i class="fa-solid fa-faucet"></i></div></div>
            <div><span class="kpi-value"><?= number_format($cntVan) ?></span><div class="kpi-title">Van mạng lưới</div></div>
        </a>
        <a href="<?= $urlMoiNoi ?>" class="kpi-card border-orange">
            <div class="kpi-icon-wrapper"><div class="kpi-icon bg-light-orange"><i class="fa-solid fa-link"></i></div></div>
            <div><span class="kpi-value"><?= number_format($cntMoiNoi) ?></span><div class="kpi-title">Điểm mối nối</div></div>
        </a>
        <a href="<?= $urlHam ?>" class="kpi-card border-orange">
            <div class="kpi-icon-wrapper"><div class="kpi-icon bg-light-orange"><i class="fa-solid fa-dungeon"></i></div></div>
            <div><span class="kpi-value"><?= number_format($cntHam) ?></span><div class="kpi-title">Hầm kỹ thuật</div></div>
        </a>
        <a href="<?= $urlCoc ?>" class="kpi-card border-orange">
            <div class="kpi-icon-wrapper"><div class="kpi-icon bg-light-orange"><i class="fa-solid fa-map-pin"></i></div></div>
            <div><span class="kpi-value"><?= number_format($cntCoc) ?></span><div class="kpi-title">Cọc mốc giới</div></div>
        </a>
        <a href="<?= $urlSuCo ?>" class="kpi-card border-red">
            <div class="kpi-icon-wrapper">
                <div class="kpi-icon bg-light-red"><i class="fa-solid fa-triangle-exclamation"></i></div>
                <span class="badge bg-danger text-white">Cảnh báo</span>
            </div>
            <div><span class="kpi-value"><?= number_format($cntSuCo) ?></span><div class="kpi-title">Sự cố chờ xử lý</div></div>
        </a>
    </div>

    <!-- ══ 6 BIỂU ĐỒ GIS ═════════════════════════════════════════ -->
    <div class="row g-4 mb-4">
        <div class="col-lg-4 col-md-6">
            <div class="chart-panel">
                <div class="panel-header"><h5 class="panel-title"><i class="fa-solid fa-chart-bar text-primary"></i> Vật liệu Ống phân phối</h5></div>
                <div class="chart-wrapper"><canvas id="pipeChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="chart-panel">
                <div class="panel-header"><h5 class="panel-title"><i class="fa-solid fa-chart-pie text-success"></i> Hãng Đồng hồ</h5></div>
                <div class="chart-wrapper"><canvas id="meterChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="chart-panel">
                <div class="panel-header"><h5 class="panel-title"><i class="fa-solid fa-chart-column text-danger"></i> Nguyên nhân sự cố</h5></div>
                <div class="chart-wrapper"><canvas id="incidentChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="chart-panel">
                <div class="panel-header"><h5 class="panel-title"><i class="fa-solid fa-gauge text-warning"></i> Tình trạng Van</h5></div>
                <div class="chart-wrapper"><canvas id="valveChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="chart-panel">
                <div class="panel-header"><h5 class="panel-title"><i class="fa-solid fa-cubes text-info"></i> Phân loại Hầm kỹ thuật</h5></div>
                <div class="chart-wrapper"><canvas id="hamChart"></canvas></div>
            </div>
        </div>
        <div class="col-lg-4 col-md-6">
            <div class="chart-panel">
                <div class="panel-header"><h5 class="panel-title"><i class="fa-solid fa-link text-dark"></i> Loại Mối nối</h5></div>
                <div class="chart-wrapper"><canvas id="moinoiChart"></canvas></div>
            </div>
        </div>
    </div>

    <!-- ══ DANH SÁCH SỰ CỐ ═══════════════════════════════════════ -->
    <div class="row">
        <div class="col-12">
            <div class="chart-panel" style="height:auto;min-height:auto;">
                <div class="panel-header border-0">
                    <h5 class="panel-title"><i class="fa-solid fa-list-check text-danger"></i> Nhật ký sự cố mới nhất</h5>
                    <a href="<?= $urlSuCo ?>" class="btn btn-sm btn-light text-primary fw-bold">Xem tất cả</a>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="bg-light">
                            <tr>
                                <th class="ps-4">Mã SC</th>
                                <th>Sự cố & Vị trí</th>
                                <th>Nguyên nhân</th>
                                <th>Thời gian báo</th>
                                <th>Trạng thái</th>
                                <th class="text-end pe-4">Chi tiết</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($recentIncidents as $sc): ?>
                            <tr>
                                <td class="ps-4 fw-bold">#<?= isset($sc->masuco) ? $sc->masuco : $sc->id ?></td>
                                <td>
                                    <div class="fw-bold text-dark"><?= $sc->loaisuco ? $sc->loaisuco->ten : 'Chưa phân loại' ?></div>
                                    <small class="text-muted"><i class="fa-solid fa-location-dot me-1"></i> <?= $sc->vitri ?></small>
                                </td>
                                <td><?= $sc->nguyennhansuco ? $sc->nguyennhansuco->ten : '-' ?></td>
                                <td><?= $sc->n_phathien ? Yii::$app->formatter->asDate(str_replace('/', '-', $sc->n_phathien), 'php:d/m/Y H:i') : '<i class="text-muted" style="font-size: 0.85em;">Chưa nhập ngày phát hiện</i>' ?></td>
                                <td>
                                    <?php
                                        $colors = [
                                            ['bg' => '#c9f7f5', 'text' => '#1bc5bd'], // xanh ngọc
                                            ['bg' => '#fff4de', 'text' => '#ffa800'], // cam
                                            ['bg' => '#ffe2e5', 'text' => '#f64e60'], // đỏ
                                            ['bg' => '#e1f0ff', 'text' => '#3699ff'], // xanh dương
                                            ['bg' => '#d4edda', 'text' => '#28a745'], // xanh lá
                                            ['bg' => '#d1ecf1', 'text' => '#17a2b8'], // cyan
                                            ['bg' => '#eee5ff', 'text' => '#8950fc'], // tím
                                            ['bg' => '#fce8e6', 'text' => '#ea4335'], // đỏ nhạt
                                        ];
                                        if ($sc->tinhtrang !== null && isset($sc->tinhtrang->ten)) {
                                            $ttId = (int)$sc->tinhtrang_id;
                                            $colorIdx = $ttId > 0 ? ($ttId - 1) % count($colors) : 0;
                                            $ttColor = $colors[$colorIdx];
                                            echo '<span class="badge fw-bold px-3 py-2" style="background:' . $ttColor['bg'] . ';color:' . $ttColor['text'] . ';font-size:.78rem;">' . \yii\helpers\Html::encode($sc->tinhtrang->ten) . '</span>';
                                        } else {
                                            echo '<span class="badge fw-bold px-3 py-2" style="background:#f3f6f9;color:#7e8299;font-size:.78rem;">Chưa cập nhật</span>';
                                        }
                                    ?>
                                </td>
                                <td class="text-end pe-4">
                                    <a href="<?= Url::to(['hocau/suco/view','id'=>$sc->id]) ?>" class="btn btn-icon btn-sm btn-light-primary"><i class="fa-solid fa-arrow-right"></i></a>
                                </td>
                            </tr>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    Chart.defaults.font.family = "'Segoe UI', sans-serif";
    Chart.defaults.color       = '#7e8299';
    Chart.defaults.scale.grid.color = '#f3f6f9';

    // ── GIS Charts ───────────────────────────────────────────────
    function handleChartClick(urlBase, paramName, ids) {
        return (e, elements) => {
            if (elements.length > 0) {
                window.location.href = urlBase + '?' + paramName + '=' + ids[elements[0].index];
            }
        };
    }
    new Chart(document.getElementById('pipeChart'), {
        type:'bar',
        data:{ labels:<?= $pipeLabels ?>, datasets:[{label:'Số lượng',data:<?= $pipeValues ?>,backgroundColor:'#3699ff',borderRadius:4,barThickness:20}] },
        options:{ indexAxis:'y',maintainAspectRatio:false,plugins:{legend:{display:false}},onClick:handleChartClick('<?= Url::to(['hocau/ongphanphoi/index']) ?>','OngphanphoiSearch[loaiong_id]',<?= $pipeIds ?>) }
    });
    new Chart(document.getElementById('meterChart'), {
        type:'doughnut',
        data:{ labels:<?= $meterLabels ?>, datasets:[{data:<?= $meterValues ?>,backgroundColor:['#1bc5bd','#3699ff','#8950fc','#ffa800'],borderWidth:0}] },
        options:{ maintainAspectRatio:false,cutout:'70%',plugins:{legend:{position:'right',labels:{boxWidth:10,usePointStyle:true}}},onClick:handleChartClick('<?= Url::to(['hocau/donghonhamay/index']) ?>','DonghonhamaySearch[hieudongho_id]',<?= $meterIds ?>) }
    });
    new Chart(document.getElementById('incidentChart'), {
        type:'bar',
        data:{ labels:<?= $incidentLabels ?>, datasets:[{label:'Vụ việc',data:<?= $incidentValues ?>,backgroundColor:'#f64e60',borderRadius:4}] },
        options:{ maintainAspectRatio:false,plugins:{legend:{display:false}},onClick:handleChartClick('<?= Url::to(['hocau/suco/index']) ?>','SucoSearch[nguyennhansuco_id]',<?= $incidentIds ?>) }
    });
    new Chart(document.getElementById('valveChart'), {
        type:'pie',
        data:{ labels:<?= $valveLabels ?>, datasets:[{data:<?= $valveValues ?>,backgroundColor:['#1bc5bd','#ffa800','#e4e6ef'],borderWidth:0}] },
        options:{ maintainAspectRatio:false,plugins:{legend:{position:'bottom',labels:{usePointStyle:true}}},onClick:handleChartClick('<?= Url::to(['hocau/van/index']) ?>','VanSearch[tinhtrang_id]',<?= $valveIds ?>) }
    });
    new Chart(document.getElementById('hamChart'), {
        type:'polarArea',
        data:{ labels:<?= $hamLabels ?>, datasets:[{data:<?= $hamValues ?>,backgroundColor:['rgba(137,80,252,.7)','rgba(54,153,255,.7)','rgba(27,197,189,.7)'],borderWidth:1}] },
        options:{ maintainAspectRatio:false,scales:{r:{ticks:{display:false}}},plugins:{legend:{position:'right',labels:{boxWidth:10}}},onClick:handleChartClick('<?= Url::to(['hocau/hamkythuat/index']) ?>','HamkythuatSearch[loaiham_id]',<?= $hamIds ?>) }
    });
    new Chart(document.getElementById('moinoiChart'), {
        type:'bar',
        data:{ labels:<?= $moinoiLabels ?>, datasets:[{label:'Số lượng',data:<?= $moinoiValues ?>,backgroundColor:'#181c32',borderRadius:4}] },
        options:{ maintainAspectRatio:false,plugins:{legend:{display:false}},onClick:handleChartClick('<?= Url::to(['hocau/moinoi/index']) ?>','MoinoiSearch[loaimoinoi_id]',<?= $moinoiIds ?>) }
    });

    // ════════════════════════════════════════════════════════════
    // SẢN LƯỢNG ĐỒNG HỒ PHÂN VÙNG CÁI SAO (4 đồng hồ IoT donghonuocthongminh.vn)
    //   Tổng Cái Sao = số đo đồng hồ nguồn D100 (nước vào khu vực)
    //   Vùng D100    = D100 − D80 − D50 − D40 (cấu hình 'tru_vung' trong config/donghonuoc.php)
    //   Theo ngày/tháng/năm: cộng sản lượng các ngày có số liệu; Realtime: hôm nay theo giờ
    // ════════════════════════════════════════════════════════════
    var SL_API = '<?= Url::to(['/quanly/dashboard/api-san-luong-dhn']) ?>';
    var SL_COLORS = { '026023120050': '#3699ff', '026023120036': '#1bc5bd', '026023120031': '#ffa800', '026023120032': '#8950fc' };
    var SL_FALLBACK = ['#3699ff', '#1bc5bd', '#ffa800', '#8950fc', '#f64e60'];
    var SL_TONG = '#181c32';
    var SL_KY = { ngay: 'ngày', thang: 'tháng', nam: 'năm' };

    var slCharts = {}, curTab = 'ngay', slData = null, slReq = 0;

    function slColor(z, i) { return SL_COLORS[z.logger] || SL_FALLBACK[i % SL_FALLBACK.length]; }
    function slAlpha(hex, a) {
        var n = parseInt(hex.slice(1), 16);
        return 'rgba(' + (n >> 16) + ',' + ((n >> 8) & 255) + ',' + (n & 255) + ',' + a + ')';
    }
    function fmtN(v, frac) {
        if (v === null || v === undefined || isNaN(v)) return '—';
        return Number(v).toLocaleString('vi-VN', { maximumFractionDigits: frac === undefined ? 1 : frac });
    }
    function slSum(arr) {
        var s = 0, n = 0;
        (arr || []).forEach(function(v) { if (v !== null && v !== undefined) { s += v; n++; } });
        return n ? s : null;
    }
    function slTime(iso) {
        if (!iso) return '';
        var d = new Date(iso);
        return ('0' + d.getHours()).slice(-2) + ':' + ('0' + d.getMinutes()).slice(-2) + ' ' +
               ('0' + d.getDate()).slice(-2) + '/' + ('0' + (d.getMonth() + 1)).slice(-2);
    }
    function destroyCharts() {
        Object.values(slCharts).forEach(function(c) { try { c.destroy(); } catch (e) {} });
        slCharts = {};
    }
    function slMessage(html, color) {
        document.getElementById('sl-content').innerHTML = '<div class="sl-loading"' + (color ? ' style="color:' + color + ';"' : '') + '>' + html + '</div>';
    }

    // cards: [{label, color, value, unit, frac, notes:[], warn}]
    function slRenderKpis(cards) {
        document.getElementById('sl-kpi-row').innerHTML = cards.map(function(c) {
            return '<div class="sl-kpi" style="--kpi-color:' + c.color + ';">' +
                '<div class="sl-kpi-label" title="' + ttEsc(c.title || '') + '">' + ttEsc(c.label) + '</div>' +
                '<div class="sl-kpi-val">' + fmtN(c.value, c.frac) + '<span class="sl-kpi-unit">' + c.unit + '</span></div>' +
                (c.notes || []).filter(Boolean).map(function(n) { return '<div class="sl-kpi-note">' + n + '</div>'; }).join('') +
                (c.warn ? '<div class="sl-kpi-warn"><i class="fa-solid fa-triangle-exclamation me-1"></i>' + c.warn + '</div>' : '') +
                '</div>';
        }).join('');
    }

    function slZoneLabel(z) { return 'Vùng ' + z.ten.replace(/^Đồng hồ\s+/, ''); }

    // ── Theo ngày / tháng / năm ─────────────────────────────────
    function renderPeriods(d) {
        var labels = d.periods.map(function(p) { return p.label; });
        var ky = SL_KY[d.mode];
        var soNgay = function(vals, thieu) {
            // Số ngày có số liệu = số ngày trong kỳ (đã qua) − số ngày thiếu, chỉ tính kỳ có giá trị
            var n = 0;
            d.periods.forEach(function(p, i) { if (vals[i] !== null) n += p.so_ngay - (thieu[i] || 0); });
            return n;
        };
        var tongTotal = slSum(d.tong.values);
        var tongDays = soNgay(d.tong.values, d.tong.thieu);

        var cards = [{
            label: 'Tổng Cái Sao (đầu vào D100)', color: SL_TONG, unit: 'm³', frac: 0, value: tongTotal,
            notes: [tongDays ? 'TB ' + fmtN(tongTotal / tongDays, 1) + ' m³/ngày' : '', 'Từ ' + ttDateVN(d.from) + ' đến ' + ttDateVN(d.to)],
            warn: slSum(d.tong.thieu) ? 'Thiếu số liệu ' + slSum(d.tong.thieu) + ' ngày' : ''
        }];
        d.zones.forEach(function(z, i) {
            var total = slSum(z.values), days = soNgay(z.values, z.thieu), thieu = slSum(z.thieu);
            var tongCung = z.tong_cung_ngay;   // tổng Cái Sao của chính những ngày vùng này có số liệu
            cards.push({
                label: slZoneLabel(z), title: z.ten_day_du, color: slColor(z, i), unit: 'm³', frac: 0, value: total,
                notes: [
                    days ? 'TB ' + fmtN(total / days, 1) + ' m³/ngày' : '',
                    (total !== null && tongCung) ? 'Chiếm ' + fmtN(total / tongCung * 100, 1) + '% tổng cùng kỳ' : '',
                    z.ghi_chu ? '(' + ttEsc(z.ghi_chu) + ')' : ''
                ],
                warn: z.error ? z.error : (thieu ? 'Thiếu số liệu ' + thieu + ' ngày' : '')
            });
        });
        slRenderKpis(cards);

        // Bảng số liệu: kỳ mới nhất lên trên
        var head = '<tr><th>Kỳ</th><th class="tong">Tổng Cái Sao</th>' + d.zones.map(function(z, i) {
            return '<th title="' + ttEsc(z.ten_day_du) + '"><span class="sw" style="background:' + slColor(z, i) + '"></span>' + ttEsc(slZoneLabel(z)) + '</th>';
        }).join('') + '</tr>';
        var cell = function(v, partial, thieu, cls) {
            var t = [];
            if (partial) t.push('chưa hết kỳ');
            if (thieu) t.push('thiếu ' + thieu + ' ngày');
            return '<td class="' + (cls || '') + (v === null ? ' na' : '') + '"' + (t.length ? ' title="' + t.join(', ') + '"' : '') + '>' +
                fmtN(v, 1) + (t.length && v !== null ? ' <span style="color:#d97706">*</span>' : '') + '</td>';
        };
        var body = '';
        for (var i = d.periods.length - 1; i >= 0; i--) {
            body += '<tr><td>' + d.periods[i].label + '</td>' + cell(d.tong.values[i], d.tong.partial[i], d.tong.thieu[i], 'tong') +
                d.zones.map(function(z) { return cell(z.values[i], z.partial[i], z.thieu[i]); }).join('') + '</tr>';
        }

        document.getElementById('sl-content').innerHTML =
            '<div class="sl-chart-grid">' +
                '<div class="sl-card">' +
                    '<div class="sl-card-title"><span class="dot" style="--dot-color:#3699ff;"></span>Sản lượng theo ' + ky + ' của từng vùng (m³)</div>' +
                    '<div class="sl-canvas-wrap" style="min-height:300px;"><canvas id="slChartKy"></canvas></div>' +
                '</div>' +
                '<div class="sl-card">' +
                    '<div class="sl-card-title"><span class="dot" style="--dot-color:#ffa800;"></span>Tỷ trọng sản lượng các vùng' +
                        '<small id="sl-pie-note" style="font-weight:400;color:#94a3b8;margin-left:6px;"></small></div>' +
                    '<div class="sl-canvas-wrap" style="min-height:300px;"><canvas id="slChartPie"></canvas></div>' +
                '</div>' +
            '</div>' +
            '<div class="sl-tbl-wrap"><table class="sl-table"><thead>' + head + '</thead><tbody>' + body + '</tbody></table></div>' +
            '<div class="sl-foot"><span style="color:#d97706">*</span> kỳ chưa kết thúc hoặc thiếu số liệu một số ngày (rê chuột để xem). ' +
            'Ô "—": đồng hồ chưa có số liệu trong kỳ.</div>';

        var datasets = d.zones.map(function(z, i) {
            var c = slColor(z, i);
            return { type: 'bar', label: slZoneLabel(z), data: z.values, backgroundColor: slAlpha(c, .85), borderColor: c,
                     borderWidth: 0, borderRadius: 2, stack: 'vung', order: 2 };
        }).reverse();   // D40 dưới cùng ... D100 trên cùng như thứ tự ô KPI đảo ngược
        datasets.push({ type: 'line', label: 'Tổng Cái Sao', data: d.tong.values, borderColor: SL_TONG, backgroundColor: SL_TONG,
                        borderWidth: 2, pointRadius: d.periods.length > 40 ? 0 : 2.5, tension: .25, order: 1, spanGaps: false });

        slCharts.ky = new Chart(document.getElementById('slChartKy'), {
            data: { labels: labels, datasets: datasets },
            options: {
                maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
                scales: { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, title: { display: true, text: 'm³' } } },
                plugins: {
                    legend: { position: 'bottom', reverse: true, labels: { usePointStyle: true, boxWidth: 8 } },
                    tooltip: { callbacks: { label: function(ctx) { return ctx.dataset.label + ': ' + fmtN(ctx.parsed.y, 1) + ' m³'; } } }
                }
            }
        });

        // Tỷ trọng chỉ tính trên các ngày mà cả 4 vùng đều có số liệu, để so sánh cùng khoảng thời gian
        var nCommon = d.so_ngay_chung;
        if (nCommon) {
            slCharts.pie = new Chart(document.getElementById('slChartPie'), {
                type: 'doughnut',
                data: {
                    labels: d.zones.map(slZoneLabel),
                    datasets: [{ data: d.zones.map(function(z) { return Math.round(z.sl_ngay_chung); }),
                                 backgroundColor: d.zones.map(slColor), borderWidth: 0 }]
                },
                options: {
                    maintainAspectRatio: false, cutout: '62%',
                    plugins: {
                        legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                        tooltip: { callbacks: { label: function(ctx) {
                            var tot = ctx.dataset.data.reduce(function(a, b) { return a + b; }, 0);
                            return ctx.label + ': ' + fmtN(ctx.parsed, 0) + ' m³ (' + fmtN(ctx.parsed / tot * 100, 1) + '%)';
                        } } }
                    }
                }
            });
        }
        var nDays = d.periods.reduce(function(a, p) { return a + p.so_ngay; }, 0);
        document.getElementById('sl-pie-note').textContent = !nCommon ? '(chưa có ngày nào đủ số liệu 4 vùng)'
            : (nCommon < nDays ? '(tính trên ' + nCommon + ' ngày đủ số liệu 4 vùng)' : '');
    }

    // ── Realtime hôm nay ────────────────────────────────────────
    function renderRealtime(d) {
        var lastUpd = d.zones.map(function(z) { return z.last_update; }).filter(Boolean).sort().pop();
        var cards = [{
            label: 'Tổng Cái Sao (đầu vào D100)', color: SL_TONG, unit: 'm³/h', frac: 1, value: d.tong.flow_now,
            notes: ['Lưu lượng tức thời', 'Từ 0h hôm nay: ' + fmtN(d.tong.sl_tu_0h, 1) + ' m³']
        }];
        d.zones.forEach(function(z, i) {
            cards.push({
                label: slZoneLabel(z), title: z.ten_day_du, color: slColor(z, i), unit: 'm³/h', frac: 1, value: z.flow_now,
                notes: ['Từ 0h hôm nay: ' + fmtN(z.sl_tu_0h, 1) + ' m³', z.last_update ? 'Cập nhật ' + slTime(z.last_update) : '',
                        z.ghi_chu ? '(' + ttEsc(z.ghi_chu) + ')' : ''],
                warn: z.error || ''
            });
        });
        slRenderKpis(cards);

        document.getElementById('sl-content').innerHTML =
            '<div class="sl-chart-stack">' +
                '<div class="sl-card">' +
                    '<div class="sl-card-title"><span class="dot" style="--dot-color:#3699ff;"></span>Sản lượng từng giờ hôm nay theo vùng (m³)</div>' +
                    '<div class="sl-canvas-wrap" style="min-height:280px;"><canvas id="slChartGio"></canvas></div>' +
                '</div>' +
                '<div class="sl-card">' +
                    '<div class="sl-card-title"><span class="dot" style="--dot-color:#1bc5bd;"></span>Lưu lượng tức thời số đo từng đồng hồ (m³/h)</div>' +
                    '<div class="sl-canvas-wrap" style="min-height:260px;"><canvas id="slChartFlow"></canvas></div>' +
                '</div>' +
            '</div>' +
            '<div class="sl-foot">Đồng hồ gửi số liệu theo giờ, thường trễ 1–2 giờ. Bản ghi mới nhất: ' + (lastUpd ? slTime(lastUpd) : '—') +
            '. Tự làm mới mỗi 5 phút.</div>';

        var bars = d.zones.map(function(z, i) {
            var c = slColor(z, i);
            return { type: 'bar', label: slZoneLabel(z), data: z.hourly, backgroundColor: slAlpha(c, .85), borderRadius: 2, stack: 'vung', order: 2 };
        }).reverse();
        bars.push({ type: 'line', label: 'Tổng Cái Sao', data: d.tong.hourly, borderColor: SL_TONG, backgroundColor: SL_TONG,
                    borderWidth: 2, pointRadius: 2.5, tension: .25, order: 1 });
        var baseOpts = function(unit) {
            return {
                maintainAspectRatio: false, interaction: { mode: 'index', intersect: false },
                plugins: {
                    legend: { position: 'bottom', labels: { usePointStyle: true, boxWidth: 8 } },
                    tooltip: { callbacks: { label: function(ctx) { return ctx.dataset.label + ': ' + fmtN(ctx.parsed.y, 2) + ' ' + unit; } } }
                }
            };
        };
        var o1 = baseOpts('m³');
        o1.plugins.legend.reverse = true;
        o1.scales = { x: { stacked: true, grid: { display: false } }, y: { stacked: true, beginAtZero: true, title: { display: true, text: 'm³' } } };
        slCharts.gio = new Chart(document.getElementById('slChartGio'), { data: { labels: d.hours, datasets: bars }, options: o1 });

        var o2 = baseOpts('m³/h');
        o2.scales = { x: { grid: { display: false } }, y: { beginAtZero: true, title: { display: true, text: 'm³/h' } } };
        slCharts.flow = new Chart(document.getElementById('slChartFlow'), {
            type: 'line',
            data: { labels: d.hours, datasets: d.zones.map(function(z, i) {
                var c = slColor(z, i);
                return { label: z.ten, data: z.flow, borderColor: c, backgroundColor: slAlpha(c, .12), borderWidth: 2,
                         pointRadius: 2, tension: .3, fill: false, spanGaps: true };
            }) },
            options: o2
        });
    }

    // ── Tải & chuyển tab ────────────────────────────────────────
    function loadSLTab(loai, silent) {
        var req = ++slReq;
        if (!silent) {
            destroyCharts();
            slMessage('<div class="sl-spinner"></div> Đang tải số liệu đồng hồ...' +
                (loai === 'thang' || loai === 'nam' ? ' <small>(lần đầu có thể mất 20–30 giây)</small>' : ''));
        }
        var url = SL_API + '?mode=' + loai;
        if (loai !== 'realtime') {
            url += '&from=' + encodeURIComponent(document.getElementById('sl-date-from').value) +
                   '&to=' + encodeURIComponent(document.getElementById('sl-date-to').value);
        }
        fetch(url, { credentials: 'same-origin' })
            .then(function(r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(function(d) {
                if (req !== slReq) return;   // đã chuyển tab khác
                slData = d;
                destroyCharts();
                if (d.mode === 'realtime') {
                    renderRealtime(d);
                } else {
                    document.getElementById('sl-date-from').value = d.from;
                    document.getElementById('sl-date-to').value = d.to;
                    renderPeriods(d);
                }
            })
            .catch(function(err) {
                if (req !== slReq || silent) return;
                slMessage('<i class="fa-solid fa-circle-exclamation me-2"></i>Không lấy được số liệu đồng hồ (' + ttEsc(err.message) + ')', '#f64e60');
            });
    }

    window.switchSLTab = function(loai, btn) {
        curTab = loai;
        document.querySelectorAll('.sl-tab').forEach(function(b) { b.classList.remove('active'); });
        if (btn) btn.classList.add('active');
        document.getElementById('sl-date-filter').style.display = loai === 'realtime' ? 'none' : 'flex';
        // Xóa bộ lọc để server dùng khoảng mặc định của tab (30 ngày / 12 tháng / các năm có dữ liệu)
        document.getElementById('sl-date-from').value = '';
        document.getElementById('sl-date-to').value = '';
        loadSLTab(loai);
    };

    window.applySLFilter = function() {
        var from = document.getElementById('sl-date-from').value;
        var to = document.getElementById('sl-date-to').value;
        if (!from || !to) { alert('Vui lòng chọn đầy đủ từ ngày và đến ngày'); return; }
        if (from > to) { alert('Từ ngày phải nhỏ hơn hoặc bằng đến ngày'); return; }
        loadSLTab(curTab);
    };

    // Xuất số liệu đang xem ra CSV (UTF-8 BOM để Excel đọc đúng tiếng Việt)
    window.exportSL = function() {
        var d = slData;
        if (!d) return;
        var rows, name;
        var num = function(v) { return v === null || v === undefined ? '' : String(v).replace('.', ','); };
        if (d.mode === 'realtime') {
            rows = [['Giờ', 'Tổng Cái Sao (m³)'].concat(d.zones.map(function(z) { return slZoneLabel(z) + ' (m³)'; }))];
            d.hours.forEach(function(h, i) {
                rows.push([h, num(d.tong.hourly[i])].concat(d.zones.map(function(z) { return num(z.hourly[i]); })));
            });
            name = 'san-luong-cai-sao-hom-nay.csv';
        } else {
            rows = [['Kỳ', 'Tổng Cái Sao (m³)'].concat(d.zones.map(function(z) { return slZoneLabel(z) + ' (m³)'; }))];
            d.periods.forEach(function(p, i) {
                rows.push([p.label, num(d.tong.values[i])].concat(d.zones.map(function(z) { return num(z.values[i]); })));
            });
            name = 'san-luong-cai-sao-theo-' + d.mode + '_' + d.from + '_' + d.to + '.csv';
        }
        var csv = '﻿' + rows.map(function(r) {
            return r.map(function(c) { return '"' + String(c).replace(/"/g, '""') + '"'; }).join(';');
        }).join('\r\n');
        var a = document.createElement('a');
        a.href = URL.createObjectURL(new Blob([csv], { type: 'text/csv;charset=utf-8' }));
        a.download = name;
        document.body.appendChild(a); a.click(); a.remove();
        setTimeout(function() { URL.revokeObjectURL(a.href); }, 1000);
    };

    switchSLTab('ngay', document.querySelector('.sl-tabs .sl-tab'));

    // Làm mới ngầm mỗi 5 phút cho tab Theo Ngày / Realtime
    setInterval(function() {
        if (!document.hidden && (curTab === 'ngay' || curTab === 'realtime')) loadSLTab(curTab, true);
    }, 300000);

    // ════════════════════════════════════════════════════════════
    // BẢNG THEO DÕI SẢN LƯỢNG & THẤT THOÁT NƯỚC - CÁI SAO
    // Ô xanh : nhập tay (số ĐH khách hàng, sản lượng KH m³/ngày) — lưu DB qua luu-that-thoat
    // Ô vàng : tự tính từ sản lượng 4 đồng hồ IoT (donghonuocthongminh.vn)
    //   Thất thoát (m³)        = SL phân vùng − SL khách hàng
    //   Thất thoát lít/đấu nối = Thất thoát × 1000 / Số ĐH khách hàng
    //   Tỷ lệ thất thoát (%)   = Thất thoát / SL phân vùng × 100
    //   Dòng tổng: cộng dồn rồi tính lại theo cùng công thức
    // ════════════════════════════════════════════════════════════
    var TT_API  = '<?= Url::to(['/quanly/dashboard/api-that-thoat']) ?>';
    var TT_SAVE = '<?= Url::to(['/quanly/dashboard/luu-that-thoat']) ?>';
    var TT_KEYS = [['pv', 1, ''], ['tt', 1, ''], ['lit', 0, ''], ['tl', 2, '%']]; // [chỉ tiêu, số lẻ, hậu tố]
    var ttData  = null;

    function ttNum(v, frac) {
        return Number(v).toLocaleString('vi-VN', { maximumFractionDigits: frac });
    }
    function ttDateVN(iso) { var p = iso.split('-'); return p[2] + '/' + p[1] + '/' + p[0]; }
    function ttEsc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;'); }
    function ttMsg(text, cls) {
        var el = document.getElementById('tt-msg');
        el.textContent = text || ''; el.className = cls || '';
    }
    function ttInputVal(el) {
        var s = String(el.value).trim().replace(',', '.');
        if (s === '') return null;
        var n = parseFloat(s);
        return isNaN(n) ? null : n;
    }
    // Ghi giá trị vào 1 ô vàng
    function ttSet(td, v, frac, suffix) {
        if (v === null || v === undefined || isNaN(v)) {
            td.textContent = '—'; td.className = 'ttc-calc na';
        } else {
            td.textContent = ttNum(v, frac) + suffix; td.className = 'ttc-calc' + (v < 0 ? ' neg' : '');
        }
    }
    // Chỉ tiêu 1 ngày: pv = SL phân vùng, slKH = SL khách hàng, soDH = số đồng hồ KH
    function ttCalc(pv, slKH, soDH) {
        var r = { pv: pv, tt: null, lit: null, tl: null };
        if (pv === null || pv === undefined || slKH === null) return r;
        r.tt  = pv - slKH;
        r.lit = soDH ? r.tt * 1000 / soDH : null;
        r.tl  = pv > 0 ? r.tt / pv * 100 : null;
        return r;
    }

    window.loadTT = function() {
        var from = document.getElementById('tt-date-from').value;
        var to   = document.getElementById('tt-date-to').value;
        if (from && to && from > to) { alert('Từ ngày phải nhỏ hơn hoặc bằng đến ngày'); return; }
        document.getElementById('tt-content').innerHTML = '<div class="tt-loading"><div class="sl-spinner"></div> Đang tải số liệu đồng hồ...</div>';
        document.getElementById('tt-save-btn').disabled = true;
        ttMsg('');
        fetch(TT_API + '?from=' + encodeURIComponent(from) + '&to=' + encodeURIComponent(to), { credentials: 'same-origin' })
            .then(function(r) { if (!r.ok) throw new Error('HTTP ' + r.status); return r.json(); })
            .then(function(data) {
                ttData = data;
                document.getElementById('tt-date-from').value = data.from;
                document.getElementById('tt-date-to').value = data.to;
                renderTT();
                if (!data.db_ready) ttMsg('Chưa tạo bảng lưu số liệu nhập tay — chạy file sql/dhn_thatthoat_dongho.sql', 'err');
            })
            .catch(function(err) {
                document.getElementById('tt-content').innerHTML = '<div class="tt-loading" style="color:#f64e60;"><i class="fa-solid fa-circle-exclamation me-2"></i>Không tải được số liệu (' + ttEsc(err.message) + ')</div>';
            });
    };

    function renderTT() {
        var d = ttData, days = d.days;
        var calcCells = days.map(function(day) {
            return TT_KEYS.map(function(k) { return '<td class="ttc-calc" data-day="' + day + '" data-k="' + k[0] + '"></td>'; }).join('');
        }).join('');

        var head1 = '<tr><th rowspan="2">STT</th><th rowspan="2">ĐỒNG HỒ</th>' +
            '<th rowspan="2">SỐ ĐỒNG HỒ<br>KHÁCH HÀNG</th><th rowspan="2">SẢN LƯỢNG<br>KH m³/ngày</th>';
        var head2 = '<tr>';
        days.forEach(function(day) {
            var partial = d.stations.some(function(s) { return s.volumes && s.volumes[day] && s.volumes[day].partial; });
            head1 += '<th colspan="4" class="ttc-date' + (partial ? ' partial' : '') + '">' + ttDateVN(day) +
                     (partial ? ' <small>(chưa hết ngày)</small>' : '') + '</th>';
            head2 += '<th>SẢN LƯỢNG ĐH<br>phân vùng<br>m³/ngày</th><th>Lượng nước<br>thất thoát<br>m³/ngày</th>' +
                     '<th>Thất thoát<br>trên đấu nối<br>lít/đấu nối/ngày</th><th>Tỷ lệ<br>thất thoát<br>nước ngày %</th>';
        });
        head1 += '</tr>'; head2 += '</tr>';

        var body = '';
        d.stations.forEach(function(s, i) {
            body += '<tr data-logger="' + ttEsc(s.logger) + '">' +
                '<td class="ttc-stt">' + (i + 1) + '</td>' +
                '<td class="ttc-name" title="' + ttEsc(s.ten_day_du) + (s.error ? ' — ' + ttEsc(s.error) : '') + '">' + ttEsc(s.ten) +
                    (s.error ? ' <i class="fa-solid fa-triangle-exclamation" style="color:#dc2626"></i>' : '') +
                    (s.ghi_chu ? '<br><small style="font-weight:400;color:#64748b;">(' + ttEsc(s.ghi_chu) + ')</small>' : '') + '</td>' +
                '<td class="ttc-in"><input type="number" min="0" step="1" data-f="so_dongho_kh" value="' + (s.so_dongho_kh ?? '') + '"></td>' +
                '<td class="ttc-in"><input type="number" min="0" step="0.1" data-f="san_luong_kh" value="' + (s.san_luong_kh ?? '') + '"></td>' +
                calcCells + '</tr>';
        });
        body += '<tr class="ttc-total"><td class="ttc-stt">' + (d.stations.length + 1) + '</td><td class="ttc-name">Tổng Cái Sao</td>' +
                '<td class="ttc-in" style="text-align:right;padding:6px 8px !important;" data-sum="dh"></td>' +
                '<td class="ttc-in" style="text-align:right;padding:6px 8px !important;" data-sum="sl"></td>' +
                calcCells + '</tr>';

        var box = document.getElementById('tt-content');
        box.innerHTML = '<div class="ttc-wrap"><table class="ttc-table"><thead>' + head1 + head2 + '</thead><tbody>' + body + '</tbody></table></div>';

        box.querySelectorAll('.ttc-in input').forEach(function(inp) {
            inp.addEventListener('input', function() {
                inp.classList.add('dirty');
                document.getElementById('tt-save-btn').disabled = !ttData.db_ready;
                if (ttData.db_ready) ttMsg('Có thay đổi chưa lưu (viền cam) — bấm Lưu', '');
                recalcTT();
            });
        });
        recalcTT();
    }

    // Tính lại toàn bộ ô vàng theo giá trị ô xanh hiện tại
    function recalcTT() {
        var box = document.getElementById('tt-content');
        var days = ttData.days;
        var rows = ttData.stations.map(function(s) {
            var tr = box.querySelector('tr[data-logger="' + s.logger + '"]');
            return {
                s: s, tr: tr,
                soDH: ttInputVal(tr.querySelector('input[data-f="so_dongho_kh"]')),
                slKH: ttInputVal(tr.querySelector('input[data-f="san_luong_kh"]'))
            };
        });

        var sumDH = 0, sumSL = 0, allDH = true, allSL = true;
        rows.forEach(function(r) {
            if (r.soDH === null) allDH = false; else sumDH += r.soDH;
            if (r.slKH === null) allSL = false; else sumSL += r.slKH;
        });
        var totalTr = box.querySelector('tr.ttc-total');
        totalTr.querySelector('[data-sum="dh"]').textContent = ttNum(sumDH, 0);
        totalTr.querySelector('[data-sum="sl"]').textContent = ttNum(sumSL, 1);

        days.forEach(function(day) {
            var tPV = 0, okPV = true;
            rows.forEach(function(r) {
                var vol = r.s.volumes && r.s.volumes[day] ? r.s.volumes[day].value : null;
                var c = ttCalc(vol, r.slKH, r.soDH);
                TT_KEYS.forEach(function(k) {
                    ttSet(r.tr.querySelector('td[data-day="' + day + '"][data-k="' + k[0] + '"]'), c[k[0]], k[1], k[2]);
                });
                // Đồng hồ nguồn tổng: rê chuột vào ô SL phân vùng xem số đo gốc của đồng hồ
                var vd = r.s.volumes && r.s.volumes[day];
                if (r.s.ghi_chu && vd && vd.tong !== undefined && vd.tong !== null) {
                    r.tr.querySelector('td[data-day="' + day + '"][data-k="pv"]').title =
                        'Số đo đồng hồ: ' + ttNum(vd.tong, 1) + ' m³ — ' + (r.s.ghi_chu || '');
                }
                if (vol === null || vol === undefined) okPV = false; else tPV += vol;
            });
            // Dòng tổng chỉ tính khi đủ số liệu cả 4 đồng hồ, tránh ra tỷ lệ sai do thiếu
            var tot = (okPV && allSL) ? ttCalc(tPV, sumSL, allDH ? sumDH : null) : { pv: okPV ? tPV : null, tt: null, lit: null, tl: null };
            TT_KEYS.forEach(function(k) {
                ttSet(totalTr.querySelector('td[data-day="' + day + '"][data-k="' + k[0] + '"]'), tot[k[0]], k[1], k[2]);
            });
        });
    }

    window.saveTT = function() {
        if (!ttData || !ttData.db_ready) return;
        var rows = [];
        document.querySelectorAll('#tt-content tr[data-logger]').forEach(function(tr) {
            rows.push({
                logger: tr.getAttribute('data-logger'),
                so_dongho_kh: ttInputVal(tr.querySelector('input[data-f="so_dongho_kh"]')),
                san_luong_kh: ttInputVal(tr.querySelector('input[data-f="san_luong_kh"]'))
            });
        });
        var btn = document.getElementById('tt-save-btn');
        btn.disabled = true;
        ttMsg('Đang lưu...', '');
        var csrf = document.querySelector('meta[name="csrf-token"]');
        fetch(TT_SAVE, {
            method: 'POST', credentials: 'same-origin',
            headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf ? csrf.content : '' },
            body: JSON.stringify({ rows: rows })
        })
            .then(function(r) { return r.json().then(function(j) { return { ok: r.ok, j: j }; }); })
            .then(function(res) {
                if (!res.ok || !res.j.success) throw new Error(res.j.msg || 'Lỗi lưu');
                document.querySelectorAll('#tt-content .ttc-in input.dirty').forEach(function(i) { i.classList.remove('dirty'); });
                ttMsg('Đã lưu', 'ok');
            })
            .catch(function(err) { btn.disabled = false; ttMsg('Không lưu được: ' + err.message, 'err'); });
    };

    loadTT();

});
</script>