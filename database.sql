-- Cơ sở dữ liệu hệ thống quản lý và đặt món web_order
SET NAMES utf8mb4;
CREATE DATABASE IF NOT EXISTS web_order CHARACTER SET utf8mb4;
USE web_order;

DROP TABLE IF EXISTS chi_tiet_don_hang, don_hang, dong_von, san_pham, danh_muc, nguoi_dung, cai_dat;
DROP TABLE IF EXISTS thu_chi, quan_tri_vien, cau_hinh, quan;

CREATE TABLE cai_dat (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_quan VARCHAR(100) NOT NULL,
    loai_quan VARCHAR(50) NOT NULL,
    mo_ta VARCHAR(255),
    dia_chi VARCHAR(255),
    sdt_lien_he VARCHAR(15),
    logo VARCHAR(255),
    banner VARCHAR(255),
    mau_nen VARCHAR(20),
    mau_chu_dao VARCHAR(20),
    von_ban_dau INT NOT NULL
);

CREATE TABLE nguoi_dung (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_dang_nhap VARCHAR(30) NOT NULL,
    mat_khau VARCHAR(30) NOT NULL,
    ho_ten VARCHAR(50) NOT NULL
);

CREATE TABLE danh_muc (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ten_danh_muc VARCHAR(100) NOT NULL
);

CREATE TABLE san_pham (
    id INT AUTO_INCREMENT PRIMARY KEY,
    danh_muc_id INT NOT NULL,
    ten_mon VARCHAR(120) NOT NULL,
    mo_ta VARCHAR(255),
    gia_von INT NOT NULL,
    gia_ban INT NOT NULL,
    hinh_anh VARCHAR(255)
);

CREATE TABLE don_hang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    ho_ten VARCHAR(100) NOT NULL,
    sdt VARCHAR(15) NOT NULL,
    hinh_thuc VARCHAR(50) NOT NULL,
    ban_dia_chi VARCHAR(200) NOT NULL,
    ghi_chu VARCHAR(255),
    tong_gia_von INT NOT NULL,
    tong_tien INT NOT NULL,
    trang_thai VARCHAR(40) NOT NULL,
    ngay_dat DATE NOT NULL
);

CREATE TABLE chi_tiet_don_hang (
    id INT AUTO_INCREMENT PRIMARY KEY,
    don_hang_id INT NOT NULL,
    san_pham_id INT NOT NULL,
    ten_mon VARCHAR(120) NOT NULL,
    so_luong INT NOT NULL,
    gia_von INT NOT NULL,
    gia_ban INT NOT NULL,
    thanh_tien INT NOT NULL
);

CREATE TABLE dong_von (
    id INT AUTO_INCREMENT PRIMARY KEY,
    loai VARCHAR(20) NOT NULL,
    hang_muc VARCHAR(100) NOT NULL,
    so_tien INT NOT NULL,
    noi_dung VARCHAR(255) NOT NULL,
    ngay DATE NOT NULL
);

INSERT INTO cai_dat (id, ten_quan, loai_quan, mo_ta, dia_chi, sdt_lien_he, logo, banner, mau_nen, mau_chu_dao, von_ban_dau) VALUES
(1, 'Góc Nhỏ Coffee & Food', 'Quán Cafe & Đồ Ăn', 'Cà phê nguyên chất & Đồ ăn nóng hổi - Mở cửa 7:00 - 22:30', 'Số 18 Phố Viên, Bắc Từ Liêm, Hà Nội', '0912345678', '../anh/logo.svg', '../anh/hd1.jpg', '#f8f4ee', '#5a3825', 30000000);

INSERT INTO nguoi_dung (ten_dang_nhap, mat_khau, ho_ten) VALUES
('admin', '123456', 'Nguyễn Thành Công');

INSERT INTO danh_muc (id, ten_danh_muc) VALUES
(1, 'Cà phê truyền thống'),
(2, 'Trà trái cây & Trà sữa'),
(3, 'Sinh tố & Đá xay'),
(4, 'Đồ ăn & Điểm tâm');

