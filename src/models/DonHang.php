<?php
// ==============================================================================
// MODEL ĐƠN HÀNG: models/DonHang.php
// Quản lý Giỏ Hàng (chỉ cho người mua), Quy trình 3 bước đơn hàng, Thương lượng giá 1 cột
// Tự động trừ kho khi đơn sang 'da_xac_nhan' và gửi thông báo chuông
// ==============================================================================

class DonHang {
    private $db;
    private $coCotGiaBanDau = null;
    private $coCotTongTien = null;

    public function __construct($ketnoi) {
        $this->db = $ketnoi;
    }

    /**
     * Cột gia_ban_dau đã có sẵn trong schema don_hang
     */
    public function coCotGiaBanDau() {
        return true;
    }

    /**
     * Cột tong_tien đã có sẵn trong schema don_hang
     */
    public function coCotTongTien() {
        return true;
    }

    // ========================================================
    // 1. QUẢN LÝ GIỎ HÀNG (LƯU TRONG $_SESSION['gio_hang'])
    // CHỈ VAI TRÒ 'nguoi_mua' MỚI ĐƯỢC PHÉP THAO TÁC
    // ========================================================

    public function themGioHang($maSanPham, $soLuong = 1, $giaDeNghi = null, $ghiChu = '') {
        if (!isset($_SESSION['gio_hang'])) {
            $_SESSION['gio_hang'] = [];
        }

        $soLuong = max(0.1, (float)$soLuong);
        $ghiChuClean = trim((string)$ghiChu);

        if (isset($_SESSION['gio_hang'][$maSanPham])) {
            $_SESSION['gio_hang'][$maSanPham]['so_luong'] += $soLuong;
            if ($giaDeNghi !== null && $giaDeNghi > 0) {
                $_SESSION['gio_hang'][$maSanPham]['gia_de_nghi'] = (float)$giaDeNghi;
            }
            if ($ghiChuClean !== '') {
                $_SESSION['gio_hang'][$maSanPham]['ghi_chu'] = $ghiChuClean;
            }
        } else {
            $_SESSION['gio_hang'][$maSanPham] = [
                'so_luong'     => $soLuong,
                'gia_de_nghi'  => ($giaDeNghi !== null && $giaDeNghi > 0) ? (float)$giaDeNghi : null,
                'ghi_chu'      => $ghiChuClean
            ];
        }
        return $this->demMonGioHang();
    }

    public function capNhatGioHang($maSanPham, $soLuong, $giaDeNghi = null, $ghiChu = null) {
        if (isset($_SESSION['gio_hang'][$maSanPham])) {
            $soLuong = (float)$soLuong;
            if ($soLuong <= 0) {
                unset($_SESSION['gio_hang'][$maSanPham]);
            } else {
                $_SESSION['gio_hang'][$maSanPham]['so_luong'] = $soLuong;
                if ($giaDeNghi !== null) {
                    $_SESSION['gio_hang'][$maSanPham]['gia_de_nghi'] = ($giaDeNghi > 0) ? (float)$giaDeNghi : null;
                }
                if ($ghiChu !== null) {
                    $_SESSION['gio_hang'][$maSanPham]['ghi_chu'] = trim((string)$ghiChu);
                }
            }
        }
        return true;
    }

    public function capNhatGhiChuGioHang($dsGhiChu = []) {
        if (!is_array($dsGhiChu) || empty($_SESSION['gio_hang'])) {
            return;
        }
        foreach ($dsGhiChu as $maSP => $ghiChu) {
            $maSpInt = (int)$maSP;
            if (isset($_SESSION['gio_hang'][$maSpInt])) {
                $_SESSION['gio_hang'][$maSpInt]['ghi_chu'] = trim((string)$ghiChu);
            }
        }
    }

    public function xoaKhoiGioHang($maSanPham) {
        if (isset($_SESSION['gio_hang'][$maSanPham])) {
            unset($_SESSION['gio_hang'][$maSanPham]);
        }
        return true;
    }

    public function demMonGioHang() {
        return isset($_SESSION['gio_hang']) ? count($_SESSION['gio_hang']) : 0;
    }

    public function layChiTietGioHang($modelSanPham) {
        if (empty($_SESSION['gio_hang'])) return [];

        $danhSachGio = [];
        foreach ($_SESSION['gio_hang'] as $maSP => $thongTin) {
            $sp = $modelSanPham->chiTiet($maSP);
            if ($sp && $sp['an'] == 0) {
                $sp['so_luong_dat'] = $thongTin['so_luong'];
                // Nếu sản phẩm có giá niêm yết thì ưu tiên, nếu không thì lấy giá người mua đề xuất
                $sp['gia_ap_dung']  = ($thongTin['gia_de_nghi'] !== null && $thongTin['gia_de_nghi'] > 0) 
                                      ? $thongTin['gia_de_nghi'] 
                                      : $sp['gia'];
                $sp['ghi_chu_dat']  = $thongTin['ghi_chu'] ?? '';
                $danhSachGio[] = $sp;
            } else {
                unset($_SESSION['gio_hang'][$maSP]);
            }
        }
        return $danhSachGio;
    }

    public function xoaSachGioHang() {
        unset($_SESSION['gio_hang']);
    }

    // ========================================================
    // 2. TẠO ĐƠN HÀNG VÀ THEO DÕI VÒNG ĐỜI ĐƠN
    // ========================================================

    /**
     * Tạo đơn hàng mới từ giỏ hàng
     */
    public function taoDonHang($maNguoiMua, $maSanPham, $soLuong, $donVi, $gia, $donViGia, $ghiChu = '', $giaBanDau = null, $tongTien = null) {
        $coGiaBanDau = $this->coCotGiaBanDau();
        $coTongTien  = $this->coCotTongTien();

        if ($giaBanDau === null || (float)$giaBanDau <= 0) {
            $spGoc = mysqli_fetch_assoc(mysqli_query($this->db, "SELECT gia FROM san_pham WHERE ma_san_pham = " . (int)$maSanPham));
            $giaBanDau = (!empty($spGoc['gia']) && (float)$spGoc['gia'] > 0) ? (float)$spGoc['gia'] : (float)$gia;
        }

        if ($tongTien === null || (float)$tongTien <= 0) {
            $tongTien = round((float)$gia * (float)$soLuong);
        }

        $cols = ['ma_nguoi_mua', 'ma_san_pham', 'so_luong', 'don_vi', 'gia'];
        $placeholders = ['?', '?', '?', '?', '?'];
        $params = [$maNguoiMua, $maSanPham, $soLuong, $donVi, $gia];
        $types = "iidsd";

        if ($coGiaBanDau) {
            $cols[] = 'gia_ban_dau';
            $placeholders[] = '?';
            $params[] = $giaBanDau;
            $types .= "d";
        }
        if ($coTongTien) {
            $cols[] = 'tong_tien';
            $placeholders[] = '?';
            $params[] = $tongTien;
            $types .= "d";
        }

        $cols[] = 'don_vi_gia';
        $placeholders[] = '?';
        $params[] = $donViGia;
        $types .= "s";

        $cols[] = 'trang_thai';
        $placeholders[] = "'moi'";

        $cols[] = 'ghi_chu';
        $placeholders[] = '?';
        $params[] = $ghiChu;
        $types .= "s";

        $cauLenh = "INSERT INTO don_hang (" . implode(', ', $cols) . ") VALUES (" . implode(', ', $placeholders) . ")";
        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        
        if (mysqli_stmt_execute($stmt)) {
            $maDonHang = mysqli_insert_id($this->db);

            // Gửi thông báo đến Nông Hộ sở hữu sản phẩm (truy vấn có Prepared Statement & ép kiểu int an toàn)
            $maSpInt = (int)$maSanPham;
            $stmtSp = mysqli_prepare($this->db, "SELECT ma_nong_ho, ten FROM san_pham WHERE ma_san_pham = ?");
            if ($stmtSp) {
                mysqli_stmt_bind_param($stmtSp, "i", $maSpInt);
                mysqli_stmt_execute($stmtSp);
                $resSp = mysqli_stmt_get_result($stmtSp);
                $sp = mysqli_fetch_assoc($resSp);
                if ($sp) {
                    $noiDung = "Bạn có yêu cầu đặt mua nông sản [" . $sp['ten'] . "] mới. Vui lòng kiểm tra và phản hồi.";
                    $this->guiThongBao((int)$sp['ma_nong_ho'], $noiDung);
                }
            }

            return $maDonHang;
        }
        return false;
    }

