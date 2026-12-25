<?php
// ==============================================================================
// CONTROLLER NGƯỜI MUA: controllers/NguoiMuaController.php
// CHỈ DÀNH CHO VAI TRÒ 'nguoi_mua': Giỏ hàng, Gửi đơn thương lượng, Nhu cầu thu mua
// ==============================================================================

class NguoiMuaController {
    private $modelNguoiDung;
    private $modelDanhMuc;
    private $modelSanPham;
    private $modelDonHang;
    private $modelNhuCau;

    public function __construct($models) {
        $this->modelNguoiDung = $models['nguoi_dung'];
        $this->modelDanhMuc   = $models['danh_muc'];
        $this->modelSanPham   = $models['san_pham'];
        $this->modelDonHang   = $models['don_hang'];
        $this->modelNhuCau    = $models['nhu_cau'];
    }

    /**
     * Thêm vào giỏ hàng (Hỗ trợ cả AJAX và POST form)
     */
    public function themGioHang() {
        $laAjax = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') 
               || isset($_GET['ajax']) 
               || isset($_POST['ajax'])
               || (isset($_SERVER['HTTP_ACCEPT']) && strpos($_SERVER['HTTP_ACCEPT'], 'application/json') !== false);

        kiem_tra_csrf();

        if (!co_vai_tro('nguoi_mua')) {
            if ($laAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'thanh_cong' => false, 
                    'thong_bao' => 'Tính năng giỏ hàng chỉ dành riêng cho Người Mua. Vui lòng đăng nhập tài khoản người mua.'
                ]);
                exit();
            }
            dat_thong_bao('warning', 'Yêu cầu đăng nhập', 'Vui lòng đăng nhập với vai trò Người Mua để sử dụng giỏ hàng.');
            chuyen_huong('index.php?trang=dang_nhap');
        }

        $maSanPham = (int)($_POST['ma_san_pham'] ?? 0);
        $soLuong   = (float)($_POST['so_luong'] ?? 1);
        $giaDeNghi = isset($_POST['gia_de_nghi']) && $_POST['gia_de_nghi'] !== '' ? (float)$_POST['gia_de_nghi'] : null;

        $sp = $this->modelSanPham->chiTiet($maSanPham);
        if (!$sp || $sp['an'] == 1) {
            if ($laAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['thanh_cong' => false, 'thong_bao' => 'Nông sản không tồn tại hoặc đã tạm dừng bán.']);
                exit();
            }
            dat_thong_bao('error', 'Lỗi', 'Nông sản không tồn tại hoặc đã tạm dừng bán.');
            chuyen_huong('index.php');
        }

        // Kiểm tra tồn kho sẵn có & trạng thái hết hàng
        $coTheQuyDoi = true;
        $maxMua = quy_doi_don_vi($sp['san_luong'], $sp['don_vi_san_luong'], $sp['don_vi_gia'], $coTheQuyDoi);
        if (!$coTheQuyDoi) {
            $thongBaoLoi = "Đơn vị kho ({$sp['don_vi_san_luong']}) và đơn vị giá ({$sp['don_vi_gia']}) của sản phẩm này chưa tương thích để đặt mua trực tuyến. Vui lòng liên hệ trực tiếp nhà vườn.";
            if ($laAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['thanh_cong' => false, 'thong_bao' => $thongBaoLoi]);
                exit();
            }
            dat_thong_bao('error', 'Đơn vị chưa tương thích', $thongBaoLoi);
            chuyen_huong('index.php?trang=chi_tiet&id=' . $maSanPham);
        }

        if ((float)$sp['san_luong'] <= 0 || ($sp['tinh_trang'] ?? '') === 'het_hang') {
            $thongBaoLoi = "Nông sản \"{$sp['ten']}\" hiện đã tạm hết hàng trong kho, không thể đặt mua.";
            if ($laAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['thanh_cong' => false, 'thong_bao' => $thongBaoLoi]);
                exit();
            }
            dat_thong_bao('error', 'Tạm hết hàng', $thongBaoLoi);
            chuyen_huong('index.php?trang=chi_tiet&id=' . $maSanPham);
        }

        if ($soLuong <= 0) {
            $thongBaoLoi = 'Số lượng đặt mua phải lớn hơn 0.';
            if ($laAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['thanh_cong' => false, 'thong_bao' => $thongBaoLoi]);
                exit();
            }
            dat_thong_bao('error', 'Lỗi số lượng', $thongBaoLoi);
            chuyen_huong('index.php?trang=chi_tiet&id=' . $maSanPham);
        }

        // Bảo vệ làm tròn decimal(10,2) khi đơn vị kho lớn hơn đơn vị đặt (vd: tấn <-> kg)
        $minHopLe = so_luong_dat_toi_thieu($sp['don_vi_san_luong'], $sp['don_vi_gia']);
        $soLuongQuyDoiKho = quy_doi_don_vi($soLuong, $sp['don_vi_gia'], $sp['don_vi_san_luong']);
        if ($soLuong < $minHopLe - 0.00001 || $soLuongQuyDoiKho < 0.01 - 0.000001) {
            $thongBaoLoi = "Sản phẩm tính kho theo {$sp['don_vi_san_luong']}, vui lòng đặt tối thiểu " . dinh_dang_so_luong($minHopLe) . " {$sp['don_vi_gia']}.";
            if ($laAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['thanh_cong' => false, 'thong_bao' => $thongBaoLoi]);
                exit();
            }
            dat_thong_bao('error', 'Số lượng quá nhỏ', $thongBaoLoi);
            chuyen_huong('index.php?trang=chi_tiet&id=' . $maSanPham);
        }

        if ($soLuong > $maxMua + 0.00001) {
            $thongBaoLoi = "Số lượng đặt mua (" . dinh_dang_so_luong($soLuong) . " " . $sp['don_vi_gia'] . ") vượt quá kho sẵn có (" . dinh_dang_so_luong($maxMua) . " " . $sp['don_vi_gia'] . ").";
            if ($laAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['thanh_cong' => false, 'thong_bao' => $thongBaoLoi]);
                exit();
            }
            dat_thong_bao('error', 'Vườn không đủ số lượng', $thongBaoLoi);
            chuyen_huong('index.php?trang=chi_tiet&id=' . $maSanPham);
        }

        // Kiểm tra tổng số lượng khi cộng dồn vào giỏ hàng, tránh vượt tồn kho hoặc ghi đè ngược số lượng cũ
        $soLuongHienTai = isset($_SESSION['gio_hang'][$maSanPham]['so_luong']) ? (float)$_SESSION['gio_hang'][$maSanPham]['so_luong'] : 0;
        if ($soLuongHienTai > 0 && ($soLuongHienTai + $soLuong) > $maxMua + 0.00001) {
            $conCoTheThem = max(0, round($maxMua - $soLuongHienTai, 2));
            $thongBaoLoi = "Trong giỏ đã có " . dinh_dang_so_luong($soLuongHienTai) . " {$sp['don_vi_gia']}. Bạn chỉ có thể thêm tối đa " . dinh_dang_so_luong($conCoTheThem) . " {$sp['don_vi_gia']} nữa (vườn còn: " . dinh_dang_so_luong($maxMua) . " {$sp['don_vi_gia']}).";
            if ($laAjax) {
                header('Content-Type: application/json; charset=utf-8');
                echo json_encode(['thanh_cong' => false, 'thong_bao' => $thongBaoLoi]);
                exit();
            }
            dat_thong_bao('error', 'Vườn không đủ số lượng', $thongBaoLoi);
            chuyen_huong('index.php?trang=chi_tiet&id=' . $maSanPham);
        }
        $soMon = $this->modelDonHang->themGioHang($maSanPham, $soLuong, $giaDeNghi);

        $ttSp = dinh_dang_tinh_trang_sp($sp['tinh_trang'] ?? 'con_hang', $sp['ngay_thu_hoach'] ?? null, $sp['san_luong']);
        $laDatTruoc = (($ttSp['tinh_trang_hien_tai'] ?? '') === 'sap_thu_hoach');
        $thongBaoThanhCong = $laDatTruoc
            ? 'Đã thêm ' . $sp['ten'] . ' (đặt trước mùa vụ) vào giỏ hàng.'
            : 'Đã thêm ' . $sp['ten'] . ' vào giỏ hàng thành công.';

        if ($laAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'thanh_cong'   => true, 
                'thong_bao'    => $thongBaoThanhCong,
                'so_luong_gio' => $soMon
            ]);
            exit();
        }

        dat_thong_bao('success', 'Giỏ hàng', $thongBaoThanhCong);
        chuyen_huong('index.php?trang=gio_hang');
    }

    /**
     * Xem giỏ hàng
     */
    public function xemGioHang() {
        yeu_cau_vai_tro('nguoi_mua');

        $dsGioHang = $this->modelDonHang->layChiTietGioHang($this->modelSanPham);
        require_once __DIR__ . '/../views/nguoi_mua/gio_hang.php';
    }

    /**
     * Cập nhật số lượng / giá đề xuất trong giỏ (Hỗ trợ cả AJAX giữ nguyên ghi chú & form POST)
     */
    public function capNhatGioHang() {
        yeu_cau_vai_tro('nguoi_mua');

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            kiem_tra_csrf();
            $maSanPham = (int)($_POST['ma_san_pham'] ?? 0);
            $soLuong   = (float)($_POST['so_luong'] ?? 0);
            $giaDeNghi = isset($_POST['gia_de_nghi']) && $_POST['gia_de_nghi'] !== '' ? (float)$_POST['gia_de_nghi'] : null;
            $laAjax    = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                         || (($_POST['ajax'] ?? '') === '1')
                         || (($_GET['ajax'] ?? '') === '1');

            // Lưu lại toàn bộ ghi chú các món đang gõ trên màn hình để không bị mất
            if (isset($_POST['ghi_chu_tat_ca']) && is_array($_POST['ghi_chu_tat_ca'])) {
                $this->modelDonHang->capNhatGhiChuGioHang($_POST['ghi_chu_tat_ca']);
            }
            $ghiChuMon = isset($_POST['ghi_chu']) ? (string)$_POST['ghi_chu'] : null;

            $traLoiLoiAjax = function ($thongBao) use ($laAjax, $maSanPham) {
                if ($laAjax) {
                    $slCu = $_SESSION['gio_hang'][$maSanPham]['so_luong'] ?? 0;
                    header('Content-Type: application/json; charset=utf-8');
                    echo json_encode([
                        'success' => false,
                        'message' => $thongBao,
                        'so_luong_cu' => $slCu
                    ], JSON_UNESCAPED_UNICODE);
                    exit();
                }
            };

            // Kiểm tra tồn kho của nông sản
            $sp = $this->modelSanPham->chiTiet($maSanPham);
            if ($sp && $soLuong > 0) {
                $coTheQuyDoi = true;
                $maxMua = quy_doi_don_vi($sp['san_luong'], $sp['don_vi_san_luong'], $sp['don_vi_gia'], $coTheQuyDoi);
                if (!$coTheQuyDoi) {
                    $msg = "Đơn vị kho ({$sp['don_vi_san_luong']}) và đơn vị giá ({$sp['don_vi_gia']}) của nông sản \"{$sp['ten']}\" không cùng nhóm quy đổi.";
                    $traLoiLoiAjax($msg);
                    dat_thong_bao('error', 'Đơn vị chưa tương thích', $msg);
                    chuyen_huong('index.php?trang=gio_hang');
                }
                $minHopLe = so_luong_dat_toi_thieu($sp['don_vi_san_luong'], $sp['don_vi_gia']);
                $soLuongQuyDoiKho = quy_doi_don_vi($soLuong, $sp['don_vi_gia'], $sp['don_vi_san_luong']);
                if ($soLuong < $minHopLe - 0.00001 || $soLuongQuyDoiKho < 0.01 - 0.000001) {
                    $msg = "Nông sản \"{$sp['ten']}\" tính kho theo {$sp['don_vi_san_luong']}, vui lòng đặt tối thiểu " . dinh_dang_so_luong($minHopLe) . " {$sp['don_vi_gia']}.";
                    $traLoiLoiAjax($msg);
                    dat_thong_bao('error', 'Số lượng quá nhỏ', $msg);
                    chuyen_huong('index.php?trang=gio_hang');
                }
                if ($soLuong > $maxMua + 0.00001) {
                    $msg = "Nông sản \"{$sp['ten']}\" chỉ còn tối đa " . dinh_dang_so_luong($maxMua) . " {$sp['don_vi_gia']}. Vui lòng giảm số lượng.";
                    $traLoiLoiAjax($msg);
                    dat_thong_bao('error', 'Vườn không đủ số lượng', $msg);
                    chuyen_huong('index.php?trang=gio_hang');
                }
            }

            $this->modelDonHang->capNhatGioHang($maSanPham, $soLuong, $giaDeNghi, $ghiChuMon);

            if ($laAjax) {
                $dsGioHang = $this->modelDonHang->layChiTietGioHang($this->modelSanPham);
                $tongTienTamTinh = 0;
                $coMonChoBaoGia = false;
                $thanhTienMonText = 'Chờ báo giá';
                $coGiaMon = false;

                foreach ($dsGioHang as $item) {
                    $giaItem = (float)($item['gia_ap_dung'] ?? 0);
                    $slItem = (float)($item['so_luong_dat'] ?? 0);
                    if ($giaItem <= 0) {
                        $coMonChoBaoGia = true;
                    } else {
                        $tongTienTamTinh += $giaItem * $slItem;
                    }
                    if ((int)$item['ma_san_pham'] === $maSanPham) {
                        if ($giaItem > 0) {
                            $coGiaMon = true;
                            $thanhTienMonText = dinh_dang_tien($giaItem * $slItem);
                        }
                    }
                }

                header('Content-Type: application/json; charset=utf-8');
                echo json_encode([
                    'success' => true,
                    'message' => 'Đã cập nhật giỏ hàng.',
                    'co_gia_mon' => $coGiaMon,
                    'thanh_tien_text' => $thanhTienMonText,
                    'tong_tien' => $tongTienTamTinh,
                    'tong_tien_text' => $tongTienTamTinh > 0 ? dinh_dang_tien($tongTienTamTinh) : 'Chờ báo giá',
                    'co_mon_cho_bao_gia' => $coMonChoBaoGia
                ], JSON_UNESCAPED_UNICODE);
                exit();
            }

            dat_thong_bao('success', 'Giỏ hàng', 'Đã cập nhật số lượng nông sản thành công.');
        }

        chuyen_huong('index.php?trang=gio_hang');
    }

    /**
     * Xóa 1 món khỏi giỏ (hỗ trợ AJAX không tải lại trang)
     */
    public function xoaKhoiGioHang() {
        yeu_cau_vai_tro('nguoi_mua');
        kiem_tra_csrf();

        $maSanPham = (int)($_POST['id'] ?? ($_GET['id'] ?? 0));
        $laAjax    = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                     || (($_POST['ajax'] ?? '') === '1');

        $this->modelDonHang->xoaKhoiGioHang($maSanPham);

        if ($laAjax) {
            $dsGioHang = $this->modelDonHang->layChiTietGioHang($this->modelSanPham);
            $tongTienTamTinh = 0;
            foreach ($dsGioHang as $sp) {
                $giaItem = (float)($sp['gia_ap_dung'] ?? 0);
                if ($giaItem > 0) {
                    $tongTienTamTinh += $giaItem * (float)($sp['so_luong_dat'] ?? 0);
                }
            }
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => true,
                'message' => 'Đã bỏ sản phẩm khỏi giỏ hàng.',
                'so_loai' => count($dsGioHang),
                'tong_tien_text' => $tongTienTamTinh > 0 ? dinh_dang_tien($tongTienTamTinh) : 'Chờ báo giá'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }

        dat_thong_bao('info', 'Giỏ hàng', 'Đã bỏ sản phẩm khỏi giỏ hàng.');
        chuyen_huong('index.php?trang=gio_hang');
    }

    /**
     * Gửi toàn bộ đơn đặt hàng từ giỏ hàng đến các Nông Hộ
     */
    public function guiDonHang() {
        yeu_cau_vai_tro('nguoi_mua');
        kiem_tra_csrf();

        $nguoiDung = nguoi_dung_hien_tai();

        // Đồng bộ địa chỉ nhận hàng hiện tại (cho phép người mua chỉnh ngay lúc đặt đơn)
        $tinhNhan     = lam_sach($_POST['tinh_nhan'] ?? ($nguoiDung['tinh'] ?? ''));
        $phuongXaNhan = lam_sach($_POST['phuong_xa_nhan'] ?? ($nguoiDung['phuong_xa'] ?? ''));
        $diaChiNhan   = lam_sach($_POST['dia_chi_nhan'] ?? ($nguoiDung['dia_chi'] ?? ''));

        if (empty($tinhNhan) || empty($phuongXaNhan) || empty($diaChiNhan)) {
            dat_thong_bao('warning', 'Thiếu địa chỉ nhận hàng', 'Vui lòng chọn Tỉnh/TP, Phường/Xã và nhập địa chỉ chi tiết nhận hàng trước khi gửi đơn.');
            chuyen_huong('index.php?trang=gio_hang');
        }

        if (
            $tinhNhan !== ($nguoiDung['tinh'] ?? '') ||
            $phuongXaNhan !== ($nguoiDung['phuong_xa'] ?? '') ||
            $diaChiNhan !== ($nguoiDung['dia_chi'] ?? '')
        ) {
            $this->modelNguoiDung->capNhatHoSo($nguoiDung['ma_nguoi_dung'], $nguoiDung['ho_ten'], $tinhNhan, $diaChiNhan, $phuongXaNhan);
            $_SESSION['nguoi_dung']['tinh']      = $tinhNhan;
            $_SESSION['nguoi_dung']['phuong_xa'] = $phuongXaNhan;
            $_SESSION['nguoi_dung']['dia_chi']   = $diaChiNhan;
        }

        $dsGioHang = $this->modelDonHang->layChiTietGioHang($this->modelSanPham);

        if (empty($dsGioHang)) {
            dat_thong_bao('warning', 'Giỏ hàng trống', 'Giỏ hàng của bạn đang trống, vui lòng chọn nông sản để đặt mua.');
            chuyen_huong('index.php');
        }

        // Kiểm tra toàn bộ giỏ hàng: Chặn gửi đơn nếu khác đơn vị quy đổi hoặc vượt quá kho sẵn có
        foreach ($dsGioHang as $sp) {
            $coTheQuyDoi = true;
            $maxMua = quy_doi_don_vi($sp['san_luong'], $sp['don_vi_san_luong'], $sp['don_vi_gia'], $coTheQuyDoi);
            if (!$coTheQuyDoi) {
                dat_thong_bao('error', 'Đơn vị chưa tương thích', "Nông sản \"{$sp['ten']}\" có đơn vị kho ({$sp['don_vi_san_luong']}) và đơn vị giá ({$sp['don_vi_gia']}) không thể quy đổi. Vui lòng xóa khỏi giỏ và liên hệ nhà vườn.");
                chuyen_huong('index.php?trang=gio_hang');
            }
            $minHopLe = so_luong_dat_toi_thieu($sp['don_vi_san_luong'], $sp['don_vi_gia']);
            $soLuongQuyDoiKho = quy_doi_don_vi($sp['so_luong_dat'], $sp['don_vi_gia'], $sp['don_vi_san_luong']);
            if ($sp['so_luong_dat'] < $minHopLe - 0.00001 || $soLuongQuyDoiKho < 0.01 - 0.000001) {
                dat_thong_bao('error', 'Số lượng quá nhỏ', "Nông sản \"{$sp['ten']}\" tính kho theo {$sp['don_vi_san_luong']}, vui lòng đặt tối thiểu " . dinh_dang_so_luong($minHopLe) . " {$sp['don_vi_gia']}.");
                chuyen_huong('index.php?trang=gio_hang');
            }
            if ($sp['so_luong_dat'] > $maxMua + 0.00001) {
                dat_thong_bao('error', 'Kho không đủ số lượng', "Nông sản \"{$sp['ten']}\" đặt " . dinh_dang_so_luong($sp['so_luong_dat']) . " {$sp['don_vi_gia']}, vượt quá kho sẵn có (" . dinh_dang_so_luong($maxMua) . " {$sp['don_vi_gia']}). Vui lòng giảm số lượng.");
                chuyen_huong('index.php?trang=gio_hang');
            }
        }

        $soLuongTao = 0;
        foreach ($dsGioHang as $sp) {
            $soLuong   = $sp['so_luong_dat'];
            $donVi     = $sp['don_vi_gia']; // Phương án 3: Người mua đặt hàng theo đơn vị tính giá
            $donViGia  = $sp['don_vi_gia'];
            $giaDeNghi = $sp['gia_ap_dung'];
            $ghiChuNhap = trim(lam_sach($_POST['ghi_chu_' . $sp['ma_san_pham']] ?? ''));
            $ttSp       = dinh_dang_tinh_trang_sp($sp['tinh_trang'] ?? 'con_hang', $sp['ngay_thu_hoach'] ?? null, $sp['san_luong']);
            $laDatTruoc = (($ttSp['tinh_trang_hien_tai'] ?? '') === 'sap_thu_hoach');

            if ($laDatTruoc) {
                $nhanNgay = !empty($ttSp['ngay_dinh_dang']) ? ' - thu hoạch ' . $ttSp['ngay_dinh_dang'] : '';
                $ghiChu = $ghiChuNhap !== ''
                    ? '[Đặt trước' . $nhanNgay . '] ' . $ghiChuNhap
                    : 'Đặt trước mùa vụ' . (!empty($ttSp['ngay_dinh_dang']) ? ' (Dự kiến thu hoạch ' . $ttSp['ngay_dinh_dang'] . ')' : '');
            } else {
                $ghiChu = $ghiChuNhap !== '' ? $ghiChuNhap : 'Đặt từ sàn Nông Hộ';
            }

            if ($giaDeNghi === null || $giaDeNghi <= 0) {
                // Nếu sản phẩm không có giá niêm yết mà người mua không nhập giá thì mặc định 0 hoặc bỏ qua
                $giaDeNghi = 0;
            }

            $maDon = $this->modelDonHang->taoDonHang(
                $nguoiDung['ma_nguoi_dung'], 
                $sp['ma_san_pham'], 
                $soLuong, 
                $donVi, 
                $giaDeNghi, 
                $donViGia, 
                $ghiChu
            );

            if ($maDon) $soLuongTao++;
        }

        // Xóa sạch giỏ hàng sau khi gửi
        $this->modelDonHang->xoaSachGioHang();

        dat_thong_bao('success', 'Gửi đơn thành công', "Đã gửi thành công $soLuongTao yêu cầu thu mua đến các hộ nông dân.");
        chuyen_huong('index.php?trang=don_hang');
    }

    /**
     * Quản lý các tin Nhu Cầu Thu Mua của tôi
     */
    public function nhuCauCuaToi() {
        yeu_cau_vai_tro('nguoi_mua');

        $nguoiDung  = nguoi_dung_hien_tai();
        $dsDanhMuc  = $this->modelDanhMuc->layTatCa();
        $dsNhuCau   = $this->modelNhuCau->layTheoNguoiMua($nguoiDung['ma_nguoi_dung']);

        // Xử lý thêm tin nhu cầu mới
        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            kiem_tra_csrf();
            $maDanhMuc  = (int)($_POST['ma_danh_muc'] ?? 0);
            $tenNongSan = lam_sach($_POST['ten_nong_san'] ?? '');
            $soLuong    = (float)($_POST['so_luong'] ?? 0);
            $donVi      = lam_sach($_POST['don_vi'] ?? 'kg');
            $giaToiDa   = !empty($_POST['gia_toi_da']) ? (float)$_POST['gia_toi_da'] : null;
            $tinh       = lam_sach($_POST['tinh'] ?? '');
            $hanCan     = lam_sach($_POST['han_can'] ?? '');

            $hanCanDt   = DateTimeImmutable::createFromFormat('Y-m-d', $hanCan);
            $hanCanHopLe = ($hanCanDt instanceof DateTimeImmutable && $hanCanDt->format('Y-m-d') === $hanCan);

            if ($maDanhMuc <= 0 || empty($tenNongSan) || $soLuong <= 0 || empty($tinh) || empty($hanCan)) {
                dat_thong_bao('error', 'Lỗi nhập liệu', 'Vui lòng chọn danh mục nông sản, ghi rõ tên loại trái cây/nông sản cần mua, số lượng, tỉnh nhận hàng và thời hạn.');
            } elseif (!$hanCanHopLe || $hanCan < date('Y-m-d')) {
                dat_thong_bao('error', 'Hạn gom không hợp lệ', 'Hạn chót gom hàng phải từ ngày hôm nay trở đi.');
            } else {
                if ($this->modelNhuCau->them($nguoiDung['ma_nguoi_dung'], $maDanhMuc, $tenNongSan, $soLuong, $donVi, $giaToiDa, $tinh, $hanCan)) {
                    dat_thong_bao('success', 'Thành công', 'Đã đăng tin nhu cầu thu mua lên thị trường.');
                    chuyen_huong('index.php?trang=nhu_cau_cua_toi');
                } else {
                    dat_thong_bao('error', 'Lỗi', 'Có lỗi khi lưu tin nhu cầu.');
                }
            }
        }

        require_once __DIR__ . '/../views/nguoi_mua/nhu_cau_cua_toi.php';
    }

    /**
     * Xóa tin nhu cầu (hỗ trợ AJAX không tải lại trang)
     */
    public function xoaNhuCau() {
        yeu_cau_vai_tro('nguoi_mua');
        kiem_tra_csrf();
        $nguoiDung = nguoi_dung_hien_tai();
        $maNhuCau  = (int)($_POST['id'] ?? ($_GET['id'] ?? 0));
        $laAjax    = (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest')
                     || (($_POST['ajax'] ?? '') === '1');

        $daXoa = $this->modelNhuCau->xoa($maNhuCau, $nguoiDung['ma_nguoi_dung']);

        if ($laAjax) {
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode([
                'success' => (bool)$daXoa,
                'message' => $daXoa ? 'Đã xóa tin nhu cầu thu mua.' : 'Không thể xóa tin nhu cầu này.'
            ], JSON_UNESCAPED_UNICODE);
            exit();
        }

        if ($daXoa) {
            dat_thong_bao('info', 'Đã xóa', 'Đã xóa tin nhu cầu thu mua.');
        }
        chuyen_huong('index.php?trang=nhu_cau_cua_toi');
    }

    /**
     * Cập nhật thông tin và địa chỉ nhận hàng của Người Mua
     */
    public function hoSo() {
        yeu_cau_vai_tro('nguoi_mua');
        $nguoiDung = nguoi_dung_hien_tai();
        $loi = '';
        $loiMatKhau = '';

        if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST') {
            kiem_tra_csrf();
            $hanhDong = $_POST['hanh_dong'] ?? 'cap_nhat_ho_so';

            if ($hanhDong === 'doi_mat_khau') {
                $kqDoiMk = $this->modelNguoiDung->doiMatKhauChuDong(
                    $nguoiDung['ma_nguoi_dung'],
                    trim($_POST['mat_khau_cu'] ?? ''),
                    trim($_POST['mat_khau_moi'] ?? ''),
                    trim($_POST['xac_nhan_mat_khau'] ?? '')
                );
                if ($kqDoiMk['thanh_cong']) {
                    dat_thong_bao('success', 'Thành công', $kqDoiMk['thong_bao']);
                    chuyen_huong('index.php?trang=nguoi_mua_ho_so&tab=thong_tin');
                } else {
                    $loiMatKhau = $kqDoiMk['thong_bao'];
                }
            } else {
                $hoTen    = lam_sach($_POST['ho_ten'] ?? '');
                $tinh     = lam_sach($_POST['tinh'] ?? '');
                $phuongXa = lam_sach($_POST['phuong_xa'] ?? '');
                $diaChi   = lam_sach($_POST['dia_chi'] ?? '');

                if (empty($hoTen) || empty($tinh) || empty($phuongXa) || empty($diaChi)) {
                    $loi = 'Vui lòng điền đầy đủ họ tên/đơn vị thu mua, Tỉnh/TP, Phường/Xã và địa chỉ nhận hàng chi tiết.';
                } else {
                    if ($this->modelNguoiDung->capNhatHoSo($nguoiDung['ma_nguoi_dung'], $hoTen, $tinh, $diaChi, $phuongXa)) {
                        // Cập nhật lại session người dùng
                        $_SESSION['nguoi_dung']['ho_ten']    = $hoTen;
                        $_SESSION['nguoi_dung']['tinh']      = $tinh;
                        $_SESSION['nguoi_dung']['phuong_xa'] = $phuongXa;
                        $_SESSION['nguoi_dung']['dia_chi']   = $diaChi;

                        dat_thong_bao('success', 'Thành công', 'Thông tin và địa chỉ nhận hàng của bạn đã được cập nhật thành công.');
                        chuyen_huong('index.php?trang=nguoi_mua_ho_so&tab=thong_tin');
                    } else {
                        $loi = 'Không thể cập nhật thông tin vào cơ sở dữ liệu. Vui lòng thử lại.';
                    }
                }
            }
        }

        $thoiGian   = lam_sach($_GET['thoi_gian'] ?? 'thang_nay');
        $tabHienTai = lam_sach($_GET['tab'] ?? 'thong_ke');
        $thongKe    = $this->modelDonHang->layThongKeNguoiMua($nguoiDung['ma_nguoi_dung'], $thoiGian);

        require_once __DIR__ . '/../views/nguoi_mua/ho_so.php';
    }
}
