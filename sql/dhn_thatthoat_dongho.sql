-- Bảng lưu số liệu NHẬP TAY cho "Bảng Theo Dõi Sản Lượng & Thất Thoát Nước - Cái Sao"
-- (Dashboard Tổng Hợp). Mỗi đồng hồ phân vùng 1 dòng, khóa theo mã logger
-- (khớp 'logger' trong config/donghonuoc.php).
--
-- Chạy 1 lần trên DB capnuoc_caisao:
--   psql -h <host> -U postgres -d capnuoc_caisao -f sql/dhn_thatthoat_dongho.sql

CREATE TABLE IF NOT EXISTS dhn_thatthoat_dongho (
    logger        varchar(32)   PRIMARY KEY,   -- mã logger đồng hồ phân vùng, vd 026023120032
    so_dongho_kh  integer,                     -- số đồng hồ khách hàng (số đấu nối) sau đồng hồ phân vùng
    san_luong_kh  numeric(14,2),               -- sản lượng khách hàng m³/ngày
    updated_at    timestamp     DEFAULT now(),
    updated_by    integer
);

COMMENT ON TABLE  dhn_thatthoat_dongho              IS 'Số liệu nhập tay cho bảng thất thoát nước Cái Sao';
COMMENT ON COLUMN dhn_thatthoat_dongho.so_dongho_kh IS 'Số đồng hồ khách hàng (đấu nối)';
COMMENT ON COLUMN dhn_thatthoat_dongho.san_luong_kh IS 'Sản lượng khách hàng m3/ngày';

-- Giá trị ban đầu lấy theo file Excel mẫu (có thể sửa lại trên dashboard)
INSERT INTO dhn_thatthoat_dongho (logger, so_dongho_kh, san_luong_kh) VALUES
    ('026023120032',  57,  23.0),   -- Đồng hồ D40
    ('026023120031', 246,  88.0),   -- Đồng hồ D50
    ('026023120036', 345, 139.0),   -- Đồng hồ D80
    ('026023120050', 630, 428.7)    -- Đồng hồ D100
ON CONFLICT (logger) DO NOTHING;
