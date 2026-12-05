<?php
/* @var $this yii\web\View */
use yii\helpers\Url;

// Trang riêng: Sản lượng đồng hồ phân vùng Cái Sao (4 đồng hồ IoT donghonuocthongminh.vn)
// Dữ liệu: DashboardController::actionApiSanLuongDhn
$this->title = 'Sản lượng đồng hồ phân vùng Cái Sao';
$this->params['breadcrumbs'][] = $this->title;

$this->registerCssFile('https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css');
$this->registerCssFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js');
$this->registerJsFile('https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js');
?>

<style>
    :root { --sl-blue:#3699ff; --bg-body:#f4f6f9; }
    body { background-color:var(--bg-body); font-family:'Segoe UI',sans-serif; }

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

    @media (max-width:1200px) { .sl-kpi-grid { grid-template-columns:repeat(3,1fr); } }
    @media (max-width:992px)  { .sl-chart-grid { grid-template-columns:1fr; } }
    @media (max-width:768px)  { .sl-kpi-grid { grid-template-columns:repeat(2,1fr); } }
    @media (max-width:575px) {
        .sl-section { padding:1.25rem 1rem; }
        .sl-tab,.tt-days-btn { padding:4px 10px; font-size:.72rem; }
        .sl-kpi-grid { gap:8px; }
        .sl-kpi-val  { font-size:1.25rem; }
    }
</style>

<div class="container-fluid py-3">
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

</div>

<script>
document.addEventListener('DOMContentLoaded', function() {

    Chart.defaults.font.family = "'Segoe UI', sans-serif";
    Chart.defaults.color       = '#7e8299';
    Chart.defaults.scale.grid.color = '#f3f6f9';

    function ttEsc(s) { return String(s == null ? '' : s).replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/"/g, '&quot;'); }
    function ttDateVN(iso) { var p = iso.split('-'); return p[2] + '/' + p[1] + '/' + p[0]; }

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

});
</script>
