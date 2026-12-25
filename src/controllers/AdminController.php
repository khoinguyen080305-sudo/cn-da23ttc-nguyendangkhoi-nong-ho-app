<?php
class AdminController
{
    private $modelNguoiDung;
    private $modelDanhMuc;
    private $modelSanPham;
    private $modelDonHang;

    public function __construct($models)
    {
        $this->modelNguoiDung = $models['nguoi_dung'];
        $this->modelDanhMuc = $models['danh_muc'];
        $this->modelSanPham = $models['san_pham'];
        $this->modelDonHang = $models['don_hang'];
    }

    /**
     * Bảng điều khiển Quản trị (chia gọn 3 màn hình: duyệt tài khoản, quản lý tài khoản, danh mục)
     */
    public function tongQuan()
    {
        yeu_cau_vai_tro('admin');

        $tuKhoa = lam_sach($_GET['tu_khoa'] ?? '');
        $vaiTro = lam_sach($_GET['vai_tro'] ?? '');
        $trangThai = lam_sach($_GET['trang_thai'] ?? '');

        $mucHienTai = lam_sach($_GET['muc'] ?? '');
        if (!in_array($mucHienTai, ['duyet_tai_khoan', 'thanh_vien', 'danh_muc'], true)) {
            $mucHienTai = ($tuKhoa !== '' || $vaiTro !== '' || $trangThai !== '')
                ? 'thanh_vien'
                : 'duyet_tai_khoan';
        }

        // Lấy danh sách người dùng cho bảng quản trị
        $dsNguoiDung = $this->modelNguoiDung->layDanhSachAdmin($tuKhoa, $vaiTro, $trangThai);

        // Lấy riêng danh sách nông hộ chờ duyệt
        $dsChoDuyet = $this->modelNguoiDung->layDanhSachAdmin('', 'nong_ho', 'cho_duyet');

        // Danh mục nông sản
        $dsDanhMuc = $this->modelDanhMuc->layTatCa();

        require_once __DIR__ . '/../views/admin/tong_quan.php';
    }

    /**
     * Duyệt nông hộ
     */
    public function duyetNongHo()
    {
        yeu_cau_vai_tro('admin');
        kiem_tra_csrf();
        $id = (int) ($_POST['id'] ?? ($_GET['id'] ?? 0));

        if ($this->modelNguoiDung->capNhatTrangThai($id, 'da_duyet')) {
            $this->modelDonHang->guiThongBao($id, 'Hồ sơ nông hộ của bạn đã được Quản Trị Viên phê duyệt. Bây giờ bạn có thể bắt đầu đăng bán nông sản.');
            dat_thong_bao('success', 'Đã duyệt', 'Đã phê duyệt hồ sơ nông hộ thành công.');
        } else {
            dat_thong_bao('error', 'Lỗi', 'Không thể duyệt hồ sơ.');
        }

        chuyen_huong('index.php?trang=admin_tong_quan&muc=duyet_tai_khoan');
    }

    /**
     * Từ chối hồ sơ nông hộ & Xóa vĩnh viễn tài khoản khỏi CSDL
     */
    public function tuChoiNongHo()
    {
        yeu_cau_vai_tro('admin');
        kiem_tra_csrf();
        $id = (int) ($_POST['id'] ?? ($_GET['id'] ?? 0));

        if ($this->modelNguoiDung->xoaNongHoChoDuyet($id)) {
            dat_thong_bao('info', 'Từ chối hồ sơ', 'Đã từ chối và xóa hồ sơ nông hộ khỏi hệ thống.');
        } else {
            dat_thong_bao('error', 'Lỗi', 'Không thể xóa hồ sơ nông hộ này.');
        }

        chuyen_huong('index.php?trang=admin_tong_quan&muc=duyet_tai_khoan');
    }

    /**
     * Khóa hoặc Mở khóa tài khoản
     */
    public function doiTrangThaiTaiKhoan()
    {
        yeu_cau_vai_tro('admin');
        kiem_tra_csrf();
        $id = (int) ($_POST['id'] ?? ($_GET['id'] ?? 0));
        $trangThai = lam_sach($_POST['trang_thai'] ?? ($_GET['trang_thai'] ?? 'khoa'));
        $trangThai = ($trangThai === 'da_duyet') ? 'da_duyet' : 'khoa';

        $user = $this->modelNguoiDung->timTheoMa($id);
        if ($user && ($user['vai_tro'] ?? '') === 'admin') {
            dat_thong_bao('error', 'Không thể thực hiện', 'Không thể khóa hoặc thay đổi trạng thái tài khoản Quản trị viên.');
            chuyen_huong('index.php?trang=admin_tong_quan&muc=thanh_vien');
        }
        if ($user && ($user['trang_thai'] ?? '') === 'cho_duyet') {
            dat_thong_bao('warning', 'Cần phê duyệt trước', 'Tài khoản đang chờ duyệt cần được xử lý tại mục Duyệt tài khoản.');
            chuyen_huong('index.php?trang=admin_tong_quan&muc=duyet_tai_khoan');
        }

        if ($this->modelNguoiDung->capNhatTrangThai($id, $trangThai)) {
            $thongBao = ($trangThai === 'khoa') ? 'Đã tạm khóa tài khoản thành công.' : 'Đã mở khóa tài khoản thành công.';
            dat_thong_bao('info', 'Trạng thái tài khoản', $thongBao);
        }

        chuyen_huong('index.php?trang=admin_tong_quan&muc=thanh_vien');
    }

