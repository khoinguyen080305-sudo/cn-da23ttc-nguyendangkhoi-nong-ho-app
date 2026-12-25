<?php
class DonHangController
{
    private $modelNguoiDung;
    private $modelDonHang;
    private $modelSanPham;

    public function __construct($models)
    {
        $this->modelNguoiDung = $models['nguoi_dung'];
        $this->modelDonHang = $models['don_hang'];
        $this->modelSanPham = $models['san_pham'];
    }

    /**
     * Xem danh sách đơn hàng theo 3 Tab trạng thái
     */
    public function danhSach()
    {
        if (!da_dang_nhap()) {
            chuyen_huong('index.php?trang=dang_nhap');
        }

        $nguoiDung = nguoi_dung_hien_tai();
        $vaiTro = $nguoiDung['vai_tro'];

        if ($vaiTro === 'admin') {
            dat_thong_bao('info', 'Thông Báo Quản Trị', 'Khu vực quản lý giao dịch đơn hàng chỉ dành riêng cho Nông Hộ và Người Mua.');
            chuyen_huong('index.php?trang=admin_tong_quan');
        }

        // Tab hiện tại: 'dang_xu_ly' (mặc định), 'da_xac_nhan', 'lich_su'
        $tab = lam_sach($_GET['tab'] ?? 'dang_xu_ly');

        // Bộ lọc đơn hàng (Tìm kiếm, Quy mô sỉ, Tình trạng xử lý, Thời gian, Sắp xếp)
        $boLoc = [
            'tu_khoa' => lam_sach($_GET['tu_khoa'] ?? ''),
            'quy_mo' => lam_sach($_GET['quy_mo'] ?? ''),
            'xu_ly' => lam_sach($_GET['xu_ly'] ?? ''),
            'thoi_gian' => lam_sach($_GET['thoi_gian'] ?? ''),
            'sap_xep' => lam_sach($_GET['sap_xep'] ?? 'moi_nhat'),
        ];

        $dsDonHang = $this->modelDonHang->layDanhSachTheoTab($nguoiDung['ma_nguoi_dung'], $vaiTro, $tab, $boLoc);
        $demTabs = $this->modelDonHang->demTheoCacTab($nguoiDung['ma_nguoi_dung'], $vaiTro);

        require_once __DIR__ . '/../views/don_hang/danh_sach.php';
    }

    /**
     * Nông Hộ báo giá lại & quyết định chiết khấu sỉ (chuyển sang 'da_bao_gia')
     */
    public function baoGiaLai()
    {
        yeu_cau_vai_tro('nong_ho');
        kiem_tra_csrf();
        $nguoiDung = nguoi_dung_hien_tai();
        $maDonHang = (int) ($_POST['ma_don_hang'] ?? 0);
        $giaMoi = (float) ($_POST['gia_moi'] ?? 0);
        $tienGiamRaw = isset($_POST['tien_giam']) && $_POST['tien_giam'] !== '' ? (float) $_POST['tien_giam'] : 0;
        $ghiChu = lam_sach($_POST['ghi_chu'] ?? '');

        if ($maDonHang <= 0 || $giaMoi <= 0) {
            dat_thong_bao('error', 'Lỗi', 'Mức giá báo lại phải lớn hơn 0.');
            chuyen_huong('index.php?trang=don_hang&tab=dang_xu_ly');
        }
        if ($tienGiamRaw < 0) {
            dat_thong_bao('error', 'Lỗi', 'Số tiền bớt cho khách không hợp lệ.');
            chuyen_huong('index.php?trang=don_hang&tab=dang_xu_ly');
        }

        $ketQua = $this->modelDonHang->nongHoBaoGia($maDonHang, $nguoiDung['ma_nguoi_dung'], $giaMoi, $ghiChu, round($tienGiamRaw));
        $laThanhCong = is_array($ketQua) ? ($ketQua['thanh_cong'] ?? false) : (bool) $ketQua;
        if ($laThanhCong) {
            dat_thong_bao('success', 'Báo giá thành công', 'Đã gửi mức báo giá mới đến người mua. Vui lòng chờ phản hồi.');
        } else {
            $noiDungLoi = (is_array($ketQua) && !empty($ketQua['thong_bao'])) ? $ketQua['thong_bao'] : 'Không thể gửi báo giá cho đơn hàng này.';
            dat_thong_bao('error', 'Lỗi', $noiDungLoi);
        }
        chuyen_huong('index.php?trang=don_hang&tab=dang_xu_ly');
    }