    /**
     * Lấy danh sách đơn hàng phân theo Tab & Hỗ trợ Bộ lọc nâng cao (Dùng chung cho cả Người Mua & Nông Hộ)
     * $vaiTro: 'nguoi_mua' hoặc 'nong_ho'
     * $tab: 'dang_xu_ly', 'da_xac_nhan', 'lich_su'
     * $boLoc: mảng chứa các tiêu chí lọc ['tu_khoa', 'quy_mo', 'xu_ly', 'thoi_gian', 'sap_xep']
     */
    public function layDanhSachTheoTab($maNguoiDung, $vaiTro, $tab = 'dang_xu_ly', $boLoc = []) {
        $cauLenh = "SELECT dh.*, sp.ten AS ten_san_pham, sp.anh, sp.ma_nong_ho,
                    sp.gia AS gia_goc_sp, sp.don_vi_gia AS don_vi_gia_sp,
                    sp.san_luong AS san_luong_kho, sp.don_vi_san_luong,
                    nm.ho_ten AS ten_nguoi_mua, nm.sdt AS sdt_nguoi_mua, nm.dia_chi AS dia_chi_nguoi_mua, nm.phuong_xa AS phuong_xa_nguoi_mua, nm.tinh AS tinh_nguoi_mua,
                    nh.ho_ten AS ten_nong_ho, nh.sdt AS sdt_nong_ho, nh.tinh AS tinh_nong_ho, nh.phuong_xa AS phuong_xa_nong_ho, nh.dia_chi AS dia_chi_nong_ho
                    FROM don_hang dh
                    JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
                    JOIN nguoi_dung nm ON dh.ma_nguoi_mua = nm.ma_nguoi_dung
                    JOIN nguoi_dung nh ON sp.ma_nong_ho = nh.ma_nguoi_dung
                    WHERE ";

        if ($vaiTro === 'nguoi_mua') {
            $cauLenh .= "dh.ma_nguoi_mua = ? ";
        } else {
            $cauLenh .= "sp.ma_nong_ho = ? ";
        }

        $params = [$maNguoiDung];
        $types  = "i";

        // 1. Phân theo Tab chính
        switch ($tab) {
            case 'da_xac_nhan':
                $cauLenh .= "AND dh.trang_thai = 'da_xac_nhan' ";
                break;
            case 'lich_su':
                $cauLenh .= "AND dh.trang_thai IN ('hoan_thanh', 'da_huy') ";
                break;
            case 'dang_xu_ly':
            default:
                $cauLenh .= "AND dh.trang_thai IN ('moi', 'da_bao_gia') ";
                break;
        }

        // 2. Tìm kiếm từ khóa (Mã đơn, Tên nông sản, Tên/SĐT đối tác)
        if (!empty($boLoc['tu_khoa'])) {
            $tuKhoa = trim($boLoc['tu_khoa']);
            $maSo = preg_replace('/[^0-9]/', '', $tuKhoa);
            if ($maSo !== '' && is_numeric($maSo)) {
                $cauLenh .= "AND (dh.ma_don_hang = ? OR sp.ten LIKE ? OR nm.ho_ten LIKE ? OR nh.ho_ten LIKE ? OR nm.sdt LIKE ? OR nh.sdt LIKE ?) ";
                $like = "%$tuKhoa%";
                $params[] = (int)$maSo;
                $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
                $types   .= "isssss";
            } else {
                $cauLenh .= "AND (sp.ten LIKE ? OR nm.ho_ten LIKE ? OR nh.ho_ten LIKE ? OR nm.sdt LIKE ? OR nh.sdt LIKE ?) ";
                $like = "%$tuKhoa%";
                $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like; $params[] = $like;
                $types   .= "sssss";
            }
        }

        // 3. Lọc theo Quy mô đơn (Đơn sỉ từ 500 kg trở lên vs Đơn mua lẻ dưới 500 kg)
        if (!empty($boLoc['quy_mo'])) {
            if ($boLoc['quy_mo'] === 'si') {
                $cauLenh .= "AND (
                    (CASE 
                        WHEN dh.don_vi IN ('tấn', 'tan') THEN dh.so_luong * 1000
                        WHEN dh.don_vi IN ('nửa ký', 'nua ky', 'nửa_ký', 'nua_ky') THEN dh.so_luong * 0.5
                        ELSE dh.so_luong 
                    END) >= 500
                ) ";
            } elseif ($boLoc['quy_mo'] === 'thuong') {
                $cauLenh .= "AND (
                    (CASE 
                        WHEN dh.don_vi IN ('tấn', 'tan') THEN dh.so_luong * 1000
                        WHEN dh.don_vi IN ('nửa ký', 'nua ky', 'nửa_ký', 'nua_ky') THEN dh.so_luong * 0.5
                        ELSE dh.so_luong 
                    END) < 500
                ) ";
            }
        }

        // 4. Lọc theo Tình trạng xử lý
        if (!empty($boLoc['xu_ly'])) {
            if ($boLoc['xu_ly'] === 'can_xu_ly') {
                if ($vaiTro === 'nong_ho') {
                    $cauLenh .= "AND dh.trang_thai = 'moi' ";
                } else {
                    $cauLenh .= "AND dh.trang_thai = 'da_bao_gia' ";
                }
            } elseif ($boLoc['xu_ly'] === 'cho_doi_tac') {
                if ($vaiTro === 'nong_ho') {
                    $cauLenh .= "AND dh.trang_thai = 'da_bao_gia' ";
                } else {
                    $cauLenh .= "AND dh.trang_thai = 'moi' ";
                }
            }
        }

        // 5. Lọc theo Thời gian
        if (!empty($boLoc['thoi_gian'])) {
            if ($boLoc['thoi_gian'] === 'hom_nay') {
                $cauLenh .= "AND DATE(dh.ngay_tao) = CURDATE() ";
            } elseif ($boLoc['thoi_gian'] === '7_ngay') {
                $cauLenh .= "AND dh.ngay_tao >= DATE_SUB(NOW(), INTERVAL 7 DAY) ";
            } elseif ($boLoc['thoi_gian'] === 'thang_nay') {
                $cauLenh .= "AND MONTH(dh.ngay_tao) = MONTH(CURDATE()) AND YEAR(dh.ngay_tao) = YEAR(CURDATE()) ";
            }
        }

        // 6. Sắp xếp thứ tự
        $sapXep = $boLoc['sap_xep'] ?? 'moi_nhat';
        switch ($sapXep) {
            case 'cu_nhat':
                $cauLenh .= "ORDER BY dh.ma_don_hang ASC";
                break;
            case 'gia_cao':
                $cauLenh .= "ORDER BY (dh.gia * dh.so_luong) DESC, dh.ma_don_hang DESC";
                break;
            case 'so_luong_lon':
                $cauLenh .= "ORDER BY dh.so_luong DESC, dh.ma_don_hang DESC";
                break;
            case 'moi_nhat':
            default:
                $cauLenh .= "ORDER BY dh.ma_don_hang DESC";
                break;
        }

        $stmt = mysqli_prepare($this->db, $cauLenh);
        if (!empty($types)) {
            mysqli_stmt_bind_param($stmt, $types, ...$params);
        }
        mysqli_stmt_execute($stmt);
        $ketQua = mysqli_stmt_get_result($stmt);

        $danhSach = [];
        while ($dong = mysqli_fetch_assoc($ketQua)) {
            $danhSach[] = $dong;
        }
        return $danhSach;
    }

    /**
     * Đếm số lượng đơn hàng theo từng tab để hiện con số trên mỗi tab
     */
    public function demTheoCacTab($maNguoiDung, $vaiTro) {
        $dem = [
            'dang_xu_ly'  => 0,
            'da_xac_nhan' => 0,
            'lich_su'     => 0,
            'moi'         => 0
        ];
        
        $cauLenh = "SELECT dh.trang_thai, COUNT(*) AS tong
                    FROM don_hang dh
                    JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
                    WHERE ";
        if ($vaiTro === 'nguoi_mua') {
            $cauLenh .= "dh.ma_nguoi_mua = ? ";
        } else {
            $cauLenh .= "sp.ma_nong_ho = ? ";
        }
        $cauLenh .= "GROUP BY dh.trang_thai";

        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, "i", $maNguoiDung);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        
        while ($row = mysqli_fetch_assoc($res)) {
            $st = $row['trang_thai'];
            $sl = (int)$row['tong'];
            if ($st === 'moi') {
                $dem['dang_xu_ly'] += $sl;
                $dem['moi'] += $sl;
            } elseif ($st === 'da_bao_gia') {
                $dem['dang_xu_ly'] += $sl;
                if ($vaiTro === 'nguoi_mua') {
                    $dem['moi'] += $sl;
                }
            } elseif ($st === 'da_xac_nhan') {
                $dem['da_xac_nhan'] += $sl;
            } elseif (in_array($st, ['hoan_thanh', 'da_huy'])) {
                $dem['lich_su'] += $sl;
            }
        }
        return $dem;
    }

    /**
     * Chi tiết 1 đơn hàng (kèm giá gốc sản phẩm để đối chiếu giảm giá sỉ)
     */
    public function chiTiet($maDonHang) {
        $cauLenh = "SELECT dh.*, sp.ten AS ten_san_pham, sp.anh, sp.ma_nong_ho,
                    sp.gia AS gia_goc_sp, sp.don_vi_gia AS don_vi_gia_sp,
                    sp.san_luong AS san_luong_kho, sp.don_vi_san_luong,
                    nm.ho_ten AS ten_nguoi_mua, nm.sdt AS sdt_nguoi_mua, nm.dia_chi AS dia_chi_nguoi_mua, nm.phuong_xa AS phuong_xa_nguoi_mua, nm.tinh AS tinh_nguoi_mua,
                    nh.ho_ten AS ten_nong_ho, nh.sdt AS sdt_nong_ho, nh.tinh AS tinh_nong_ho, nh.phuong_xa AS phuong_xa_nong_ho, nh.dia_chi AS dia_chi_nong_ho
                    FROM don_hang dh
                    JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
                    JOIN nguoi_dung nm ON dh.ma_nguoi_mua = nm.ma_nguoi_dung
                    JOIN nguoi_dung nh ON sp.ma_nong_ho = nh.ma_nguoi_dung
                    WHERE dh.ma_don_hang = ? LIMIT 1";
        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, "i", $maDonHang);
        mysqli_stmt_execute($stmt);
        return mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
    }

    /**
     * Nông Hộ báo giá mới / chiết khấu sỉ (chuyển sang 'da_bao_gia')
     * Tự tính lại tổng tiền trên server từ giá mới, số lượng trong CSDL và số tiền giảm hợp lệ.
     */
    public function nongHoBaoGia($maDonHang, $maNongHo, $giaMoi, $ghiChu = null, $tienGiam = 0) {
        $maDonHang = (int)$maDonHang;
        $maNongHo  = (int)$maNongHo;
        $giaMoi    = (float)$giaMoi;
        $tienGiam  = max(0, round((float)$tienGiam));

        if ($maDonHang <= 0 || $giaMoi <= 0) {
            return ['thanh_cong' => false, 'thong_bao' => 'Mức giá báo lại phải lớn hơn 0.'];
        }

        $don = $this->chiTiet($maDonHang);
        if (!$don || (int)$don['ma_nong_ho'] !== $maNongHo || !in_array($don['trang_thai'], ['moi', 'da_bao_gia'], true)) {
            return ['thanh_cong' => false, 'thong_bao' => 'Không thể gửi báo giá cho đơn hàng này.'];
        }

        $coGiaBanDau = $this->coCotGiaBanDau();
        $coTongTien  = $this->coCotTongTien();

        // Luôn lấy giá ban đầu từ CSDL, không tin cậy dữ liệu gửi từ client
        $giaBanDauCapNhat = (!empty($don['gia_ban_dau']) && (float)$don['gia_ban_dau'] > 0)
            ? (float)$don['gia_ban_dau']
            : (float)$don['gia'];

        $tienHangCoSo = round($giaMoi * (float)$don['so_luong']);
        if ($tienHangCoSo > 0 && $tienGiam >= $tienHangCoSo) {
            return [
                'thanh_cong' => false,
                'thong_bao'  => 'Số tiền bớt cho khách phải nhỏ hơn tổng tiền hàng (' . dinh_dang_tien($tienHangCoSo) . ').'
            ];
        }

        $tongTienCapNhat = round($tienHangCoSo - $tienGiam);

        $setParts = ["gia = ?", "trang_thai = 'da_bao_gia'"];
        $params   = [$giaMoi];
        $types    = "d";

        if ($coGiaBanDau) {
            $setParts[] = "gia_ban_dau = ?";
            $params[]   = $giaBanDauCapNhat;
            $types     .= "d";
        }
        if ($coTongTien) {
            $setParts[] = "tong_tien = ?";
            $params[]   = $tongTienCapNhat;
            $types     .= "d";
        }
        if ($ghiChu !== null && trim($ghiChu) !== '') {
            $setParts[] = "ghi_chu = ?";
            $params[]   = $ghiChu;
            $types     .= "s";
        }

        $cauLenh = "UPDATE don_hang SET " . implode(", ", $setParts) . " WHERE ma_don_hang = ?";
        $params[] = $maDonHang;
        $types   .= "i";

        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, $types, ...$params);
        
        if (mysqli_stmt_execute($stmt)) {
            $maHienThi = ma_hien_thi('don_hang', $maDonHang);
            $thongBao = "Nông hộ [" . $don['ten_nong_ho'] . "] đã gửi mức báo giá mới (" . dinh_dang_tien($tongTienCapNhat) . " tổng cộng) cho đơn hàng #" . $maHienThi . ".";
            if (!empty($ghiChu)) {
                $thongBao .= " Kèm lưu ý: " . $ghiChu;
            }
            $this->guiThongBao($don['ma_nguoi_mua'], $thongBao);
            return ['thanh_cong' => true, 'tong_tien' => $tongTienCapNhat];
        }
        return ['thanh_cong' => false, 'thong_bao' => 'Không thể gửi báo giá cho đơn hàng này.'];
    }

    /**
     * Chấp nhận đơn / Xác nhận đồng thuận (Chuyển sang 'da_xac_nhan' và TỰ ĐỘNG TRỪ KHO)
     * - KIỂM TRA CHẶT TỒN KHO TRƯỚC KHI CHỐT ĐƠN (CHỐNG OVERSELLING / BÁN VƯỢT KHO)
     * - DÙNG TRANSACTION ĐẢM BẢO KHÔNG BỊ TRỪ KHO OAN NẾU LỖI HỆ THỐNG
     * Hỗ trợ Nông Hộ chỉnh giá chốt & tiền bớt trực tiếp khi chốt đơn ($giaChot, $ghiChu, $tienGiam)
     */
    public function xacNhanDonHang($maDonHang, $maNguoiThaoTac, $vaiTro, $modelSanPham, $giaChot = null, $ghiChu = null, $tienGiam = 0) {
        $maDonHang = (int)$maDonHang;
        if ($maDonHang <= 0) {
            return ['thanh_cong' => false, 'thong_bao' => 'Không tìm thấy thông tin đơn hàng cần xác nhận.'];
        }

        // Bắt đầu giao dịch an toàn (Transaction) & khóa dòng đơn hàng chống chốt / trừ kho 2 lần đồng thời
        mysqli_begin_transaction($this->db);

        try {
            $stmtLockDon = mysqli_prepare($this->db, "SELECT ma_don_hang, trang_thai FROM don_hang WHERE ma_don_hang = ? FOR UPDATE");
            if (!$stmtLockDon) {
                mysqli_rollback($this->db);
                return ['thanh_cong' => false, 'thong_bao' => 'Lỗi hệ thống khi kiểm tra đơn hàng. Vui lòng thử lại.'];
            }
            mysqli_stmt_bind_param($stmtLockDon, "i", $maDonHang);
            mysqli_stmt_execute($stmtLockDon);
            $donLock = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtLockDon));
            if (!$donLock) {
                mysqli_rollback($this->db);
                return ['thanh_cong' => false, 'thong_bao' => 'Không tìm thấy thông tin đơn hàng cần xác nhận.'];
            }

            $don = $this->chiTiet($maDonHang);
            if (!$don) {
                mysqli_rollback($this->db);
                return ['thanh_cong' => false, 'thong_bao' => 'Không tìm thấy thông tin đơn hàng cần xác nhận.'];
            }

            // Kiểm tra quyền: Nông hộ chỉ thao tác đơn của vườn mình; Người mua chỉ thao tác đơn của mình
            if ($vaiTro === 'nong_ho' && (int)$don['ma_nong_ho'] !== (int)$maNguoiThaoTac) {
                mysqli_rollback($this->db);
                return ['thanh_cong' => false, 'thong_bao' => 'Bạn không có quyền thao tác trên đơn hàng của nhà vườn khác.'];
            }
            if ($vaiTro === 'nguoi_mua' && (int)$don['ma_nguoi_mua'] !== (int)$maNguoiThaoTac) {
                mysqli_rollback($this->db);
                return ['thanh_cong' => false, 'thong_bao' => 'Bạn không có quyền thao tác trên đơn hàng của người mua khác.'];
            }
            if (!in_array($vaiTro, ['nong_ho', 'nguoi_mua'], true)) {
                mysqli_rollback($this->db);
                return ['thanh_cong' => false, 'thong_bao' => 'Tài khoản của bạn không có quyền xác nhận đơn hàng.'];
            }

            // Đơn đã chốt hoặc đã hoàn thành / đã hủy thì không được xác nhận lại
            if ($don['trang_thai'] === 'da_xac_nhan') {
                mysqli_rollback($this->db);
                return ['thanh_cong' => false, 'thong_bao' => 'Đơn hàng này đã được xác nhận trước đó.'];
            }
            if (in_array($don['trang_thai'], ['hoan_thanh', 'da_huy'], true)) {
                mysqli_rollback($this->db);
                return ['thanh_cong' => false, 'thong_bao' => 'Đơn hàng đã hoàn thành hoặc đã bị hủy, không thể chốt đơn.'];
            }

            // Khóa dòng sản phẩm để đọc tồn kho mới nhất trước khi trừ kho
            $maSanPhamInt = (int)$don['ma_san_pham'];
            $stmtLockSp = mysqli_prepare($this->db, "SELECT ma_san_pham FROM san_pham WHERE ma_san_pham = ? FOR UPDATE");
            if ($stmtLockSp) {
                mysqli_stmt_bind_param($stmtLockSp, "i", $maSanPhamInt);
                mysqli_stmt_execute($stmtLockSp);
                mysqli_stmt_get_result($stmtLockSp);
            }

            // =========================================================================
            // KIỂM TRA TỒN KHO TRƯỚC KHI CHỐT ĐƠN (CHỐNG OVERSELLING / BÁN VƯỢT TỒN KHO)
            // =========================================================================
            $sp = $modelSanPham->chiTiet($maSanPhamInt);
            if (!$sp || (int)$sp['an'] === 1) {
                mysqli_rollback($this->db);
                return [
                    'thanh_cong' => false, 
                    'thong_bao'  => 'Nông sản này hiện không còn kinh doanh hoặc đã bị ẩn khỏi sàn.'
                ];
            }

            // Quy đổi số lượng đặt mua sang đơn vị tính của kho sản phẩm
            $coTheQuyDoiKho = true;
            $soLuongTruKho  = quy_doi_don_vi($don['so_luong'], $don['don_vi'], $sp['don_vi_san_luong'], $coTheQuyDoiKho);
            $sanLuongHienCo = (float)$sp['san_luong'];

            if (!$coTheQuyDoiKho) {
                mysqli_rollback($this->db);
                return [
                    'thanh_cong' => false,
                    'thong_bao'  => 'Đơn vị đặt mua (' . $don['don_vi'] . ') và đơn vị kho (' . $sp['don_vi_san_luong'] . ') không cùng nhóm quy đổi. Vui lòng cập nhật lại đơn vị sản phẩm hoặc hủy đơn này.'
                ];
            }

            if ($sanLuongHienCo <= 0 || ($sp['tinh_trang'] ?? '') === 'het_hang') {
                mysqli_rollback($this->db);
                return [
                    'thanh_cong' => false,
                    'thong_bao'  => 'Nông sản "' . $sp['ten'] . '" hiện đã hết hàng trong vườn. Không thể xác nhận chốt đơn.'
                ];
            }

            if ($soLuongTruKho > $sanLuongHienCo) {
                mysqli_rollback($this->db);
                return [
                    'thanh_cong' => false,
                    'thong_bao'  => 'Vườn không đủ hàng để chốt đơn! Hiện chỉ còn ' . dinh_dang_so_luong($sanLuongHienCo) . ' ' . $sp['don_vi_san_luong'] . ', nhưng đơn hàng cần ' . dinh_dang_so_luong($soLuongTruKho) . ' ' . $sp['don_vi_san_luong'] . '. Bạn hãy trao đổi lại số lượng với khách hoặc hủy đơn.'
                ];
            }

            if ($soLuongTruKho > 0 && $soLuongTruKho < 0.01 - 0.000001) {
                mysqli_rollback($this->db);
                return [
                    'thanh_cong' => false,
                    'thong_bao'  => 'Số lượng quy đổi (' . $soLuongTruKho . ' ' . $sp['don_vi_san_luong'] . ') quá nhỏ so với đơn vị kho nên không thể trừ kho chính xác. Vui lòng thương lượng tăng số lượng hoặc hủy đơn.'
                ];
            }

            $coGiaBanDau = $this->coCotGiaBanDau();
            $coTongTien  = $this->coCotTongTien();

            // Luôn xác định giá ban đầu và tổng tiền trên server (không nhận tong_tien từ client)
            $giaBanDauCapNhat = (!empty($don['gia_ban_dau']) && (float)$don['gia_ban_dau'] > 0)
                ? (float)$don['gia_ban_dau']
                : (float)$don['gia'];

            $tienGiam = max(0, round((float)$tienGiam));
            $tongTienCapNhat = (!empty($don['tong_tien']) && (float)$don['tong_tien'] > 0)
                ? (float)$don['tong_tien']
                : round((float)$don['gia'] * (float)$don['so_luong']);

            if ($vaiTro === 'nong_ho' && $giaChot !== null && (float)$giaChot > 0) {
                $tienHangCoSo = round((float)$giaChot * (float)$don['so_luong']);
                if ($tienHangCoSo > 0 && $tienGiam >= $tienHangCoSo) {
                    mysqli_rollback($this->db);
                    return [
                        'thanh_cong' => false,
                        'thong_bao'  => 'Số tiền bớt cho khách phải nhỏ hơn tổng tiền hàng (' . dinh_dang_tien($tienHangCoSo) . ').'
                    ];
                }
                $tongTienCapNhat = round($tienHangCoSo - $tienGiam);
            }

            // Bước 1: Trừ kho với điều kiện san_luong >= $soLuongTruKho (Đảm bảo an toàn tuyệt đối)
            $truKhoOk = $modelSanPham->truKho($don['ma_san_pham'], $soLuongTruKho);
            if (!$truKhoOk) {
                mysqli_rollback($this->db);
                return [
                    'thanh_cong' => false,
                    'thong_bao'  => 'Không thể trừ tồn kho do sản phẩm vừa được đơn khác chốt mua hoặc sản lượng không đủ. Vui lòng kiểm tra lại kho.'
                ];
            }

            // Bước 2: Cập nhật đơn hàng sang trạng thái 'da_xac_nhan' (ràng buộc trạng thái cũ chống chốt đúp)
            // Nếu Nông Hộ chủ động chỉnh giá chốt riêng cho đơn khi bấm Chốt Đơn
            if ($vaiTro === 'nong_ho' && $giaChot !== null && (float)$giaChot > 0) {
                $giaMoi = (float)$giaChot;

                $setParts = ["gia = ?", "trang_thai = 'da_xac_nhan'"];
                $params   = [$giaMoi];
                $types    = "d";

                if ($coGiaBanDau) {
                    $setParts[] = "gia_ban_dau = ?";
                    $params[]   = $giaBanDauCapNhat;
                    $types     .= "d";
                }
                if ($coTongTien) {
                    $setParts[] = "tong_tien = ?";
                    $params[]   = $tongTienCapNhat;
                    $types     .= "d";
                }
                if ($ghiChu !== null && trim($ghiChu) !== '') {
                    $setParts[] = "ghi_chu = ?";
                    $params[]   = $ghiChu;
                    $types     .= "s";
                }

                $cauLenh = "UPDATE don_hang SET " . implode(", ", $setParts) . " WHERE ma_don_hang = ? AND trang_thai IN ('moi', 'da_bao_gia')";
                $params[] = $maDonHang;
                $types   .= "i";

                $stmt = mysqli_prepare($this->db, $cauLenh);
                mysqli_stmt_bind_param($stmt, $types, ...$params);
            } else {
                $cauLenh = "UPDATE don_hang SET trang_thai = 'da_xac_nhan' WHERE ma_don_hang = ? AND trang_thai IN ('moi', 'da_bao_gia')";
                $stmt = mysqli_prepare($this->db, $cauLenh);
                mysqli_stmt_bind_param($stmt, "i", $maDonHang);
            }
            
            if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) === 1) {
                // Xác nhận thành công: Lưu toàn bộ thay đổi vào CSDL
                mysqli_commit($this->db);

                // Gửi thông báo cho đối tác
                $nguoiNhan = ($vaiTro === 'nong_ho') ? $don['ma_nguoi_mua'] : $don['ma_nong_ho'];
                $thongDiep = "Đơn hàng nông sản [" . $don['ten_san_pham'] . "] đã được hai bên đồng thuận xác nhận chốt đơn.";
                if ($vaiTro === 'nong_ho' && $giaChot !== null && (float)$giaChot > 0) {
                    $thongDiep = "Nông hộ [" . $don['ten_nong_ho'] . "] đã chốt đơn hàng [" . $don['ten_san_pham'] . "] với tổng thanh toán là " . dinh_dang_tien($tongTienCapNhat ?? ($giaChot * $don['so_luong'])) . ".";
                }
                $this->guiThongBao($nguoiNhan, $thongDiep);

                return [
                    'thanh_cong' => true,
                    'tong_tien'  => $tongTienCapNhat,
                    'gia_chot'   => $giaChot,
                    'thong_bao'  => 'Đã chốt đơn hàng thành công và hệ thống đã tự động trừ sản lượng tồn kho.'
                ];
            }

            // Nếu cập nhật đơn hàng thất bại hoặc đã bị chốt trước đó: Rollback lại sản lượng kho
            mysqli_rollback($this->db);
            return [
                'thanh_cong' => false,
                'thong_bao'  => 'Đơn hàng đã được xử lý trước đó hoặc không thể cập nhật trạng thái. Vui lòng tải lại trang.'
            ];
        } catch (\Throwable $e) {
            mysqli_rollback($this->db);
            return [
                'thanh_cong' => false,
                'thong_bao'  => 'Lỗi hệ thống khi xác nhận đơn hàng. Vui lòng thử lại.'
            ];
        }
    }

    /**
     * Hoàn thành đơn hàng (Chỉ Nông hộ bấm khi giao hàng thành công)
     */
    public function hoanThanhDon($maDonHang, $maNongHo) {
        $don = $this->chiTiet($maDonHang);
        if (!$don || $don['ma_nong_ho'] != $maNongHo || $don['trang_thai'] !== 'da_xac_nhan') {
            return false;
        }

        $cauLenh = "UPDATE don_hang SET trang_thai = 'hoan_thanh' WHERE ma_don_hang = ?";
        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, "i", $maDonHang);
        if (mysqli_stmt_execute($stmt)) {
            $this->guiThongBao($don['ma_nguoi_mua'], "Đơn hàng nông sản [" . $don['ten_san_pham'] . "] đã giao dịch hoàn thành thành công.");
            return true;
        }
        return false;
    }

    /**
     * Hủy đơn hàng (Chỉ người mua hoặc nông hộ trong đơn mới có quyền hủy)
     */
    public function huyDonHang($maDonHang, $maNguoiThaoTac, $vaiTro) {
        $don = $this->chiTiet($maDonHang);
        if (!$don) return false;

        // BẢO MẬT CHỐNG IDOR: Kiểm tra chặt chẽ quyền chủ thể của đơn hàng
        // Chỉ đúng Người Mua đặt đơn hoặc đúng Nông Hộ bán hàng mới được phép hủy
        $laNguoiMua = ((int)$don['ma_nguoi_mua'] === (int)$maNguoiThaoTac);
        $laNongHo   = ((int)$don['ma_nong_ho'] === (int)$maNguoiThaoTac);
        if (!$laNguoiMua && !$laNongHo) {
            return false; // Ngăn chặn tài khoản khác can thiệp trái phép
        }

        // Đơn đã chốt (da_xac_nhan) không cho phép bên nào tự ý hủy bỏ
        if ($don['trang_thai'] === 'da_xac_nhan') {
            return false;
        }

        // Đơn đã hoàn thành hoặc đã hủy cũng không được thao tác lại
        if (in_array($don['trang_thai'], ['hoan_thanh', 'da_huy'])) {
            return false;
        }

        $cauLenh = "UPDATE don_hang SET trang_thai = 'da_huy' WHERE ma_don_hang = ?";
        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, "i", $maDonHang);
        if (mysqli_stmt_execute($stmt)) {
            $nguoiNhan = ($vaiTro === 'nong_ho') ? $don['ma_nguoi_mua'] : $don['ma_nong_ho'];
            $this->guiThongBao($nguoiNhan, "Đơn hàng nông sản [" . $don['ten_san_pham'] . "] đã bị hủy.");
            return true;
        }
        return false;
    }

    // ========================================================
    // 3. THÔNG BÁO HỆ THỐNG
    // ========================================================

    public function guiThongBao($maNguoiNhan, $noiDung) {
        $cauLenh = "INSERT INTO thong_bao (ma_nguoi_nhan, noi_dung, da_doc) VALUES (?, ?, 0)";
        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, "is", $maNguoiNhan, $noiDung);
        return mysqli_stmt_execute($stmt);
    }

    public function layThongBao($maNguoiDung, $gioiHan = 10) {
        $cauLenh = "SELECT * FROM thong_bao WHERE ma_nguoi_nhan = ? ORDER BY ma_thong_bao DESC LIMIT ?";
        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, "ii", $maNguoiDung, $gioiHan);
        mysqli_stmt_execute($stmt);
        $ketQua = mysqli_stmt_get_result($stmt);
        $danhSach = [];
        while ($dong = mysqli_fetch_assoc($ketQua)) {
            $danhSach[] = $dong;
        }
        return $danhSach;
    }

    public function demThongBaoChuaDoc($maNguoiDung) {
        $cauLenh = "SELECT COUNT(*) as dem FROM thong_bao WHERE ma_nguoi_nhan = ? AND da_doc = 0";
        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, "i", $maNguoiDung);
        mysqli_stmt_execute($stmt);
        $row = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
        return $row['dem'] ?? 0;
    }

    public function danhDauDaDoc($maNguoiDung, $maThongBao = null) {
        if ($maThongBao !== null && (int)$maThongBao > 0) {
            $cauLenh = "UPDATE thong_bao SET da_doc = 1 WHERE ma_nguoi_nhan = ? AND ma_thong_bao = ?";
            $stmt = mysqli_prepare($this->db, $cauLenh);
            $maTb = (int)$maThongBao;
            mysqli_stmt_bind_param($stmt, "ii", $maNguoiDung, $maTb);
        } else {
            $cauLenh = "UPDATE thong_bao SET da_doc = 1 WHERE ma_nguoi_nhan = ?";
            $stmt = mysqli_prepare($this->db, $cauLenh);
            mysqli_stmt_bind_param($stmt, "i", $maNguoiDung);
        }
        return mysqli_stmt_execute($stmt);
    }

    // ========================================================
    // 3. THỐNG KÊ DASHBOARD CHO NÔNG HỘ & NGƯỜI MUA
    // ========================================================

    /**
     * Thống kê chi tiết dành cho Nông Hộ
     * @param int $maNongHo
     * @param string $thoiGian: 'hom_nay', '7_ngay', 'thang_nay', 'nam_nay', 'tat_ca'
     */
    public function layThongKeNongHo($maNongHo, $thoiGian = 'thang_nay') {
        $dieuKienNgay = "";
        switch ($thoiGian) {
            case 'hom_nay':
                $dieuKienNgay = " AND DATE(dh.ngay_tao) = CURDATE() ";
                break;
            case '7_ngay':
                $dieuKienNgay = " AND dh.ngay_tao >= DATE_SUB(NOW(), INTERVAL 7 DAY) ";
                break;
            case 'nam_nay':
                $dieuKienNgay = " AND YEAR(dh.ngay_tao) = YEAR(CURDATE()) ";
                break;
            case 'tat_ca':
                $dieuKienNgay = "";
                break;
            case 'thang_nay':
            default:
                $dieuKienNgay = " AND MONTH(dh.ngay_tao) = MONTH(CURDATE()) AND YEAR(dh.ngay_tao) = YEAR(CURDATE()) ";
                $thoiGian = 'thang_nay';
                break;
        }

        // 1. Tính 4 chỉ số thống kê tổng quan
        $sqlKPI = "SELECT 
            COUNT(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') THEN 1 END) AS so_don_thanh_cong,
            COUNT(CASE WHEN dh.trang_thai IN ('moi', 'da_bao_gia') THEN 1 END) AS so_don_dang_xu_ly,
            COUNT(CASE WHEN dh.trang_thai = 'da_huy' THEN 1 END) AS so_don_da_huy,
            COUNT(*) AS tong_so_don,
            COALESCE(SUM(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') THEN (dh.gia * dh.so_luong) ELSE 0 END), 0) AS tong_doanh_thu,
            COALESCE(SUM(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') THEN (
                CASE 
                    WHEN dh.don_vi IN ('tấn', 'tan') THEN dh.so_luong * 1000
                    WHEN dh.don_vi IN ('nửa ký', 'nua ky', 'nửa_ký', 'nua_ky') THEN dh.so_luong * 0.5
                    ELSE dh.so_luong 
                END
            ) ELSE 0 END), 0) AS tong_san_luong_kg,
            COUNT(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') AND (
                CASE 
                    WHEN dh.don_vi IN ('tấn', 'tan') THEN dh.so_luong * 1000
                    WHEN dh.don_vi IN ('nửa ký', 'nua ky', 'nửa_ký', 'nua_ky') THEN dh.so_luong * 0.5
                    ELSE dh.so_luong 
                END
            ) >= 500 THEN 1 END) AS so_don_si,
            COUNT(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') AND (
                CASE 
                    WHEN dh.don_vi IN ('tấn', 'tan') THEN dh.so_luong * 1000
                    WHEN dh.don_vi IN ('nửa ký', 'nua ky', 'nửa_ký', 'nua_ky') THEN dh.so_luong * 0.5
                    ELSE dh.so_luong 
                END
            ) < 500 THEN 1 END) AS so_don_le
            FROM don_hang dh
            JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
            WHERE sp.ma_nong_ho = ? $dieuKienNgay";

        $stmt = mysqli_prepare($this->db, $sqlKPI);
        mysqli_stmt_bind_param($stmt, "i", $maNongHo);
        mysqli_stmt_execute($stmt);
        $kpi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?? [];

        // 2. Top nông sản bán chạy nhất
        $sqlTop = "SELECT sp.ma_san_pham, sp.ten, sp.anh, sp.don_vi_gia,
            COALESCE(SUM(dh.so_luong), 0) AS tong_so_luong,
            COALESCE(SUM(dh.gia * dh.so_luong), 0) AS tong_tien,
            COUNT(dh.ma_don_hang) AS so_don
            FROM don_hang dh
            JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
            WHERE sp.ma_nong_ho = ? AND dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') $dieuKienNgay
            GROUP BY sp.ma_san_pham, sp.ten, sp.anh, sp.don_vi_gia
            ORDER BY tong_tien DESC
            LIMIT 5";
        $stmtTop = mysqli_prepare($this->db, $sqlTop);
        mysqli_stmt_bind_param($stmtTop, "i", $maNongHo);
        mysqli_stmt_execute($stmtTop);
        $resTop = mysqli_stmt_get_result($stmtTop);
        $topSanPham = [];
        while ($row = mysqli_fetch_assoc($resTop)) {
            $topSanPham[] = $row;
        }

        // 3. Sản lượng tồn kho hiện tại của vườn
        $sqlKho = "SELECT 
            COUNT(*) AS so_loai_sp,
            COALESCE(SUM(CASE 
                WHEN don_vi_san_luong IN ('tấn', 'tan') THEN san_luong * 1000
                WHEN don_vi_san_luong IN ('nửa ký', 'nua ky', 'nửa_ký', 'nua_ky') THEN san_luong * 0.5
                ELSE san_luong 
            END), 0) AS tong_kho_kg,
            COUNT(CASE WHEN tinh_trang = 'sap_thu_hoach' THEN 1 END) AS so_sp_sap_thu_hoach
            FROM san_pham WHERE ma_nong_ho = ? AND an = 0";
        $stmtKho = mysqli_prepare($this->db, $sqlKho);
        mysqli_stmt_bind_param($stmtKho, "i", $maNongHo);
        mysqli_stmt_execute($stmtKho);
        $khoVien = mysqli_fetch_assoc(mysqli_stmt_get_result($stmtKho)) ?? [];

        // 4. Dữ liệu Biểu đồ Tăng trưởng Doanh thu
        $bieuDo = $this->taoDuLieuBieuDo($maNongHo, 'nong_ho', $thoiGian);

        return [
            'thoi_gian'       => $thoiGian,
            'kpi'             => $kpi,
            'top_san_pham'    => $topSanPham,
            'kho'             => $khoVien,
            'bieu_do'         => $bieuDo
        ];
    }

    /**
     * Thống kê chi tiết dành cho Người Mua / Thương Lái
     * @param int $maNguoiMua
     * @param string $thoiGian: 'hom_nay', '7_ngay', 'thang_nay', 'nam_nay', 'tat_ca'
     */
    public function layThongKeNguoiMua($maNguoiMua, $thoiGian = 'thang_nay') {
        $dieuKienNgay = "";
        switch ($thoiGian) {
            case 'hom_nay':
                $dieuKienNgay = " AND DATE(dh.ngay_tao) = CURDATE() ";
                break;
            case '7_ngay':
                $dieuKienNgay = " AND dh.ngay_tao >= DATE_SUB(NOW(), INTERVAL 7 DAY) ";
                break;
            case 'nam_nay':
                $dieuKienNgay = " AND YEAR(dh.ngay_tao) = YEAR(CURDATE()) ";
                break;
            case 'tat_ca':
                $dieuKienNgay = "";
                break;
            case 'thang_nay':
            default:
                $dieuKienNgay = " AND MONTH(dh.ngay_tao) = MONTH(CURDATE()) AND YEAR(dh.ngay_tao) = YEAR(CURDATE()) ";
                $thoiGian = 'thang_nay';
                break;
        }

        // 1. Tính 4 chỉ số thống kê tổng quan
        $coGiaBanDau = $this->coCotGiaBanDau();
        $selectTietKiem = $coGiaBanDau
            ? "COALESCE(SUM(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') AND dh.gia_ban_dau > dh.gia THEN ((dh.gia_ban_dau - dh.gia) * dh.so_luong) ELSE 0 END), 0) AS tong_tiet_kiem,"
            : "COALESCE(SUM(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') AND sp.gia > dh.gia THEN ((sp.gia - dh.gia) * dh.so_luong) ELSE 0 END), 0) AS tong_tiet_kiem,";

        $fromJoin = $coGiaBanDau
            ? "FROM don_hang dh"
            : "FROM don_hang dh LEFT JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham";

        $sqlKPI = "SELECT 
            COUNT(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') THEN 1 END) AS so_don_thanh_cong,
            COUNT(CASE WHEN dh.trang_thai IN ('moi', 'da_bao_gia') THEN 1 END) AS so_don_dang_cho,
            COUNT(CASE WHEN dh.trang_thai = 'da_huy' THEN 1 END) AS so_don_da_huy,
            COUNT(*) AS tong_so_don,
            COALESCE(SUM(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') THEN (dh.gia * dh.so_luong) ELSE 0 END), 0) AS tong_chi_tieu,
            $selectTietKiem
            COALESCE(SUM(CASE WHEN dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') THEN (
                CASE 
                    WHEN dh.don_vi IN ('tấn', 'tan') THEN dh.so_luong * 1000
                    WHEN dh.don_vi IN ('nửa ký', 'nua ky', 'nửa_ký', 'nua_ky') THEN dh.so_luong * 0.5
                    ELSE dh.so_luong 
                END
            ) ELSE 0 END), 0) AS tong_khoi_luong_kg
            $fromJoin
            WHERE dh.ma_nguoi_mua = ? $dieuKienNgay";

        $stmt = mysqli_prepare($this->db, $sqlKPI);
        mysqli_stmt_bind_param($stmt, "i", $maNguoiMua);
        mysqli_stmt_execute($stmt);
        $kpi = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt)) ?? [];

        // 2. Top nông sản thu mua nhiều nhất
        $sqlTop = "SELECT sp.ma_san_pham, sp.ten, sp.anh, sp.don_vi_gia,
            COALESCE(SUM(dh.so_luong), 0) AS tong_so_luong,
            COALESCE(SUM(dh.gia * dh.so_luong), 0) AS tong_tien,
            COUNT(dh.ma_don_hang) AS so_don
            FROM don_hang dh
            JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
            WHERE dh.ma_nguoi_mua = ? AND dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') $dieuKienNgay
            GROUP BY sp.ma_san_pham, sp.ten, sp.anh, sp.don_vi_gia
            ORDER BY tong_tien DESC
            LIMIT 5";
        $stmtTop = mysqli_prepare($this->db, $sqlTop);
        mysqli_stmt_bind_param($stmtTop, "i", $maNguoiMua);
        mysqli_stmt_execute($stmtTop);
        $resTop = mysqli_stmt_get_result($stmtTop);
        $topSanPham = [];
        while ($row = mysqli_fetch_assoc($resTop)) {
            $topSanPham[] = $row;
        }

        // 3. Top nhà vườn đối tác thân thiết
        $sqlDoiTac = "SELECT nh.ma_nguoi_dung, nh.ho_ten, nh.sdt, nh.tinh,
            COUNT(dh.ma_don_hang) AS so_don,
            COALESCE(SUM(dh.gia * dh.so_luong), 0) AS tong_tien
            FROM don_hang dh
            JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
            JOIN nguoi_dung nh ON sp.ma_nong_ho = nh.ma_nguoi_dung
            WHERE dh.ma_nguoi_mua = ? AND dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh') $dieuKienNgay
            GROUP BY nh.ma_nguoi_dung, nh.ho_ten, nh.sdt, nh.tinh
            ORDER BY tong_tien DESC
            LIMIT 5";
        $stmtDT = mysqli_prepare($this->db, $sqlDoiTac);
        mysqli_stmt_bind_param($stmtDT, "i", $maNguoiMua);
        mysqli_stmt_execute($stmtDT);
        $resDT = mysqli_stmt_get_result($stmtDT);
        $topDoiTac = [];
        while ($row = mysqli_fetch_assoc($resDT)) {
            $topDoiTac[] = $row;
        }

        // 4. Dữ liệu Biểu đồ Chi tiêu
        $bieuDo = $this->taoDuLieuBieuDo($maNguoiMua, 'nguoi_mua', $thoiGian);

        return [
            'thoi_gian'       => $thoiGian,
            'kpi'             => $kpi,
            'top_san_pham'    => $topSanPham,
            'top_doi_tac'     => $topDoiTac,
            'bieu_do'         => $bieuDo
        ];
    }

    /**
     * Tạo dữ liệu vẽ biểu đồ Chart.js theo thời gian
     */
    private function taoDuLieuBieuDo($maNguoiDung, $vaiTro, $thoiGian) {
        $labels = [];
        $values = [];
        $counts = [];

        if ($thoiGian === 'hom_nay') {
            // Theo 4 khung giờ trong ngày
            $khungGio = [
                '00-06h' => ['00:00:00', '05:59:59'],
                '06-12h' => ['06:00:00', '11:59:59'],
                '12-18h' => ['12:00:00', '17:59:59'],
                '18-24h' => ['18:00:00', '23:59:59']
            ];
            foreach ($khungGio as $nhan => $gio) {
                $labels[] = $nhan;
                $sql = "SELECT COALESCE(SUM(dh.gia * dh.so_luong), 0) AS tien, COUNT(*) AS dem
                        FROM don_hang dh
                        JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
                        WHERE " . ($vaiTro === 'nong_ho' ? "sp.ma_nong_ho = ?" : "dh.ma_nguoi_mua = ?") . "
                        AND dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh')
                        AND DATE(dh.ngay_tao) = CURDATE()
                        AND TIME(dh.ngay_tao) BETWEEN ? AND ?";
                $stmt = mysqli_prepare($this->db, $sql);
                mysqli_stmt_bind_param($stmt, "iss", $maNguoiDung, $gio[0], $gio[1]);
                mysqli_stmt_execute($stmt);
                $res = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                $values[] = (float)($res['tien'] ?? 0);
                $counts[] = (int)($res['dem'] ?? 0);
            }
        } elseif ($thoiGian === '7_ngay') {
            // Theo 7 ngày gần nhất
            for ($i = 6; $i >= 0; $i--) {
                $ngay = date('Y-m-d', strtotime("-$i days"));
                $labels[] = date('d/m', strtotime($ngay));
                $sql = "SELECT COALESCE(SUM(dh.gia * dh.so_luong), 0) AS tien, COUNT(*) AS dem
                        FROM don_hang dh
                        JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
                        WHERE " . ($vaiTro === 'nong_ho' ? "sp.ma_nong_ho = ?" : "dh.ma_nguoi_mua = ?") . "
                        AND dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh')
                        AND DATE(dh.ngay_tao) = ?";
                $stmt = mysqli_prepare($this->db, $sql);
                mysqli_stmt_bind_param($stmt, "is", $maNguoiDung, $ngay);
                mysqli_stmt_execute($stmt);
                $res = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                $values[] = (float)($res['tien'] ?? 0);
                $counts[] = (int)($res['dem'] ?? 0);
            }
        } elseif ($thoiGian === 'thang_nay') {
            // Theo 4 tuần trong tháng hiện tại
            $soNgayTrongThang = (int)date('t');
            $mocTuan = [
                'Tuần 1' => [1, min(7, $soNgayTrongThang)],
                'Tuần 2' => [8, min(14, $soNgayTrongThang)],
                'Tuần 3' => [15, min(21, $soNgayTrongThang)],
                'Tuần 4' => [22, $soNgayTrongThang],
            ];
            $namHienTai = date('Y');
            $thangHienTai = date('m');
            foreach ($mocTuan as $nhan => $ngayRange) {
                $labels[] = $nhan;
                $tuNgay = sprintf('%s-%s-%02d 00:00:00', $namHienTai, $thangHienTai, $ngayRange[0]);
                $denNgay = sprintf('%s-%s-%02d 23:59:59', $namHienTai, $thangHienTai, $ngayRange[1]);
                $sql = "SELECT COALESCE(SUM(dh.gia * dh.so_luong), 0) AS tien, COUNT(*) AS dem
                        FROM don_hang dh
                        JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
                        WHERE " . ($vaiTro === 'nong_ho' ? "sp.ma_nong_ho = ?" : "dh.ma_nguoi_mua = ?") . "
                        AND dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh')
                        AND dh.ngay_tao BETWEEN ? AND ?";
                $stmt = mysqli_prepare($this->db, $sql);
                mysqli_stmt_bind_param($stmt, "iss", $maNguoiDung, $tuNgay, $denNgay);
                mysqli_stmt_execute($stmt);
                $res = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                $values[] = (float)($res['tien'] ?? 0);
                $counts[] = (int)($res['dem'] ?? 0);
            }
        } else {
            // 'nam_nay' hoặc 'tat_ca': 12 Tháng trong năm
            $namXet = date('Y');
            for ($m = 1; $m <= 12; $m++) {
                $labels[] = "T" . $m;
                $sql = "SELECT COALESCE(SUM(dh.gia * dh.so_luong), 0) AS tien, COUNT(*) AS dem
                        FROM don_hang dh
                        JOIN san_pham sp ON dh.ma_san_pham = sp.ma_san_pham
                        WHERE " . ($vaiTro === 'nong_ho' ? "sp.ma_nong_ho = ?" : "dh.ma_nguoi_mua = ?") . "
                        AND dh.trang_thai IN ('da_xac_nhan', 'hoan_thanh')
                        AND YEAR(dh.ngay_tao) = ? AND MONTH(dh.ngay_tao) = ?";
                $stmt = mysqli_prepare($this->db, $sql);
                mysqli_stmt_bind_param($stmt, "iii", $maNguoiDung, $namXet, $m);
                mysqli_stmt_execute($stmt);
                $res = mysqli_fetch_assoc(mysqli_stmt_get_result($stmt));
                $values[] = (float)($res['tien'] ?? 0);
                $counts[] = (int)($res['dem'] ?? 0);
            }
        }

        return [
            'labels' => $labels,
            'values' => $values,
            'counts' => $counts
        ];
    }
}
