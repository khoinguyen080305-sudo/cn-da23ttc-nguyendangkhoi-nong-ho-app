<?php
class CongKhaiController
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
     * Trang chủ Sàn Nông Sản
     */
    public function trangChu()
    {
        $tuKhoa = lam_sach($_GET['tu_khoa'] ?? '');
        $maDanhMuc = (int) ($_GET['danh_muc'] ?? 0);
        $tinh = lam_sach($_GET['tinh'] ?? '');
        $chungNhan = lam_sach($_GET['chung_nhan'] ?? '');
        $maNongHo = (int) ($_GET['nong_ho'] ?? 0);
        $tinhTrang = lam_sach($_GET['tinh_trang'] ?? ($_GET['trang_thai'] ?? ''));
        $sapXepRaw = lam_sach($_GET['sap_xep'] ?? '');
        $sapXep = in_array($sapXepRaw, ['gia_tang', 'gia_giam'], true) ? $sapXepRaw : '';

        // Cấu hình phân trang: 8 sản phẩm mỗi trang
        $soLuongMoiTrang = 8;
        $trangHienTai = max(1, (int) ($_GET['trang_sp'] ?? 1));

        // Đếm tổng số lượng và tính số trang
        $tongSoSanPham = $this->modelSanPham->demDanhSachSan($tuKhoa, $maDanhMuc, $tinh, $chungNhan, $maNongHo, $tinhTrang);
        $tongSoTrang = max(1, (int) ceil($tongSoSanPham / $soLuongMoiTrang));
        if ($trangHienTai > $tongSoTrang) {
            $trangHienTai = $tongSoTrang;
        }
        $viTriBatDau = ($trangHienTai - 1) * $soLuongMoiTrang;

        // Lấy danh sách sản phẩm theo trang và các bộ lọc
        $dsSanPham = $this->modelSanPham->layDanhSachSan($tuKhoa, $maDanhMuc, $tinh, $chungNhan, $maNongHo, $soLuongMoiTrang, $viTriBatDau, $tinhTrang, $sapXep);
        $dsDanhMuc = $this->modelDanhMuc->layDanhSachCoSanPham($maDanhMuc, [
            'tu_khoa' => $tuKhoa,
            'tinh' => $tinh,
            'chung_nhan' => $chungNhan,
            'nong_ho' => $maNongHo,
            'tinh_trang' => $tinhTrang,
        ]); // Lọc động đồng nhất với điều kiện sản phẩm đang hiển thị
        $dsTinhThanh = $this->modelNguoiDung->layDanhSachTinhThanh(); // Lọc động từ nông hộ thực tế
        $dsNongHo = $this->modelNguoiDung->layDanhSachNongHo();

        require_once __DIR__ . '/../views/public/trang_chu.php';
    }

    /**
     * Xem chi tiết 1 sản phẩm
     */
    public function chiTiet()
    {
        $id = (int) ($_GET['id'] ?? 0);
        $sanPham = $this->modelSanPham->chiTiet($id);

        if (!$sanPham || $sanPham['an'] == 1) {
            dat_thong_bao('error', 'Không tìm thấy', 'Nông sản này không tồn tại hoặc đã tạm dừng cung cấp.');
            chuyen_huong('index.php');
        }

        require_once __DIR__ . '/../views/public/chi_tiet.php';
    }

    /**
     * Đăng ký tài khoản bằng Số điện thoại (sdt)
     * Loại bỏ hoàn toàn trường tên đăng nhập (tai_khoan)
     */
    public function dangKy()
    {
        if (da_dang_nhap()) {
            chuyen_huong('index.php');
        }

        $loi = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            kiem_tra_csrf();
            $sdt = trim($_POST['sdt'] ?? '');
            $matKhau = trim($_POST['mat_khau'] ?? '');
            $xacNhanMatKhau = trim($_POST['xac_nhan_mat_khau'] ?? '');
            $hoTen = lam_sach($_POST['ho_ten'] ?? '');
            $vaiTroRaw = trim((string)($_POST['vai_tro'] ?? 'nguoi_mua'));
            $vaiTro = in_array($vaiTroRaw, ['nguoi_mua', 'nong_ho'], true) ? $vaiTroRaw : '';
            $tinh = lam_sach($_POST['tinh'] ?? null);
            $phuongXa = lam_sach($_POST['phuong_xa'] ?? null);
            $diaChi = lam_sach($_POST['dia_chi'] ?? null);

            // Kiểm tra tính hợp lệ của số điện thoại di động 10 chữ số Việt Nam
            if (empty($vaiTro)) {
                $loi = 'Vai trò tài khoản đăng ký không hợp lệ.';
            } elseif (empty($sdt)) {
                $loi = 'Vui lòng nhập số điện thoại của bạn.';
            } elseif (!kiem_tra_sdt_hop_le($sdt)) {
                $loi = 'Số điện thoại không đúng định dạng di động 10 chữ số';
            } elseif (!kiem_tra_mat_khau_an_toan($matKhau)) {
                $loi = 'Mật khẩu phải từ 8 ký tự trở lên và có ít nhất 1 ký tự đặc biệt (@, #, $, %...).';
            } elseif ($matKhau !== $xacNhanMatKhau) {
                $loi = 'Mật khẩu xác nhận không trùng khớp với mật khẩu đã nhập!';
            } elseif (empty($hoTen)) {
                $loi = 'Vui lòng điền đầy đủ họ và tên';
            } elseif (empty($tinh)) {
                $loi = 'Vui lòng cung cấp Tỉnh / Thành phố của bạn.';
            } elseif (empty($phuongXa)) {
                $loi = 'Vui lòng chọn Phường / Xã thuộc Tỉnh/TP đã chọn.';
            } elseif (empty($diaChi)) {
                $loi = ($vaiTro === 'nong_ho')
                    ? 'Nông hộ bắt buộc phải khai báo Địa chỉ chi tiết vườn / cơ sở sản xuất.'
                    : 'Người mua vui lòng cung cấp địa chỉ nhận hàng chi tiết để thuận tiện giao dịch.';
            } else {
                // Kiểm tra tính duy nhất (UNIQUE) của số điện thoại
                $tonTai = $this->modelNguoiDung->timTheoSDT($sdt);
                if ($tonTai) {
                    $loi = 'Số điện thoại này đã được đăng ký tài khoản. Vui lòng đăng nhập hoặc liên hệ hỗ trợ.';
                } else {
                    $maMoi = $this->modelNguoiDung->dangKy($sdt, $matKhau, $hoTen, $vaiTro, $tinh, $diaChi, $phuongXa);
                    if ($maMoi) {
                        if ($vaiTro === 'nong_ho') {
                            dat_thong_bao('info', 'Đăng ký thành công', 'Hồ sơ nông hộ của bạn đã được gửi. Vui lòng chờ Quản trị viên duyệt trước khi đăng bán sản phẩm.');
                        } else {
                            dat_thong_bao('success', 'Đăng ký thành công', 'Tài khoản người mua của bạn đã sẵn sàng. Hãy đăng nhập để bắt đầu mua sắm nông sản.');
                        }
                        chuyen_huong('index.php?trang=dang_nhap');
                    } else {
                        $loi = 'Chưa thể đăng ký lúc này. Bạn vui lòng thử lại sau ít phút nhé.';
                    }
                }
            }
        }

        require_once __DIR__ . '/../views/auth/dang_ky.php';
    }

    /**
     * Đăng nhập tài khoản bằng Số điện thoại + Mật khẩu
     */
    public function dangNhap()
    {
        if (da_dang_nhap()) {
            chuyen_huong('index.php');
        }

        $loi = '';
        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            kiem_tra_csrf();
            $sdt = trim($_POST['sdt'] ?? ($_POST['tai_khoan'] ?? ''));
            $matKhau = trim($_POST['mat_khau'] ?? '');

            if (empty($sdt) || empty($matKhau)) {
                $loi = 'Vui lòng nhập đầy đủ số điện thoại và mật khẩu.';
            } else {
                $ketQua = $this->modelNguoiDung->dangNhap($sdt, $matKhau);
                if ($ketQua['thanh_cong']) {
                    // 1. TÁI TẠO SESSION ID ĐỂ BẢO MẬT (Chống tấn công Session Fixation)
                    // Hủy định danh phiên cũ và cấp định danh phiên ngẫu nhiên mới
                    session_regenerate_id(true);

                    // 2. Làm mới mã bảo mật CSRF Token cho phiên đăng nhập mới
                    lay_csrf_token(true);

                    // 3. Khởi tạo phiên làm việc cho tài khoản đã xác thực thành công
                    $_SESSION['nguoi_dung'] = $ketQua['nguoi_dung'];
                    $_SESSION['phai_doi_mk'] = (int) ($ketQua['nguoi_dung']['phai_doi_mk'] ?? 0);

                    // 4. Khởi tạo giỏ hàng nếu chưa có
                    if (!isset($_SESSION['gio_hang'])) {
                        $_SESSION['gio_hang'] = [];
                    }

                    // Nếu tài khoản đang có cờ buộc đổi mật khẩu tạm do Admin cấp
                    if ($ketQua['nguoi_dung']['phai_doi_mk'] == 1) {
                        dat_thong_bao('warning', 'Yêu cầu bảo mật', 'Bạn đang sử dụng mật khẩu tạm do Quản trị viên cấp. Vui lòng đổi mật khẩu mới để tiếp tục.');
                        chuyen_huong('index.php?trang=doi_mk_tam');
                    }

                    dat_thong_bao('success', 'Đăng nhập thành công', 'Chào mừng ' . $ketQua['nguoi_dung']['ho_ten'] . ' đã quay trở lại!');

                    if ($ketQua['nguoi_dung']['vai_tro'] === 'admin') {
                        chuyen_huong('index.php?trang=admin_tong_quan');
                    } elseif ($ketQua['nguoi_dung']['vai_tro'] === 'nong_ho') {
                        chuyen_huong('index.php?trang=nong_ho_san_pham');
                    } else {
                        chuyen_huong('index.php');
                    }
                } else {
                    $loi = $ketQua['thong_bao'];
                }
            }
        }

        require_once __DIR__ . '/../views/auth/dang_nhap.php';
    }

    /**
     * Màn hình Bắt buộc đổi mật khẩu tạm do Admin cấp
     */
    public function doiMatKhauTam()
    {
        if (!da_dang_nhap()) {
            chuyen_huong('index.php?trang=dang_nhap');
        }

        $nguoiDung = nguoi_dung_hien_tai();
        $loi = '';

        if ($_SERVER['REQUEST_METHOD'] === 'POST') {
            kiem_tra_csrf();
            $matKhauMoi = trim($_POST['mat_khau_moi'] ?? '');
            $xacNhanMatKhau = trim($_POST['xac_nhan_mat_khau'] ?? '');

            if (strlen($matKhauMoi) < 8 || !kiem_tra_mat_khau_an_toan($matKhauMoi)) {
                $loi = 'Mật khẩu mới phải từ 8 ký tự trở lên và chứa ít nhất 1 ký tự đặc biệt (@, #, $, %...).';
            } elseif ($matKhauMoi !== $xacNhanMatKhau) {
                $loi = 'Xác nhận mật khẩu mới không trùng khớp.';
            } else {
                if ($this->modelNguoiDung->doiMatKhau($nguoiDung['ma_nguoi_dung'], $matKhauMoi)) {
                    $_SESSION['nguoi_dung']['phai_doi_mk'] = 0;
                    $_SESSION['phai_doi_mk'] = 0;
                    dat_thong_bao('success', 'Đổi mật khẩu thành công', 'Mật khẩu mới của bạn đã được cập nhật an toàn.');
                    chuyen_huong('index.php');
                } else {
                    $loi = 'Có lỗi xảy ra khi đổi mật khẩu. Vui lòng thử lại.';
                }
            }
        }

        require_once __DIR__ . '/../views/auth/doi_mk_tam.php';
    }

    /**
     * Đăng xuất tài khoản an toàn
     * Xóa sạch toàn bộ Session (bao gồm người dùng, giỏ hàng, thông tin tạm),
     * hủy session cookie trên trình duyệt và tái tạo phiên khách mới.
     */
    public function dangXuat()
    {
        // 1. Xóa toàn bộ biến dữ liệu trong Session hiện tại
        // Đảm bảo không còn lưu giỏ hàng, thông tin tài khoản hay dữ liệu nhạy cảm
        $_SESSION = [];

        // 2. Hủy cookie session phía client trình duyệt nếu PHP đang dùng cookie
        if (ini_get("session.use_cookies")) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                time() - 42000,
                $params["path"],
                $params["domain"],
                $params["secure"],
                $params["httponly"]
            );
        }

        // 3. Hủy session cũ hoàn toàn trên máy chủ
        if (session_status() === PHP_SESSION_ACTIVE) {
            session_destroy();
        }

        // 4. Khởi động một phiên khách (guest) hoàn toàn mới và cấp Session ID mới
        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }
        session_regenerate_id(true);

        // 5. Cấp mã bảo vệ CSRF token mới cho phiên khách mới
        lay_csrf_token(true);

        // 6. Ghi thông báo đăng xuất để hiển thị cho người dùng sau khi chuyển hướng
        dat_thong_bao('info', 'Đăng xuất', 'Bạn đã đăng xuất khỏi tài khoản thành công.');
        chuyen_huong('index.php');
    }
}