    /**
     * Cấp mật khẩu tạm 1 chạm (Xử lý khi người dùng quên mật khẩu và liên hệ Admin)
     */
    public function capMatKhauTam()
    {
        yeu_cau_vai_tro('admin');
        kiem_tra_csrf();
        $id = (int) ($_POST['ma_nguoi_dung'] ?? 0);

        $user = $this->modelNguoiDung->timTheoMa($id);
        if (!$user) {
            echo json_encode(['thanh_cong' => false, 'thong_bao' => 'Không tìm thấy người dùng.']);
            exit();
        }

        // Sinh mật khẩu ngẫu nhiên dễ đọc: Vd NH@8492
        $matKhauTam = 'NH@' . rand(1000, 9999);

        if ($this->modelNguoiDung->capMatKhauTam($id, $matKhauTam)) {
            $this->modelDonHang->guiThongBao($id, 'Quản trị viên đã cấp lại mật khẩu cho tài khoản theo yêu cầu của bạn. Mật khẩu mới đã được kích hoạt thành công.');

            echo json_encode([
                'thanh_cong' => true,
                'tai_khoan' => $user['sdt'],
                'sdt' => $user['sdt'],
                'ho_ten' => $user['ho_ten'],
                'mat_khau_tam' => $matKhauTam,
                'thong_bao' => 'Đã cấp mật khẩu tạm thành công.'
            ]);
            exit();
        }

        echo json_encode(['thanh_cong' => false, 'thong_bao' => 'Lỗi khi cấp mật khẩu tạm.']);
        exit();
    }

    /**
     * Admin đổi số điện thoại cho tài khoản khi người dùng yêu cầu
     * @return void
     */
    public function doiSoDienThoai()
    {
        yeu_cau_vai_tro('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            kiem_tra_csrf();
            $maNguoiDung = (int) ($_POST['ma_nguoi_dung'] ?? 0);
            $sdtMoi = lam_sach($_POST['sdt_moi'] ?? '');

            if (!kiem_tra_sdt_hop_le($sdtMoi)) {
                dat_thong_bao('error', 'Lỗi định dạng', 'Số điện thoại mới không hợp lệ. Vui lòng nhập số di động gồm 10 chữ số.');
            } else {
                $kq = $this->modelNguoiDung->capNhatSoDienThoai($maNguoiDung, $sdtMoi);
                if ($kq['thanh_cong']) {
                    $this->modelDonHang->guiThongBao($maNguoiDung, 'Số điện thoại tài khoản của bạn đã được Quản Trị Viên cập nhật thành: ' . $sdtMoi);
                    dat_thong_bao('success', 'Thành công', 'Đã đổi số điện thoại tài khoản thành: ' . $sdtMoi);
                } else {
                    dat_thong_bao('error', 'Lỗi', $kq['thong_bao']);
                }
            }
        }
        chuyen_huong('index.php?trang=admin_tong_quan&muc=thanh_vien');
    }

    /**
     * Thêm danh mục nông sản
     */
    public function themDanhMuc()
    {
        yeu_cau_vai_tro('admin');
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            kiem_tra_csrf();
            $tenDanhMuc = lam_sach($_POST['ten_danh_muc'] ?? '');

            if (!empty($tenDanhMuc)) {
                $ketQua = $this->modelDanhMuc->them($tenDanhMuc);
                if ($ketQua['thanh_cong']) {
                    dat_thong_bao('success', 'Thành công', $ketQua['thong_bao']);
                } else {
                    dat_thong_bao('warning', 'Không thể thêm', $ketQua['thong_bao']);
                }
            } else {
                dat_thong_bao('warning', 'Thiếu dữ liệu', 'Vui lòng nhập tên danh mục nông sản.');
            }
        }

        chuyen_huong('index.php?trang=admin_tong_quan&muc=danh_muc');
    }

    /**
     * Xóa danh mục nông sản
     */
    public function xoaDanhMuc()
    {
        yeu_cau_vai_tro('admin');
        kiem_tra_csrf();
        $id = (int) ($_POST['id'] ?? ($_GET['id'] ?? 0));
        $ketQua = $this->modelDanhMuc->xoa($id);

        $loai = $ketQua['thanh_cong'] ? 'success' : 'error';
        dat_thong_bao($loai, 'Quản lý danh mục', $ketQua['thong_bao']);
        chuyen_huong('index.php?trang=admin_tong_quan&muc=danh_muc');
    }

    /**
     * Đổi mật khẩu tài khoản Quản trị viên (giao diện đồng nhất với Nông hộ & Người mua)
     */
    public function doiMatKhau()
    {
        yeu_cau_vai_tro('admin');
        $nguoiDung = nguoi_dung_hien_tai();
        $loiMatKhau = '';

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            kiem_tra_csrf();
            $kqDoiMk = $this->modelNguoiDung->doiMatKhauChuDong(
                $nguoiDung['ma_nguoi_dung'],
                trim($_POST['mat_khau_cu'] ?? ''),
                trim($_POST['mat_khau_moi'] ?? ''),
                trim($_POST['xac_nhan_mat_khau'] ?? '')
            );

            if ($kqDoiMk['thanh_cong']) {
                dat_thong_bao('success', 'Thành công', $kqDoiMk['thong_bao']);
                chuyen_huong('index.php?trang=admin_doi_mat_khau');
            } else {
                $loiMatKhau = $kqDoiMk['thong_bao'];
            }
        }

        $dsChoDuyet = $this->modelNguoiDung->layDanhSachAdmin('', 'nong_ho', 'cho_duyet');
        $dsNguoiDung = $this->modelNguoiDung->layDanhSachAdmin();
        $dsDanhMuc = $this->modelDanhMuc->layTatCa();

        require_once __DIR__ . '/../views/admin/doi_mat_khau.php';
    }
}