    /**
     * Xác nhận đơn hàng (Đồng thuận chốt giá & TỰ ĐỘNG TRỪ SẢN LƯỢNG KHO)
     * - Nông hộ chốt đơn (có thể chỉnh giá chốt & tiền bớt riêng cho đơn tại đây)
     * - Người mua chấp nhận giá nông hộ báo lại (tại 'da_bao_gia')
     */
    public function xacNhan()
    {
        if (!da_dang_nhap())
            chuyen_huong('index.php?trang=dang_nhap');
        kiem_tra_csrf();

        $nguoiDung = nguoi_dung_hien_tai();
        $maDonHang = (int) ($_POST['id'] ?? ($_POST['ma_don_hang'] ?? ($_GET['id'] ?? 0)));
        $giaChot = isset($_POST['gia_chot']) && (float) $_POST['gia_chot'] > 0 ? (float) $_POST['gia_chot'] : null;
        $tienGiamRaw = isset($_POST['tien_giam']) && $_POST['tien_giam'] !== '' ? (float) $_POST['tien_giam'] : 0;
        $ghiChu = isset($_POST['ghi_chu']) ? lam_sach($_POST['ghi_chu']) : null;

        if ($nguoiDung['vai_tro'] === 'nong_ho') {
            if (isset($_POST['gia_chot']) && ($giaChot === null || $giaChot <= 0)) {
                dat_thong_bao('error', 'Không thể chốt đơn', 'Mức giá chốt đơn phải lớn hơn 0.');
                chuyen_huong('index.php?trang=don_hang');
            }
            if ($tienGiamRaw < 0) {
                dat_thong_bao('error', 'Không thể chốt đơn', 'Số tiền bớt cho khách không hợp lệ.');
                chuyen_huong('index.php?trang=don_hang');
            }
        }

        $tienGiam = ($nguoiDung['vai_tro'] === 'nong_ho') ? max(0, round($tienGiamRaw)) : 0;
        $ketQua = $this->modelDonHang->xacNhanDonHang($maDonHang, $nguoiDung['ma_nguoi_dung'], $nguoiDung['vai_tro'], $this->modelSanPham, $giaChot, $ghiChu, $tienGiam);
        $laThanhCong = is_array($ketQua) ? ($ketQua['thanh_cong'] ?? false) : (bool) $ketQua;

        if ($laThanhCong) {
            $tongTienThucTe = is_array($ketQua) ? ($ketQua['tong_tien'] ?? null) : null;
            $giaChotThucTe = is_array($ketQua) ? ($ketQua['gia_chot'] ?? null) : null;
            $thongBao = 'Đã chốt đơn thành công và tự động trừ bớt số lượng của vườn.';
            if ($tongTienThucTe !== null && (float) $tongTienThucTe > 0) {
                $thongBao = 'Đã chốt đơn thành công với tổng tiền ' . dinh_dang_tien($tongTienThucTe) . ' và trừ bớt số lượng của vườn.';
            } elseif ($giaChotThucTe !== null && (float) $giaChotThucTe > 0) {
                $thongBao = 'Đã chốt đơn thành công với giá ' . dinh_dang_tien($giaChotThucTe) . ' và trừ bớt số lượng của vườn.';
            }
            dat_thong_bao('success', 'Chốt đơn thành công', $thongBao);
            chuyen_huong('index.php?trang=don_hang&tab=da_xac_nhan');
        } else {
            $noiDungLoi = (is_array($ketQua) && !empty($ketQua['thong_bao'])) ? $ketQua['thong_bao'] : 'Không thể xác nhận đơn hàng này.';
            dat_thong_bao('error', 'Không thể chốt đơn', $noiDungLoi);
            chuyen_huong('index.php?trang=don_hang');
        }
    }

