-- phpMyAdmin SQL Dump
-- version 5.2.1
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th4 01, 2026 lúc 11:49 AM
-- Phiên bản máy phục vụ: 10.4.32-MariaDB
-- Phiên bản PHP: 8.2.12

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `ql_vatlieu`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_don_hang`
--

CREATE TABLE `chi_tiet_don_hang` (
  `id` int(11) NOT NULL,
  `don_hang_id` int(11) NOT NULL,
  `vat_tu_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `don_gia` decimal(15,2) NOT NULL,
  `thanh_tien` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_hop_dong`
--

CREATE TABLE `chi_tiet_hop_dong` (
  `id` int(11) NOT NULL,
  `hop_dong_id` int(11) NOT NULL,
  `vat_tu_id` int(11) NOT NULL,
  `so_luong` int(11) NOT NULL,
  `don_gia` decimal(15,2) NOT NULL,
  `thanh_tien` decimal(15,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_hop_dong`
--

INSERT INTO `chi_tiet_hop_dong` (`id`, `hop_dong_id`, `vat_tu_id`, `so_luong`, `don_gia`, `thanh_tien`) VALUES
(0, 1, 3, 33, 4000000.00, 132000000.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `chi_tiet_phieu_nhap`
--

CREATE TABLE `chi_tiet_phieu_nhap` (
  `phieu_nhap_id` int(11) NOT NULL,
  `vat_tu_id` int(11) NOT NULL,
  `so_luong` int(11) DEFAULT NULL,
  `don_gia` decimal(15,2) DEFAULT NULL,
  `thanh_tien` decimal(15,2) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `chi_tiet_phieu_nhap`
--

INSERT INTO `chi_tiet_phieu_nhap` (`phieu_nhap_id`, `vat_tu_id`, `so_luong`, `don_gia`, `thanh_tien`) VALUES
(2, 3, 37, 43.11, 1595.00),
(3, 3, 8, 21.25, 170.00);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_muc`
--

CREATE TABLE `danh_muc` (
  `id` int(11) NOT NULL,
  `ten_danh_muc` varchar(255) NOT NULL,
  `mo_ta` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_muc`
--

INSERT INTO `danh_muc` (`id`, `ten_danh_muc`, `mo_ta`) VALUES
(1, 'sat', 'null'),
(2, 'Xi mang', 'Cac loai xi mang'),
(3, 'Cat da', 'Vat lieu cat da'),
(4, 'Sat thep', 'Kim loai xay dung'),
(5, 'Gach', 'Gach xay');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang`
--

CREATE TABLE `don_hang` (
  `id` int(11) NOT NULL,
  `khach_hang_id` int(11) NOT NULL,
  `nhan_vien_id` int(11) NOT NULL,
  `ngay_dat_hang` datetime NOT NULL,
  `tien_dat_coc` decimal(15,2) NOT NULL,
  `tong_tien` decimal(15,2) NOT NULL,
  `trang_thai` varchar(50) NOT NULL,
  `ghi_chu` text NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_vi_tinh`
--

CREATE TABLE `don_vi_tinh` (
  `id` int(11) NOT NULL,
  `ten_don_vi` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `don_vi_tinh`
--

INSERT INTO `don_vi_tinh` (`id`, `ten_don_vi`) VALUES
(1, 'Bao'),
(2, 'Kg'),
(3, 'Tan'),
(4, 'm3'),
(5, 'Cay'),
(6, 'Vien'),
(7, 'Met'),
(8, 'Cuon');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `hop_dong`
--

CREATE TABLE `hop_dong` (
  `id` int(11) NOT NULL,
  `khach_hang_id` int(11) NOT NULL,
  `nhan_vien_id` int(11) DEFAULT NULL,
  `ngay_ky` datetime NOT NULL,
  `ngay_hieu_luc` datetime NOT NULL,
  `ngay_het_han` datetime NOT NULL,
  `thoi_gian_giao_hang` datetime NOT NULL,
  `thoi_han_thanh_toan` int(11) NOT NULL,
  `tong_truoc_thue` decimal(15,2) NOT NULL,
  `thue` decimal(15,2) NOT NULL,
  `tong_gia_tri_hop_dong` decimal(15,2) NOT NULL,
  `phuong_thuc_thanh_toan` varchar(50) NOT NULL,
  `trang_thai` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `hop_dong`
--

INSERT INTO `hop_dong` (`id`, `khach_hang_id`, `nhan_vien_id`, `ngay_ky`, `ngay_hieu_luc`, `ngay_het_han`, `thoi_gian_giao_hang`, `thoi_han_thanh_toan`, `tong_truoc_thue`, `thue`, `tong_gia_tri_hop_dong`, `phuong_thuc_thanh_toan`, `trang_thai`) VALUES
(1, 1, NULL, '2026-03-23 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', '0000-00-00 00:00:00', 0, 0.00, 0.00, 132000000.00, '', 'Moi tao');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `khach_hang`
--

CREATE TABLE `khach_hang` (
  `id` int(11) NOT NULL,
  `ten_khach_hang` varchar(255) NOT NULL,
  `dien_thoai` varchar(20) DEFAULT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `loai_khach_hang` varchar(255) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `khach_hang`
--

INSERT INTO `khach_hang` (`id`, `ten_khach_hang`, `dien_thoai`, `dia_chi`, `loai_khach_hang`) VALUES
(1, 'Nguyen Van A', '0934876833', 'Phu Co, Tien Lang, Hai Phong', 'Ca nhan');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `loai_vat_tu`
--

CREATE TABLE `loai_vat_tu` (
  `id` int(11) NOT NULL,
  `ten_loai` varchar(255) NOT NULL,
  `danh_muc_id` int(11) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `loai_vat_tu`
--

INSERT INTO `loai_vat_tu` (`id`, `ten_loai`, `danh_muc_id`) VALUES
(31, 'PCB30', 1),
(32, 'PCB40', 2),
(33, 'Cat vang', 3);

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhan_vien`
--

CREATE TABLE `nhan_vien` (
  `id` int(11) NOT NULL,
  `ma_nhan_vien` varchar(20) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `chuc_vu` varchar(100) DEFAULT NULL,
  `phong_ban` varchar(100) DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nhan_vien`
--

INSERT INTO `nhan_vien` (`id`, `ma_nhan_vien`, `ho_ten`, `chuc_vu`, `phong_ban`, `sdt`, `email`) VALUES
(1, 'NV001', 'Nguyen Van Khoa', 'Nhan vien kho', 'Kho', '0901234567', 'khoa@example.com'),
(2, 'NV002', 'Tran Thi Lan', 'Ke toan', 'Ke toan', '0907654321', 'lan@example.com');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nha_cung_cap`
--

CREATE TABLE `nha_cung_cap` (
  `id` int(11) NOT NULL,
  `tenNCC` varchar(255) NOT NULL,
  `masothue` varchar(20) DEFAULT NULL,
  `nguoilienhe` varchar(100) DEFAULT NULL,
  `sdt` varchar(20) DEFAULT NULL,
  `email` varchar(100) DEFAULT NULL,
  `diachi` varchar(255) DEFAULT NULL,
  `stk` varchar(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nha_cung_cap`
--

INSERT INTO `nha_cung_cap` (`id`, `tenNCC`, `masothue`, `nguoilienhe`, `sdt`, `email`, `diachi`, `stk`) VALUES
(1, 'Cong ty TNHH Minh Phuc', '0201234567', 'Pham Minh', '0911222333', 'minhphuc@example.com', 'Hai Phong', '123456789'),
(2, 'Cong ty Vat Lieu Hoang Gia', '0207654321', 'Le Hoang', '0988777666', 'hoanggia@example.com', 'Ha Noi', '987654321');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `phieu_nhap`
--

CREATE TABLE `phieu_nhap` (
  `id` int(11) NOT NULL,
  `so_phieu` varchar(50) NOT NULL,
  `ngay_nhap` date NOT NULL,
  `nha_cung_cap_id` int(11) NOT NULL,
  `nhan_vien_id` int(11) NOT NULL,
  `tong_tien` decimal(15,2) DEFAULT NULL,
  `ghi_chu` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `phieu_nhap`
--

INSERT INTO `phieu_nhap` (`id`, `so_phieu`, `ngay_nhap`, `nha_cung_cap_id`, `nhan_vien_id`, `tong_tien`, `ghi_chu`) VALUES
(2, 'p2', '2026-03-06', 1, 1, 1595.00, ''),
(3, '03', '2026-03-15', 2, 2, 170.00, 'xyz');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `vat_tu`
--

CREATE TABLE `vat_tu` (
  `id` int(11) NOT NULL,
  `ten_vat_tu` varchar(255) NOT NULL,
  `loai_id` int(11) DEFAULT NULL,
  `don_vi_id` int(11) DEFAULT NULL,
  `gia_nhap` decimal(10,2) DEFAULT NULL,
  `gia_ban` decimal(10,2) DEFAULT NULL,
  `so_luong` int(11) DEFAULT NULL,
  `mo_ta` text DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `vat_tu`
--

INSERT INTO `vat_tu` (`id`, `ten_vat_tu`, `loai_id`, `don_vi_id`, `gia_nhap`, `gia_ban`, `so_luong`, `mo_ta`) VALUES
(3, 'sat', 33, 2, 10.00, 20.00, 1045, NULL);

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `don_hang_id` (`don_hang_id`,`vat_tu_id`),
  ADD KEY `vat_tu_id` (`vat_tu_id`);

--
-- Chỉ mục cho bảng `chi_tiet_hop_dong`
--
ALTER TABLE `chi_tiet_hop_dong`
  ADD PRIMARY KEY (`id`),
  ADD KEY `hop_dong_id` (`hop_dong_id`),
  ADD KEY `vat_tu_id` (`vat_tu_id`);

--
-- Chỉ mục cho bảng `chi_tiet_phieu_nhap`
--
ALTER TABLE `chi_tiet_phieu_nhap`
  ADD PRIMARY KEY (`phieu_nhap_id`,`vat_tu_id`),
  ADD KEY `vat_tu_id` (`vat_tu_id`);

--
-- Chỉ mục cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`id`),
  ADD KEY `khach_hang_id` (`khach_hang_id`),
  ADD KEY `nhan_vien_id` (`nhan_vien_id`),
  ADD KEY `khach_hang_id_2` (`khach_hang_id`);

--
-- Chỉ mục cho bảng `don_vi_tinh`
--
ALTER TABLE `don_vi_tinh`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `hop_dong`
--
ALTER TABLE `hop_dong`
  ADD PRIMARY KEY (`id`),
  ADD KEY `khach_hang_id` (`khach_hang_id`),
  ADD KEY `hop_dong_ibfk_2` (`nhan_vien_id`);

--
-- Chỉ mục cho bảng `khach_hang`
--
ALTER TABLE `khach_hang`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `loai_vat_tu`
--
ALTER TABLE `loai_vat_tu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `danh_muc_id` (`danh_muc_id`);

--
-- Chỉ mục cho bảng `nhan_vien`
--
ALTER TABLE `nhan_vien`
  ADD PRIMARY KEY (`id`),
  ADD UNIQUE KEY `ma_nhan_vien` (`ma_nhan_vien`);

--
-- Chỉ mục cho bảng `nha_cung_cap`
--
ALTER TABLE `nha_cung_cap`
  ADD PRIMARY KEY (`id`);

--
-- Chỉ mục cho bảng `phieu_nhap`
--
ALTER TABLE `phieu_nhap`
  ADD PRIMARY KEY (`id`),
  ADD KEY `nha_cung_cap_id` (`nha_cung_cap_id`),
  ADD KEY `nhan_vien_id` (`nhan_vien_id`);

--
-- Chỉ mục cho bảng `vat_tu`
--
ALTER TABLE `vat_tu`
  ADD PRIMARY KEY (`id`),
  ADD KEY `loai_id` (`loai_id`),
  ADD KEY `don_vi_id` (`don_vi_id`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=6;

--
-- AUTO_INCREMENT cho bảng `don_vi_tinh`
--
ALTER TABLE `don_vi_tinh`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=9;

--
-- AUTO_INCREMENT cho bảng `hop_dong`
--
ALTER TABLE `hop_dong`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `khach_hang`
--
ALTER TABLE `khach_hang`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=2;

--
-- AUTO_INCREMENT cho bảng `loai_vat_tu`
--
ALTER TABLE `loai_vat_tu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=34;

--
-- AUTO_INCREMENT cho bảng `nhan_vien`
--
ALTER TABLE `nhan_vien`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `nha_cung_cap`
--
ALTER TABLE `nha_cung_cap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=3;

--
-- AUTO_INCREMENT cho bảng `phieu_nhap`
--
ALTER TABLE `phieu_nhap`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- AUTO_INCREMENT cho bảng `vat_tu`
--
ALTER TABLE `vat_tu`
  MODIFY `id` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=4;

--
-- Các ràng buộc cho các bảng đã đổ
--

--
-- Các ràng buộc cho bảng `chi_tiet_don_hang`
--
ALTER TABLE `chi_tiet_don_hang`
  ADD CONSTRAINT `chi_tiet_don_hang_ibfk_1` FOREIGN KEY (`don_hang_id`) REFERENCES `don_hang` (`id`),
  ADD CONSTRAINT `chi_tiet_don_hang_ibfk_2` FOREIGN KEY (`vat_tu_id`) REFERENCES `vat_tu` (`id`);

--
-- Các ràng buộc cho bảng `chi_tiet_hop_dong`
--
ALTER TABLE `chi_tiet_hop_dong`
  ADD CONSTRAINT `chi_tiet_hop_dong_ibfk_1` FOREIGN KEY (`hop_dong_id`) REFERENCES `hop_dong` (`id`),
  ADD CONSTRAINT `chi_tiet_hop_dong_ibfk_2` FOREIGN KEY (`vat_tu_id`) REFERENCES `vat_tu` (`id`);

--
-- Các ràng buộc cho bảng `chi_tiet_phieu_nhap`
--
ALTER TABLE `chi_tiet_phieu_nhap`
  ADD CONSTRAINT `chi_tiet_phieu_nhap_ibfk_1` FOREIGN KEY (`phieu_nhap_id`) REFERENCES `phieu_nhap` (`id`) ON DELETE CASCADE,
  ADD CONSTRAINT `chi_tiet_phieu_nhap_ibfk_2` FOREIGN KEY (`vat_tu_id`) REFERENCES `vat_tu` (`id`) ON DELETE CASCADE;

--
-- Các ràng buộc cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD CONSTRAINT `don_hang_ibfk_1` FOREIGN KEY (`khach_hang_id`) REFERENCES `khach_hang` (`id`),
  ADD CONSTRAINT `don_hang_ibfk_2` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`);

--
-- Các ràng buộc cho bảng `hop_dong`
--
ALTER TABLE `hop_dong`
  ADD CONSTRAINT `hop_dong_ibfk_1` FOREIGN KEY (`khach_hang_id`) REFERENCES `khach_hang` (`id`),
  ADD CONSTRAINT `hop_dong_ibfk_2` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`) ON DELETE SET NULL;

--
-- Các ràng buộc cho bảng `loai_vat_tu`
--
ALTER TABLE `loai_vat_tu`
  ADD CONSTRAINT `loai_vat_tu_ibfk_1` FOREIGN KEY (`danh_muc_id`) REFERENCES `danh_muc` (`id`);

--
-- Các ràng buộc cho bảng `phieu_nhap`
--
ALTER TABLE `phieu_nhap`
  ADD CONSTRAINT `phieu_nhap_ibfk_1` FOREIGN KEY (`nha_cung_cap_id`) REFERENCES `nha_cung_cap` (`id`),
  ADD CONSTRAINT `phieu_nhap_ibfk_2` FOREIGN KEY (`nhan_vien_id`) REFERENCES `nhan_vien` (`id`);

--
-- Các ràng buộc cho bảng `vat_tu`
--
ALTER TABLE `vat_tu`
  ADD CONSTRAINT `vat_tu_ibfk_1` FOREIGN KEY (`loai_id`) REFERENCES `loai_vat_tu` (`id`),
  ADD CONSTRAINT `vat_tu_ibfk_2` FOREIGN KEY (`don_vi_id`) REFERENCES `don_vi_tinh` (`id`);
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;

--
-- Cấu trúc bảng cho bảng `hoadon`
--

CREATE TABLE `hoadon` (
  `maHDon` varchar(50) NOT NULL,
  `maDH` varchar(50) DEFAULT NULL,
  `maCNKH` varchar(50) DEFAULT NULL,
  `maNV_Lap` varchar(50) DEFAULT NULL,
  `ngaytao` datetime DEFAULT NULL,
  `tongtientruocthue` decimal(15,2) DEFAULT NULL,
  `phuongthucthanhtoan` varchar(50) DEFAULT NULL,
  `trangthai` varchar(50) DEFAULT NULL,
  `diachi` varchar(255) DEFAULT NULL,
  `thuevat` int(11) DEFAULT NULL,
  `tienthue` decimal(15,2) DEFAULT NULL,
  `tongtien` decimal(15,2) DEFAULT NULL,
  `ngaythanhtoan` datetime DEFAULT NULL,
  `sohoadon` varchar(50) DEFAULT NULL,
  `loaihoadon` varchar(50) DEFAULT NULL,
  `ghichu` text DEFAULT NULL,
  PRIMARY KEY (`maHDon`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;
