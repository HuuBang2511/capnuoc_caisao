<?php
/**
 * Cấu hình API Đồng hồ nước thông minh (donghonuocthongminh.vn)
 * dùng cho lớp "Đồng hồ lưu lượng" trên bản đồ Cái Sao.
 *
 * - customer_id: UUID khách hàng trên hệ thống donghonuocthongminh (tham số customer_id của API).
 * - lat/lng: tọa độ hiển thị trên bản đồ, lấy theo API (/customers/{id}, cập nhật 02/12/2026).
 */
return [
    'base_url' => 'https://api.donghonuocthongminh.vn',
    'username' => 'capnuocangiang',
    'password' => 'Abcd@1234',
    'timezone' => 'Asia/Ho_Chi_Minh',
    // Ngày bắt đầu có số liệu (D100 từ 04/12/2025) — Dashboard không gọi API trước ngày này
    'du_lieu_tu' => '2025-12-01',

    'stations' => [
        [
            'customer_id' => 'B89B9480-6BDA-F111-9AC7-B083FEDEBCF7',
            'logger' => '026023120036',
            'dongho' => '624170300057',
            'ten' => 'D80 Cầu Sơn Trắng (Cái Sao)',
            'ten_ngan' => 'Đồng hồ D80',
            'lat' => 10.332949,
            'lng' => 105.461227,
        ],
        [
            'customer_id' => 'DE19C742-3724-F111-9AC5-B083FEDEBCF7',
            'logger' => '026023120032',
            'dongho' => '23-H-300039',
            'ten' => 'Logger D40 - Đầu hẻm gần cống số 1, nhánh PV Cái Sao',
            'ten_ngan' => 'Đồng hồ D40',
            // Chỉ số bị reset ngày 13/10/2026; trước đó logger đo ~900 m³/ngày (gần bằng cả Cái Sao)
            // nên không phải số liệu của vùng D40 — bỏ qua số liệu trước ngày này
            'tin_cay_tu' => '2026-10-14',
            'lat' => 10.341719,
            'lng' => 105.464554,
        ],
        [
            'customer_id' => '48BC67DF-DE8E-F011-9AB5-B083FEDEBCF7',
            'logger' => '026023120050',
            'dongho' => '23G300059',
            'ten' => 'D100 (lưu động) PV Cái Sao',
            'ten_ngan' => 'Đồng hồ D100',
            // D100 là nguồn tổng cấp cho 3 vùng D80, D50, D40:
            // sản lượng vùng D100 = D100 − D80 − D50 − D40 (bảng thất thoát ở Dashboard)
            'tru_vung' => ['026023120036', '026023120031', '026023120032'],
            'lat' => 10.345038,
            'lng' => 105.467377,
        ],
        [
            'customer_id' => 'DC8A19C0-9EE1-F111-9AC7-B083FEDEBCF7',
            'logger' => '026023120031',
            'dongho' => '026023120031DH',
            'ten' => 'D50 Cầu sắt Long Hưng (Cái Sao)',
            'ten_ngan' => 'Đồng hồ D50',
            'lat' => 10.335807,
            'lng' => 105.462288,
        ],
    ],
];