    /**
     * Nông Hộ hoàn thành đơn (khi giao hàng xong)
     */
    public function hoanThanh()
    {
        yeu_cau_vai_tro('nong_ho');
        kiem_tra_csrf();
        $nguoiDung = nguoi_dung_hien_tai();
        $maDonHang = (int) ($_POST['id'] ?? ($_GET['id'] ?? 0));

        if ($this->modelDonHang->hoanThanhDon($maDonHang, $nguoiDung['ma_nguoi_dung'])) {
            dat_thong_bao('success', 'Hoàn tất đơn hàng', 'Đơn hàng đã giao xong thành công.');
            chuyen_huong('index.php?trang=don_hang&tab=lich_su');
        } else {
            dat_thong_bao('error', 'Lỗi', 'Không thể hoàn thành đơn hàng này.');
            chuyen_huong('index.php?trang=don_hang');
        }
    }

    /**
     * Hủy đơn hàng
     */
    public function huyDon()
    {
        if (!da_dang_nhap())
            chuyen_huong('index.php?trang=dang_nhap');
        kiem_tra_csrf();

        $nguoiDung = nguoi_dung_hien_tai();
        $maDonHang = (int) ($_POST['id'] ?? ($_GET['id'] ?? 0));
        $don = $this->modelDonHang->chiTiet($maDonHang);

        if (!$don) {
            dat_thong_bao('error', 'Lỗi', 'Không tìm thấy đơn hàng cần hủy.');
            chuyen_huong('index.php?trang=don_hang');
        }

        // BẢO MẬT CHỐNG IDOR: Chỉ đúng Người Mua đặt hàng hoặc Nông Hộ bán hàng mới được phép hủy
        $laNguoiMua = ((int) $don['ma_nguoi_mua'] === (int) $nguoiDung['ma_nguoi_dung']);
        $laNongHo = ((int) $don['ma_nong_ho'] === (int) $nguoiDung['ma_nguoi_dung']);
        if (!$laNguoiMua && !$laNongHo) {
            dat_thong_bao('error', 'Từ chối truy cập', 'Bạn không có quyền thao tác trên đơn hàng của người khác.');
            chuyen_huong('index.php?trang=don_hang');
        }

        // Đơn hàng đã được chốt (da_xac_nhan) thì cả 2 bên không được phép hủy bỏ
        if ($don['trang_thai'] === 'da_xac_nhan') {
            dat_thong_bao('warning', 'Không thể hủy đơn', 'Đơn hàng đã được nông hộ chốt và hai bên đang thực hiện giao dịch, không được phép hủy.');
            chuyen_huong('index.php?trang=don_hang&tab=da_xac_nhan');
        }

        if ($this->modelDonHang->huyDonHang($maDonHang, $nguoiDung['ma_nguoi_dung'], $nguoiDung['vai_tro'])) {
            dat_thong_bao('info', 'Hủy đơn hàng', 'Đơn hàng đã được hủy bỏ thành công.');
            chuyen_huong('index.php?trang=don_hang&tab=lich_su');
        } else {
            dat_thong_bao('error', 'Lỗi', 'Không thể hủy đơn hàng này.');
            chuyen_huong('index.php?trang=don_hang');
        }
    }

    /**
     * Đánh dấu toàn bộ thông báo của người dùng là đã đọc (AJAX POST)
     */
    public function danhDauDocThongBao()
    {
        if (!da_dang_nhap()) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['thanh_cong' => false, 'thong_bao' => 'Chưa đăng nhập.']);
            exit();
        }
        kiem_tra_csrf();
        $nguoiDung = nguoi_dung_hien_tai();
        $maThongBao = isset($_POST['ma_thong_bao']) && (int) $_POST['ma_thong_bao'] > 0 ? (int) $_POST['ma_thong_bao'] : null;
        $this->modelDonHang->danhDauDaDoc($nguoiDung['ma_nguoi_dung'], $maThongBao);
        header('Content-Type: application/json; charset=utf-8');
        echo json_encode(['thanh_cong' => true]);
        exit();
    }
}
