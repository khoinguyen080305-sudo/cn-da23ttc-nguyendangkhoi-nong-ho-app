-- phpMyAdmin SQL Dump
-- version 5.2.3
-- https://www.phpmyadmin.net/
--
-- Máy chủ: 127.0.0.1
-- Thời gian đã tạo: Th12 18, 2026 lúc 07:48 PM
-- Phiên bản máy phục vụ: 10.11.16-MariaDB
-- Phiên bản PHP: 8.4.27

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
START TRANSACTION;
SET time_zone = "+00:00";


/*!40101 SET @OLD_CHARACTER_SET_CLIENT=@@CHARACTER_SET_CLIENT */;
/*!40101 SET @OLD_CHARACTER_SET_RESULTS=@@CHARACTER_SET_RESULTS */;
/*!40101 SET @OLD_COLLATION_CONNECTION=@@COLLATION_CONNECTION */;
/*!40101 SET NAMES utf8mb4 */;

--
-- Cơ sở dữ liệu: `nong_ho_db`
--

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `danh_muc`
--

CREATE TABLE `danh_muc` (
  `ma_danh_muc` int(11) NOT NULL,
  `ten_danh_muc` varchar(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `danh_muc`
--

INSERT INTO `danh_muc` (`ma_danh_muc`, `ten_danh_muc`) VALUES
(5, 'Hạt'),
(3, 'Lúa gạo'),
(11, 'Nông sản khác'),
(10, 'Nông sản thô'),
(2, 'Rau củ'),
(1, 'Trái cây');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `don_hang`
--

CREATE TABLE `don_hang` (
  `ma_don_hang` int(11) NOT NULL,
  `ma_nguoi_mua` int(11) NOT NULL,
  `ma_san_pham` int(11) NOT NULL,
  `so_luong` decimal(10,2) NOT NULL,
  `don_vi` varchar(20) NOT NULL DEFAULT 'kg',
  `gia` decimal(12,2) NOT NULL,
  `gia_ban_dau` decimal(12,2) DEFAULT NULL,
  `tong_tien` decimal(14,2) DEFAULT NULL,
  `don_vi_gia` varchar(20) NOT NULL DEFAULT 'kg',
  `trang_thai` enum('moi','da_bao_gia','da_xac_nhan','hoan_thanh','da_huy') NOT NULL DEFAULT 'moi',
  `ghi_chu` varchar(255) DEFAULT NULL,
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `don_hang`
--

INSERT INTO `don_hang` (`ma_don_hang`, `ma_nguoi_mua`, `ma_san_pham`, `so_luong`, `don_vi`, `gia`, `gia_ban_dau`, `tong_tien`, `don_vi_gia`, `trang_thai`, `ghi_chu`, `ngay_tao`) VALUES
(1, 5, 6, 1.00, 'kg', 7000.00, 7000.00, 7000.00, 'kg', 'da_huy', '', '2026-11-13 14:36:37'),
(2, 5, 5, 500.00, 'kg', 12000.00, 12000.00, 6000000.00, 'kg', 'hoan_thanh', '', '2026-11-13 14:38:31'),
(3, 5, 5, 60.00, 'kg', 12000.00, 12000.00, 720000.00, 'kg', 'hoan_thanh', '', '2026-11-13 14:52:35'),
(4, 5, 6, 600.00, 'kg', 22000.00, 22000.00, 13200000.00, 'kg', 'hoan_thanh', '', '2026-11-13 15:01:44'),
(5, 5, 10, 2.00, 'chục', 110000.00, 120000.00, 200000.00, 'chục', 'hoan_thanh', '', '2026-11-18 16:29:02'),
(6, 6, 10, 10.00, 'trái', 12000.00, 12000.00, 120000.00, 'trái', 'hoan_thanh', '', '2026-11-29 03:42:23'),
(7, 6, 7, 20.00, 'kg', 12000.00, 12000.00, 240000.00, 'kg', 'da_huy', '', '2026-11-29 03:54:19'),
(8, 6, 9, 5.00, 'kg', 25000.00, 25000.00, 125000.00, 'kg', 'hoan_thanh', 'hàng mới hái chất lượng tốt', '2026-11-29 04:31:07'),
(9, 6, 7, 100.00, 'kg', 12000.00, 12000.00, 1200000.00, 'kg', 'hoan_thanh', 'Giao ở quận 7, TP.HCM', '2026-11-29 04:37:27'),
(10, 6, 8, 100.00, 'kg', 22000.00, 22000.00, 2180000.00, 'kg', 'hoan_thanh', '', '2026-12-09 07:55:00'),
(11, 9, 10, 12.00, 'trái', 13000.00, 13000.00, 156000.00, 'trái', 'hoan_thanh', '', '2026-12-10 15:29:10'),
(12, 6, 16, 5.00, 'kg', 7000.00, 7000.00, 35000.00, 'kg', 'moi', '', '2026-12-15 19:27:46'),
(13, 5, 11, 100.00, 'kg', 10000.00, 10000.00, 1000000.00, 'kg', 'moi', 'Đặt trước mùa vụ (Dự kiến thu hoạch 29/12/2026)', '2026-12-17 17:51:20');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nguoi_dung`
--

CREATE TABLE `nguoi_dung` (
  `ma_nguoi_dung` int(11) NOT NULL,
  `sdt` varchar(15) NOT NULL,
  `mat_khau` varchar(255) NOT NULL,
  `ho_ten` varchar(100) NOT NULL,
  `vai_tro` enum('nguoi_mua','nong_ho','admin') NOT NULL,
  `trang_thai` enum('cho_duyet','da_duyet','khoa') NOT NULL DEFAULT 'cho_duyet',
  `phai_doi_mk` tinyint(1) NOT NULL DEFAULT 0,
  `tinh` varchar(50) DEFAULT NULL,
  `phuong_xa` varchar(100) DEFAULT NULL,
  `dia_chi` varchar(255) DEFAULT NULL,
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nguoi_dung`
--

INSERT INTO `nguoi_dung` (`ma_nguoi_dung`, `sdt`, `mat_khau`, `ho_ten`, `vai_tro`, `trang_thai`, `phai_doi_mk`, `tinh`, `phuong_xa`, `dia_chi`, `ngay_tao`) VALUES
(1, '0900000001', '$2y$12$In2tlK9ZYkmvBIMgaBcoZe2HeKWwaQSyI3iRHSD60HyvSB0rFd7X.', 'Quản Trị Ứng Dụng', 'admin', 'da_duyet', 0, NULL, NULL, NULL, '2026-11-07 14:06:07'),
(2, '0900000002', '$2y$12$w37v6bGGjxEEGO52Ni3Vd.9pXM6YdP/30lQnTI0Iv/gzaV8cMZ0wi', 'Nông Hộ Khôi', 'nong_ho', 'da_duyet', 0, 'Vĩnh Long', 'Xã Bình Phú', '123', '2026-11-07 14:06:07'),
(3, '0900000003', '$2y$10$pUTgm.3Hcbu3ZrIahwWe0ORUzo0Ded9a9/etaPX0fpS6zioUXMm62', 'Nông Hộ Huy', 'nong_ho', 'da_duyet', 0, 'TP. Cần Thơ', NULL, 'Ninh Kiều', '2026-11-07 14:06:07'),
(4, '0900000004', '$2y$10$pUTgm.3Hcbu3ZrIahwWe0ORUzo0Ded9a9/etaPX0fpS6zioUXMm62', 'Nông Hộ Nhựt', 'nong_ho', 'da_duyet', 0, 'Cà Mau', NULL, 'Xã Đất Mũi', '2026-11-07 14:06:07'),
(5, '0900000005', '$2y$10$pUTgm.3Hcbu3ZrIahwWe0ORUzo0Ded9a9/etaPX0fpS6zioUXMm62', 'CH Phước Lộc', 'nguoi_mua', 'da_duyet', 0, 'Lào Cai', 'Phường Âu Lâu', 'số nhà 45', '2026-11-07 14:06:07'),
(6, '0900000006', '$2y$12$WFxcjK9.4owv7ua9A2.J6OevRjT9L3DG7QMlQst235GkOdB47COE6', 'CH Thúy Vy', 'nguoi_mua', 'da_duyet', 0, 'TP. Hồ Chí Minh', 'Phường Gò Vấp', 'Thủ Đức', '2026-11-07 14:06:07'),
(8, '0900000007', '$2y$12$LWtxbal9DvSDbA2MS5He7.Ove6TezyAhwD9LDi.L9d53mhAW5jnny', 'Nông Hộ TLam', 'nong_ho', 'da_duyet', 0, 'Vĩnh Long', NULL, 'xã Long Thành', '2026-11-15 17:15:41'),
(9, '0900000011', '$2y$12$cPESMVGX96veeLP0vLCB1.JAleEPprLWu1uwJw6iPnF08r8q5HNHW', 'CH Rau Sạch', 'nguoi_mua', 'da_duyet', 0, 'Đồng Tháp', 'Phường Hồng Ngự', 'Số nhà 23', '2026-12-10 15:06:57'),
(10, '0900000022', '$2y$12$sK4q7yqtOOoU5Z.v51Fk/.VKsW9.ZItfNzBjH6YXU1t1p113Qf7ue', 'Vườn Nhãn 3 Minh', 'nong_ho', 'cho_duyet', 0, 'Đồng Tháp', 'Phường Cao Lãnh', '112233', '2026-12-11 15:06:21'),
(11, '0900000023', '$2y$12$2qSCd8q21WK.Sg7A6pbeHeX2Ma3QxS/QhfVmmtqITsQSNWqI/9iDG', 'Chú 3', 'nong_ho', 'cho_duyet', 0, 'Tây Ninh', 'Phường Gò Dầu', '123', '2026-12-11 15:07:26');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `nhu_cau`
--

CREATE TABLE `nhu_cau` (
  `ma_nhu_cau` int(11) NOT NULL,
  `ma_nguoi_mua` int(11) NOT NULL,
  `ma_danh_muc` int(11) NOT NULL,
  `ten_nong_san` varchar(100) DEFAULT NULL,
  `so_luong` decimal(10,2) NOT NULL,
  `don_vi` varchar(20) NOT NULL DEFAULT 'kg',
  `gia_toi_da` decimal(12,2) DEFAULT NULL,
  `tinh` varchar(50) NOT NULL,
  `han_can` date NOT NULL,
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `nhu_cau`
--

INSERT INTO `nhu_cau` (`ma_nhu_cau`, `ma_nguoi_mua`, `ma_danh_muc`, `ten_nong_san`, `so_luong`, `don_vi`, `gia_toi_da`, `tinh`, `han_can`, `ngay_tao`) VALUES
(5, 5, 1, 'Thanh Long', 700.00, 'kg', 23000.00, 'Vĩnh Long', '2026-12-19', '2026-11-27 18:11:44'),
(7, 6, 1, 'Thanh Long', 300.00, 'kg', 19000.00, 'TP. Hải Phòng', '2026-12-31', '2026-12-09 18:03:11'),
(8, 6, 5, 'Đậu Phộng', 100.00, 'kg', 17000.00, 'Vĩnh Long', '2026-12-25', '2026-12-10 14:40:10'),
(9, 6, 1, 'Mít', 100.00, 'kg', 20000.00, 'TP. Hồ Chí Minh', '2026-12-25', '2026-12-10 15:05:42'),
(10, 9, 10, 'Dừa', 2.00, 'chục', 110000.00, 'Đồng Tháp', '2026-12-26', '2026-12-10 15:08:34'),
(13, 5, 5, 'Hạt đều', 50.00, 'kg', 15000.00, 'Vĩnh Long', '2026-12-24', '2026-12-10 16:53:30'),
(14, 5, 2, 'Dưa leo', 100.00, 'kg', NULL, 'TP. Đồng Nai', '2026-12-25', '2026-12-10 16:53:56'),
(16, 6, 1, 'Bòn bon', 50.00, 'kg', NULL, 'TP. Hồ Chí Minh', '2026-12-25', '2026-12-15 19:35:27');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `san_pham`
--

CREATE TABLE `san_pham` (
  `ma_san_pham` int(11) NOT NULL,
  `ma_nong_ho` int(11) NOT NULL,
  `ma_danh_muc` int(11) NOT NULL,
  `ten` varchar(150) NOT NULL,
  `san_luong` decimal(10,2) NOT NULL DEFAULT 0.00,
  `don_vi_san_luong` varchar(20) NOT NULL DEFAULT 'kg',
  `gia` decimal(12,2) DEFAULT NULL,
  `don_vi_gia` varchar(20) NOT NULL DEFAULT 'kg',
  `anh` varchar(255) DEFAULT NULL,
  `danh_sach_anh` text DEFAULT NULL,
  `tinh_trang` enum('con_hang','sap_thu_hoach','het_hang') NOT NULL DEFAULT 'con_hang',
  `ngay_thu_hoach` date DEFAULT NULL,
  `chung_nhan` set('vietgap','globalgap','huu_co','ocop') DEFAULT NULL,
  `an` tinyint(1) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `san_pham`
--

INSERT INTO `san_pham` (`ma_san_pham`, `ma_nong_ho`, `ma_danh_muc`, `ten`, `san_luong`, `don_vi_san_luong`, `gia`, `don_vi_gia`, `anh`, `danh_sach_anh`, `tinh_trang`, `ngay_thu_hoach`, `chung_nhan`, `an`, `ngay_tao`) VALUES
(1, 2, 5, 'Đậu phộng', 300.00, 'kg', 10000.00, 'kg', 'sp_2_1796917014_1_0949.webp', '[\"sp_2_1796917014_1_0949.webp\",\"sp_2_1796917014_2_86df.webp\"]', 'con_hang', NULL, NULL, 0, '2026-11-07 14:12:59'),
(2, 3, 1, 'Bưởi Da Xanh Ruột Đỏ', 300.00, 'kg', NULL, 'kg', 'sp_3_1794204631_1_348b.webp', '[\"sp_3_1794204631_1_348b.webp\"]', 'con_hang', NULL, NULL, 0, '2026-11-09 06:10:31'),
(3, 3, 2, 'Đậu bắp', 200.00, 'kg', 7000.00, 'kg', 'sp_3_1794204756_1_a4f3.webp', '[\"sp_3_1794204756_1_a4f3.webp\"]', 'con_hang', NULL, NULL, 0, '2026-11-09 06:12:36'),
(4, 2, 3, 'Gạo ST25', 1.00, 'tấn', 22000.00, 'kg', 'sp_2_1794330443_1_a362.webp', '[\"sp_2_1794330443_1_a362.webp\",\"sp_2_1794330443_2_8a49.webp\"]', 'con_hang', NULL, NULL, 0, '2026-11-10 17:07:23'),
(5, 2, 2, 'Dưa leo', 100.00, 'kg', 12000.00, 'kg', 'sp_2_1796916999_1_268f.webp', '[\"sp_2_1796916999_1_268f.webp\",\"sp_2_1796916999_2_1fe9.webp\"]', 'con_hang', NULL, NULL, 0, '2026-11-10 17:39:14'),
(6, 2, 1, 'Mít thái', 1.90, 'tấn', 25000.00, 'kg', 'sp_2_1794332406_1_ad9b.webp', '[\"sp_2_1794332406_1_ad9b.webp\"]', 'con_hang', NULL, NULL, 0, '2026-11-10 17:40:06'),
(7, 3, 5, 'Đậu phộng', 100.00, 'kg', 12000.00, 'kg', NULL, NULL, 'con_hang', NULL, NULL, 0, '2026-11-11 14:30:21'),
(8, 2, 1, 'Thanh Long Ruột Đỏ', 0.90, 'tấn', 22000.00, 'kg', 'sp_2_1796915472_1_1279.webp', '[\"sp_2_1796915472_1_1279.webp\",\"sp_2_1796915472_2_5919.webp\",\"sp_2_1796915472_3_dd27.webp\"]', 'con_hang', NULL, NULL, 0, '2026-11-14 16:17:05'),
(9, 3, 5, 'Hạt Đều', 85.00, 'kg', 25000.00, 'kg', 'sp_3_1796917043_1_af4f.webp', '[\"sp_3_1796917043_1_af4f.webp\",\"sp_3_1796917043_2_5f81.webp\"]', 'con_hang', NULL, NULL, 0, '2026-11-15 05:20:21'),
(10, 2, 10, 'Dừa', 78.00, 'trái', 13000.00, 'trái', 'sp_2_1796916987_1_f931.webp', '[\"sp_2_1796916987_1_f931.webp\",\"sp_2_1796916987_2_8194.webp\"]', 'con_hang', NULL, NULL, 0, '2026-11-16 13:54:32'),
(11, 2, 1, 'Đu đủ', 300.00, 'kg', 10000.00, 'kg', 'sp_2_1797350216_1_6237.webp', '[\"sp_2_1797350216_1_6237.webp\"]', 'sap_thu_hoach', '2026-12-29', NULL, 0, '2026-12-15 15:56:56'),
(12, 3, 1, 'Chôm chôm thái', 1.00, 'tấn', 18000.00, 'kg', 'sp_3_1797350308_1_4470.webp', '[\"sp_3_1797350308_1_4470.webp\",\"sp_3_1797350308_2_5cec.webp\"]', 'con_hang', NULL, NULL, 0, '2026-12-15 15:58:28'),
(13, 8, 1, 'Vú sữa', 200.00, 'kg', 12000.00, 'kg', 'sp_8_1797351185_1_46ef.webp', '[\"sp_8_1797351185_1_46ef.webp\",\"sp_8_1797351185_2_fc01.webp\"]', 'con_hang', NULL, NULL, 0, '2026-12-15 16:13:05'),
(14, 8, 1, 'Mãng cầu', 120.00, 'kg', 20000.00, 'kg', 'sp_8_1797351210_1_1349.webp', '[\"sp_8_1797351210_1_1349.webp\",\"sp_8_1797351210_2_e258.webp\"]', 'con_hang', NULL, NULL, 0, '2026-12-15 16:13:31'),
(15, 8, 1, 'Quýt', 70.00, 'kg', 13000.00, 'kg', 'sp_8_1797351254_1_962f.webp', '[\"sp_8_1797351254_1_962f.webp\",\"sp_8_1797351254_2_3009.webp\"]', 'con_hang', NULL, NULL, 0, '2026-12-15 16:14:14'),
(16, 8, 1, 'Khế', 40.00, 'kg', 7000.00, 'kg', 'sp_8_1797351337_1_b006.webp', '[\"sp_8_1797351337_1_b006.webp\",\"sp_8_1797351337_2_b4b0.webp\"]', 'con_hang', NULL, NULL, 0, '2026-12-15 16:15:37'),
(17, 8, 1, 'Bòn bon', 100.00, 'kg', 21000.00, 'kg', 'sp_8_1797351422_1_1f0f.webp', '[\"sp_8_1797351422_1_1f0f.webp\",\"sp_8_1797351422_2_78c4.webp\"]', 'con_hang', NULL, NULL, 0, '2026-12-15 16:17:02'),
(18, 8, 2, 'Dưa leo', 60.00, 'kg', 8000.00, 'kg', NULL, NULL, 'con_hang', NULL, NULL, 0, '2026-12-15 19:33:54');

-- --------------------------------------------------------

--
-- Cấu trúc bảng cho bảng `thong_bao`
--

CREATE TABLE `thong_bao` (
  `ma_thong_bao` int(11) NOT NULL,
  `ma_nguoi_nhan` int(11) NOT NULL,
  `noi_dung` varchar(255) NOT NULL,
  `da_doc` tinyint(1) NOT NULL DEFAULT 0,
  `ngay_tao` timestamp NULL DEFAULT current_timestamp()
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

--
-- Đang đổ dữ liệu cho bảng `thong_bao`
--

INSERT INTO `thong_bao` (`ma_thong_bao`, `ma_nguoi_nhan`, `noi_dung`, `da_doc`, `ngay_tao`) VALUES
(1, 6, 'Mật khẩu của bạn vừa được Admin cấp lại tạm thời. Vui lòng đổi mật khẩu mới ngay khi đăng nhập.', 1, '2026-11-10 17:30:57'),
(2, 4, 'Hồ sơ nông hộ của bạn đã được Ban Quản Trị phê duyệt. Bây giờ bạn có thể bắt đầu đăng bán nông sản.', 0, '2026-11-11 15:00:11'),
(3, 2, 'Bạn có yêu cầu đặt mua nông sản [Mít thái] mới. Vui lòng kiểm tra và phản hồi.', 1, '2026-11-13 14:36:37'),
(4, 2, 'Đơn hàng nông sản [Mít thái] đã bị hủy.', 1, '2026-11-13 14:36:41'),
(5, 2, 'Bạn có yêu cầu đặt mua nông sản [Dưa leo] mới. Vui lòng kiểm tra và phản hồi.', 1, '2026-11-13 14:38:31'),
(6, 5, 'Đơn hàng nông sản [Dưa leo] đã được hai bên đồng thuận xác nhận chốt đơn.', 1, '2026-11-13 14:40:37'),
(7, 5, 'Đơn hàng nông sản [Dưa leo] đã giao dịch hoàn thành thành công.', 1, '2026-11-13 14:46:09'),
(8, 2, 'Bạn có yêu cầu đặt mua nông sản [Dưa leo] mới. Vui lòng kiểm tra và phản hồi.', 1, '2026-11-13 14:52:35'),
(9, 5, 'Đơn hàng nông sản [Dưa leo] đã được hai bên đồng thuận xác nhận chốt đơn.', 1, '2026-11-13 14:53:38'),
(10, 2, 'Bạn có yêu cầu đặt mua nông sản [Mít thái] mới. Vui lòng kiểm tra và phản hồi.', 1, '2026-11-13 15:01:44'),
(11, 5, 'Đơn hàng nông sản [Dưa leo] đã giao dịch hoàn thành thành công.', 1, '2026-11-15 04:02:54'),
(12, 5, 'Nông hộ [Nông Hộ Anh Khôi] đã chốt đơn hàng [Mít thái] với tổng thanh toán là 13.200.000 đ.', 1, '2026-11-15 04:04:44'),
(13, 2, 'Mật khẩu của bạn vừa được Admin cấp lại tạm thời. Vui lòng đổi mật khẩu mới ngay khi đăng nhập.', 1, '2026-11-15 04:46:39'),
(14, 6, 'Mật khẩu của bạn vừa được Admin cấp lại tạm thời. Vui lòng đổi mật khẩu mới ngay khi đăng nhập.', 1, '2026-11-15 05:13:54'),
(15, 6, 'Mật khẩu của bạn vừa được Admin cấp lại tạm thời. Vui lòng đổi mật khẩu mới ngay khi đăng nhập.', 1, '2026-11-15 05:14:03'),
(16, 5, 'Đơn hàng nông sản [Mít thái] đã giao dịch hoàn thành thành công.', 0, '2026-11-15 15:45:13'),
(17, 2, 'Bạn có yêu cầu đặt mua nông sản [Dừa] mới. Vui lòng kiểm tra và phản hồi.', 0, '2026-11-18 16:29:02'),
(18, 5, 'Nông hộ [Nông Hộ Khôi] đã chốt đơn hàng [Dừa] với tổng thanh toán là 200.000 đ.', 0, '2026-11-18 16:30:53'),
(19, 5, 'Đơn hàng nông sản [Dừa] đã giao dịch hoàn thành thành công.', 0, '2026-11-18 16:33:30'),
(20, 2, 'Bạn có yêu cầu đặt mua nông sản [Dừa] mới. Vui lòng kiểm tra và phản hồi.', 0, '2026-11-29 03:42:23'),
(21, 6, 'Nông hộ [Nông Hộ Khôi] đã chốt đơn hàng [Dừa] với tổng thanh toán là 120.000 đ.', 0, '2026-11-29 03:52:18'),
(22, 3, 'Bạn có yêu cầu đặt mua nông sản [Đậu phộng] mới. Vui lòng kiểm tra và phản hồi.', 0, '2026-11-29 03:54:19'),
(23, 3, 'Bạn có yêu cầu đặt mua nông sản [Hạt Đều] mới. Vui lòng kiểm tra và phản hồi.', 0, '2026-11-29 04:31:07'),
(24, 6, 'Nông hộ [Nông Hộ Huy] đã chốt đơn hàng [Hạt Đều] với tổng thanh toán là 125.000 đ.', 0, '2026-11-29 04:36:26'),
(25, 3, 'Đơn hàng nông sản [Đậu phộng] đã bị hủy.', 0, '2026-11-29 04:36:53'),
(26, 3, 'Bạn có yêu cầu đặt mua nông sản [Đậu phộng] mới. Vui lòng kiểm tra và phản hồi.', 0, '2026-11-29 04:37:27'),
(27, 6, 'Đơn hàng nông sản [Dừa] đã giao dịch hoàn thành thành công.', 0, '2026-11-30 17:06:44'),
(28, 2, 'Quản trị viên đã cấp lại mật khẩu cho tài khoản theo yêu cầu của bạn. Mật khẩu mới đã được kích hoạt thành công.', 0, '2026-12-05 14:01:18'),
(29, 2, 'Quản trị viên đã cấp lại mật khẩu cho tài khoản theo yêu cầu của bạn. Mật khẩu mới đã được kích hoạt thành công.', 0, '2026-12-05 14:01:26'),
(30, 2, 'Bạn có yêu cầu đặt mua nông sản [Thanh Long Ruột Đỏ] mới. Vui lòng kiểm tra và phản hồi.', 0, '2026-12-09 07:55:00'),
(31, 6, 'Nông hộ [Nông Hộ Khôi] đã chốt đơn hàng [Thanh Long Ruột Đỏ] với tổng thanh toán là 2.180.000 đ.', 0, '2026-12-09 07:56:14'),
(32, 6, 'Đơn hàng nông sản [Thanh Long Ruột Đỏ] đã giao dịch hoàn thành thành công.', 0, '2026-12-10 15:10:13'),
(33, 2, 'Bạn có yêu cầu đặt mua nông sản [Dừa] mới. Vui lòng kiểm tra và phản hồi.', 0, '2026-12-10 15:29:10'),
(34, 9, 'Nông hộ [Nông Hộ Khôi] đã chốt đơn hàng [Dừa] với tổng thanh toán là 156.000 đ.', 0, '2026-12-10 16:49:39'),
(35, 9, 'Đơn hàng nông sản [Dừa] đã giao dịch hoàn thành thành công.', 0, '2026-12-10 16:49:43'),
(36, 6, 'Nông hộ [Nông Hộ Huy] đã chốt đơn hàng [Đậu phộng] với tổng thanh toán là 1.200.000 đ.', 0, '2026-12-15 15:58:43'),
(37, 6, 'Đơn hàng nông sản [Đậu phộng] đã giao dịch hoàn thành thành công.', 0, '2026-12-15 15:59:23'),
(38, 6, 'Đơn hàng nông sản [Hạt Đều] đã giao dịch hoàn thành thành công.', 0, '2026-12-15 15:59:29'),
(39, 8, 'Hồ sơ nông hộ của bạn đã được Quản Trị Viên phê duyệt. Bây giờ bạn có thể bắt đầu đăng bán nông sản.', 0, '2026-12-15 16:01:46'),
(40, 8, 'Bạn có yêu cầu đặt mua nông sản [Khế] mới. Vui lòng kiểm tra và phản hồi.', 0, '2026-12-15 19:27:46'),
(41, 2, 'Bạn có yêu cầu đặt mua nông sản [Đu đủ] mới. Vui lòng kiểm tra và phản hồi.', 0, '2026-12-17 17:51:20');

--
-- Chỉ mục cho các bảng đã đổ
--

--
-- Chỉ mục cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  ADD PRIMARY KEY (`ma_danh_muc`),
  ADD UNIQUE KEY `ten_danh_muc` (`ten_danh_muc`);

--
-- Chỉ mục cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD PRIMARY KEY (`ma_don_hang`),
  ADD KEY `ma_nguoi_mua` (`ma_nguoi_mua`),
  ADD KEY `ma_san_pham` (`ma_san_pham`);

--
-- Chỉ mục cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  ADD PRIMARY KEY (`ma_nguoi_dung`),
  ADD UNIQUE KEY `sdt` (`sdt`);

--
-- Chỉ mục cho bảng `nhu_cau`
--
ALTER TABLE `nhu_cau`
  ADD PRIMARY KEY (`ma_nhu_cau`),
  ADD KEY `ma_nguoi_mua` (`ma_nguoi_mua`),
  ADD KEY `ma_danh_muc` (`ma_danh_muc`);

--
-- Chỉ mục cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  ADD PRIMARY KEY (`ma_san_pham`),
  ADD KEY `ma_nong_ho` (`ma_nong_ho`),
  ADD KEY `ma_danh_muc` (`ma_danh_muc`);

--
-- Chỉ mục cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD PRIMARY KEY (`ma_thong_bao`),
  ADD KEY `ma_nguoi_nhan` (`ma_nguoi_nhan`);

--
-- AUTO_INCREMENT cho các bảng đã đổ
--

--
-- AUTO_INCREMENT cho bảng `danh_muc`
--
ALTER TABLE `danh_muc`
  MODIFY `ma_danh_muc` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=14;

--
-- AUTO_INCREMENT cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  MODIFY `ma_don_hang` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=18;

--
-- AUTO_INCREMENT cho bảng `nguoi_dung`
--
ALTER TABLE `nguoi_dung`
  MODIFY `ma_nguoi_dung` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT cho bảng `nhu_cau`
--
ALTER TABLE `nhu_cau`
  MODIFY `ma_nhu_cau` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=20;

--
-- AUTO_INCREMENT cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  MODIFY `ma_san_pham` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=23;

--
-- AUTO_INCREMENT cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  MODIFY `ma_thong_bao` int(11) NOT NULL AUTO_INCREMENT, AUTO_INCREMENT=56;

--
-- Ràng buộc đối với các bảng kết xuất
--

--
-- Ràng buộc cho bảng `don_hang`
--
ALTER TABLE `don_hang`
  ADD CONSTRAINT `don_hang_ibfk_1` FOREIGN KEY (`ma_nguoi_mua`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE,
  ADD CONSTRAINT `don_hang_ibfk_2` FOREIGN KEY (`ma_san_pham`) REFERENCES `san_pham` (`ma_san_pham`);

--
-- Ràng buộc cho bảng `nhu_cau`
--
ALTER TABLE `nhu_cau`
  ADD CONSTRAINT `nhu_cau_ibfk_1` FOREIGN KEY (`ma_nguoi_mua`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE,
  ADD CONSTRAINT `nhu_cau_ibfk_2` FOREIGN KEY (`ma_danh_muc`) REFERENCES `danh_muc` (`ma_danh_muc`);

--
-- Ràng buộc cho bảng `san_pham`
--
ALTER TABLE `san_pham`
  ADD CONSTRAINT `san_pham_ibfk_1` FOREIGN KEY (`ma_nong_ho`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE,
  ADD CONSTRAINT `san_pham_ibfk_2` FOREIGN KEY (`ma_danh_muc`) REFERENCES `danh_muc` (`ma_danh_muc`);

--
-- Ràng buộc cho bảng `thong_bao`
--
ALTER TABLE `thong_bao`
  ADD CONSTRAINT `thong_bao_ibfk_1` FOREIGN KEY (`ma_nguoi_nhan`) REFERENCES `nguoi_dung` (`ma_nguoi_dung`) ON DELETE CASCADE;
COMMIT;

/*!40101 SET CHARACTER_SET_CLIENT=@OLD_CHARACTER_SET_CLIENT */;
/*!40101 SET CHARACTER_SET_RESULTS=@OLD_CHARACTER_SET_RESULTS */;
/*!40101 SET COLLATION_CONNECTION=@OLD_COLLATION_CONNECTION */;