INSERT INTO san_pham (danh_muc_id, ten_mon, mo_ta, gia_von, gia_ban, hinh_anh) VALUES
(1, 'Cà phê đen đá', 'Cà phê phin rang mộc đậm vị', 7000, 22000, ''),
(1, 'Cà phê sữa đá', 'Pha phin truyền thống cùng sữa đặc', 9000, 25000, ''),
(1, 'Bạc xỉu kem sữa', 'Thơm béo nhẹ, ít đắng dễ uống', 11000, 30000, ''),
(2, 'Trà đào cam sả', 'Trà thanh mát kèm đào miếng giòn', 13000, 35000, ''),
(2, 'Trà vải hoa hồng', 'Vải ngọt dịu, thơm nhẹ hương hoa', 13000, 35000, ''),
(2, 'Trà sữa trân châu đường đen', 'Trà đen đậm vị, trân châu mềm dẻo', 14000, 38000, ''),
(3, 'Sinh tố bơ sáp', 'Bơ tươi xay mịn cùng sữa đặc', 16000, 42000, ''),
(4, 'Bánh mì chảo đặc biệt', 'Trứng ốp, pate, xúc xích, bánh mì nóng', 18000, 45000, ''),
(4, 'Mì Ý sốt bò bằm', 'Sốt cà chua thịt bò bằm đậm đà', 20000, 45000, '');

INSERT INTO dong_von (loai, hang_muc, so_tien, noi_dung, ngay) VALUES
('Chi', 'Nhập nguyên liệu', 4500000, 'Nhập cà phê hạt, sữa, trà và thực phẩm đầu tháng', '2026-12-01'),
('Chi', 'Tiền mặt bằng', 6000000, 'Thanh toán tiền thuê mặt bằng tháng 12', '2026-12-03'),
('Thu', 'Bổ sung vốn', 5000000, 'Nạp thêm vốn lưu động cho quán', '2026-12-05');

INSERT INTO don_hang (id, ho_ten, sdt, hinh_thuc, ban_dia_chi, ghi_chu, tong_gia_von, tong_tien, trang_thai, ngay_dat) VALUES
(1, 'Nguyễn Thành Công', '0912345678', 'Ngồi tại bàn', 'Bàn 03', 'Ít đá, ít ngọt', 31000, 85000, 'Đã hoàn thành', '2026-12-15'),
(2, 'Trần Hương Mỹ', '0987654321', 'Giao tận nơi', '25 Phạm Văn Đồng', 'Gọi trước khi giao', 49000, 122000, 'Đã hoàn thành', '2026-12-16'),
(3, 'Lê Minh Khôi', '0933445566', 'Ngồi tại bàn', 'Bàn 01', 'Không hành', 27000, 70000, 'Chờ xác nhận', '2026-12-17');

INSERT INTO chi_tiet_don_hang (don_hang_id, san_pham_id, ten_mon, so_luong, gia_von, gia_ban, thanh_tien) VALUES
(1, 2, 'Cà phê sữa đá', 1, 9000, 25000, 25000),
(1, 3, 'Bạc xỉu kem sữa', 2, 11000, 30000, 60000),
(2, 4, 'Trà đào cam sả', 1, 13000, 35000, 35000),
(2, 7, 'Sinh tố bơ sáp', 1, 16000, 42000, 42000),
(2, 9, 'Mì Ý sốt bò bằm', 1, 20000, 45000, 45000),
(3, 2, 'Cà phê sữa đá', 1, 9000, 25000, 25000),
(3, 8, 'Bánh mì chảo đặc biệt', 1, 18000, 45000, 45000);


USE web_order;

