-- =====================================================
-- CSDL TestCNW - Quản lý sinh viên (PHP MVC)
-- Import: http://localhost/phpmyadmin -> tab "Nhập" -> chọn file này -> "Nhập"
-- =====================================================
CREATE DATABASE IF NOT EXISTS TestCNW CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE TestCNW;

DROP TABLE IF EXISTS sinhvien;
DROP TABLE IF EXISTS khoa;
DROP TABLE IF EXISTS nguoidung;

CREATE TABLE khoa (
    MaKhoa  VARCHAR(10)  PRIMARY KEY,
    TenKhoa VARCHAR(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

CREATE TABLE sinhvien (
    MaSV     VARCHAR(15)       PRIMARY KEY,
    HoTen    VARCHAR(100)      NOT NULL,
    GioiTinh ENUM('Nam', 'Nữ') NOT NULL DEFAULT 'Nam',
    MaKhoa   VARCHAR(10)       NOT NULL,
    CONSTRAINT fk_sinhvien_khoa FOREIGN KEY (MaKhoa) REFERENCES khoa (MaKhoa)
        ON UPDATE CASCADE ON DELETE RESTRICT
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Mật khẩu băm bằng password_hash() của PHP, kiểm tra bằng password_verify()
CREATE TABLE nguoidung (
    TenDangNhap VARCHAR(100) PRIMARY KEY,
    MatKhau     VARCHAR(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO khoa (MaKhoa, TenKhoa) VALUES
('TOAN', 'Khoa Toán'),
('HOA',  'Khoa Hóa'),
('LY',   'Khoa Lý'),
('CNTT', 'Khoa Công nghệ thông tin');

INSERT INTO sinhvien (MaSV, HoTen, GioiTinh, MaKhoa) VALUES
('1051010565', 'Lý Lê Bằng',    'Nam', 'TOAN'),
('1051016523', 'Trần Anh Tuấn', 'Nam', 'TOAN'),
('1051036666', 'Lê Lan Anh',    'Nữ',  'HOA'),
('1051037777', 'Đặng Thùy Nga', 'Nữ',  'LY'),
('1051070388', 'Nguyễn Văn A',  'Nam', 'CNTT'),
('1051070584', 'Trần Văn Long', 'Nam', 'CNTT'),
('1051072354', 'Lê Văn Nam',    'Nam', 'CNTT');

-- Demo account: admin@example.com / Demo@123
INSERT INTO nguoidung (TenDangNhap, MatKhau) VALUES
('admin@example.com', '$2y$12$1kOcQryaUexYONsu2eCCfOcsg9j8BAsItZBHXkmFsuIagnIfxfLt.');