INSERT INTO don_hang (id, ho_ten, sdt, hinh_thuc, ban_dia_chi, ghi_chu, tong_gia_von, tong_tien, trang_thai, ngay_dat) VALUES
(5, 'Phạm Gia Bảo', '0911223344', 'Ngồi tại bàn', 'Bàn 02', 'Ít đá', 32000, 89000, 'Đã hoàn thành', '2026-07-10'),
(6, 'Nguyễn Thảo Vy', '0922334455', 'Mang về', 'Khách nhận tại quầy', '', 24000, 65000, 'Đã hoàn thành', '2026-07-22'),
(7, 'Đỗ Minh Tuấn', '0933556677', 'Giao tận nơi', '12 Cầu Diễn', 'Gọi khi đến nơi', 48000, 121000, 'Đã hoàn thành', '2026-08-08'),
(8, 'Vũ Lan Anh', '0944667788', 'Ngồi tại bàn', 'Bàn 05', 'Ít ngọt', 25000, 67000, 'Đã hoàn thành', '2026-08-19'),
(9, 'Hoàng Quốc Việt', '0955778899', 'Giao tận nơi', '48 Hồ Tùng Mậu', 'Thêm tương ớt', 62000, 160000, 'Đã hoàn thành', '2026-09-05'),
(10, 'Bùi Ngọc Hân', '0966889900', 'Ngồi tại bàn', 'Bàn 04', '', 29000, 82000, 'Đã hoàn thành', '2026-09-21'),
(11, 'Trịnh Đức Anh', '0977990011', 'Mang về', 'Khách nhận tại quầy', 'Không đá', 45000, 119000, 'Đã hoàn thành', '2026-10-12'),
(12, 'Lê Thu Hà', '0988001122', 'Giao tận nơi', '85 Xuân Thủy', '', 49000, 115000, 'Đã hoàn thành', '2026-10-25'),
(13, 'Ngô Hải Nam', '0912003344', 'Ngồi tại bàn', 'Bàn 06', 'Nhiều trân châu', 64000, 171000, 'Đã hoàn thành', '2026-11-09'),
(14, 'Đặng Khánh Linh', '0923114455', 'Ngồi tại bàn', 'Bàn 03', 'Ít đường', 44000, 110000, 'Đã hoàn thành', '2026-11-24');

INSERT INTO chi_tiet_don_hang (don_hang_id, san_pham_id, ten_mon, so_luong, gia_von, gia_ban, thanh_tien) VALUES
(5, 1, 'Cà phê đen đá', 2, 7000, 22000, 44000),
(5, 8, 'Bánh mì chảo đặc biệt', 1, 18000, 45000, 45000),
(6, 3, 'Bạc xỉu kem sữa', 1, 11000, 30000, 30000),
(6, 4, 'Trà đào cam sả', 1, 13000, 35000, 35000),
(7, 6, 'Trà sữa trân châu đường đen', 2, 14000, 38000, 76000),
(7, 9, 'Mì Ý sốt bò bằm', 1, 20000, 45000, 45000),
(8, 2, 'Cà phê sữa đá', 1, 9000, 25000, 25000),
(8, 7, 'Sinh tố bơ sáp', 1, 16000, 42000, 42000),
(9, 5, 'Trà vải hoa hồng', 2, 13000, 35000, 70000),
(9, 8, 'Bánh mì chảo đặc biệt', 2, 18000, 45000, 90000),
(10, 3, 'Bạc xỉu kem sữa', 2, 11000, 30000, 60000),
(10, 1, 'Cà phê đen đá', 1, 7000, 22000, 22000),
(11, 7, 'Sinh tố bơ sáp', 2, 16000, 42000, 84000),
(11, 4, 'Trà đào cam sả', 1, 13000, 35000, 35000),
(12, 9, 'Mì Ý sốt bò bằm', 2, 20000, 45000, 90000),
(12, 2, 'Cà phê sữa đá', 1, 9000, 25000, 25000),
(13, 6, 'Trà sữa trân châu đường đen', 2, 14000, 38000, 76000),
(13, 8, 'Bánh mì chảo đặc biệt', 1, 18000, 45000, 45000),
(13, 2, 'Cà phê sữa đá', 2, 9000, 25000, 50000),
(14, 5, 'Trà vải hoa hồng', 1, 13000, 35000, 35000),
(14, 9, 'Mì Ý sốt bò bằm', 1, 20000, 45000, 45000),
(14, 3, 'Bạc xỉu kem sữa', 1, 11000, 30000, 30000);