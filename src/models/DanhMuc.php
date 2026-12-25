<?php
// ==============================================================================
// MODEL DANH MỤC: models/DanhMuc.php
// Quản lý danh mục nông sản (Trái cây, Rau củ sạch, Lúa gạo...)
// ==============================================================================

class DanhMuc {
    private $db;

    public function __construct($ketnoi) {
        $this->db = $ketnoi;
    }

    /**
     * Lấy toàn bộ danh mục kèm số lượng sản phẩm đang hiển thị công khai trên sàn
     */
    public function layTatCa() {
        $cauLenh = "SELECT dm.*, 
                    (SELECT COUNT(*) FROM san_pham sp
                     JOIN nguoi_dung nd ON sp.ma_nong_ho = nd.ma_nguoi_dung
                     WHERE sp.ma_danh_muc = dm.ma_danh_muc AND sp.an = 0 AND nd.trang_thai = 'da_duyet') AS so_san_pham,
                    (SELECT COUNT(*) FROM san_pham sp WHERE sp.ma_danh_muc = dm.ma_danh_muc) AS tong_san_pham,
                    (SELECT COUNT(*) FROM nhu_cau nc WHERE nc.ma_danh_muc = dm.ma_danh_muc) AS so_nhu_cau
                    FROM danh_muc dm ORDER BY dm.ma_danh_muc ASC";
        $ketQua = mysqli_query($this->db, $cauLenh);
        $danhSach = [];
        while ($dong = mysqli_fetch_assoc($ketQua)) {
            $danhSach[] = $dong;
        }
        return $danhSach;
    }

    /**
     * Lấy danh sách danh mục thực tế đang có sản phẩm công khai (đồng nhất bộ lọc trang chủ)
     * Giữ lại danh mục đang chọn nếu có để không bị mất ngữ cảnh tìm kiếm
     */
    public function layDanhSachCoSanPham($maDanhMucDangChon = 0, $boLoc = []) {
        $maDanhMucDangChon = (int)$maDanhMucDangChon;
        $tuKhoa = trim((string)($boLoc['tu_khoa'] ?? ''));
        $tinh = trim((string)($boLoc['tinh'] ?? ''));
        $chungNhan = trim((string)($boLoc['chung_nhan'] ?? ''));
        $maNongHo = (int)($boLoc['nong_ho'] ?? 0);
        $tinhTrang = trim((string)($boLoc['tinh_trang'] ?? ''));

        $dieuKienPhu = "";
        $params = [];
        $types = "";

        if ($tuKhoa !== '') {
            $dieuKienPhu .= " AND (sp.ten LIKE ? OR nd.ho_ten LIKE ?)";
            $like = "%$tuKhoa%";
            $params[] = $like;
            $params[] = $like;
            $types .= "ss";
        }
        if ($tinh !== '') {
            $dieuKienPhu .= " AND nd.tinh = ?";
            $params[] = $tinh;
            $types .= "s";
        }
        if ($chungNhan !== '') {
            $dieuKienPhu .= " AND FIND_IN_SET(?, sp.chung_nhan)";
            $params[] = $chungNhan;
            $types .= "s";
        }
        if ($maNongHo > 0) {
            $dieuKienPhu .= " AND sp.ma_nong_ho = ?";
            $params[] = $maNongHo;
            $types .= "i";
        }
        if ($tinhTrang !== '') {
            if ($tinhTrang === 'con_hang') {
                $dieuKienPhu .= " AND sp.tinh_trang = 'con_hang' AND sp.san_luong > 0";
            } elseif ($tinhTrang === 'het_hang') {
                $dieuKienPhu .= " AND (sp.tinh_trang = 'het_hang' OR sp.san_luong <= 0)";
            } else {
                $dieuKienPhu .= " AND sp.tinh_trang = ?";
                $params[] = $tinhTrang;
                $types .= "s";
            }
        }

        $coBoLocKhac = ($tuKhoa !== '' || $tinh !== '' || $chungNhan !== '' || $maNongHo > 0 || $tinhTrang !== '');
        $dieuKienHaving = "HAVING so_san_pham > 0" . ($maDanhMucDangChon > 0 ? " OR dm.ma_danh_muc = ?" : "");
        if ($maDanhMucDangChon > 0) {
            $params[] = $maDanhMucDangChon;
            $types .= "i";
        }

        $cauLenh = "SELECT dm.ma_danh_muc, dm.ten_danh_muc,
                    COUNT(CASE WHEN sp.ma_san_pham IS NOT NULL AND nd.ma_nguoi_dung IS NOT NULL{$dieuKienPhu} THEN 1 END) AS so_san_pham
                    FROM danh_muc dm
                    LEFT JOIN san_pham sp ON sp.ma_danh_muc = dm.ma_danh_muc AND sp.an = 0
                    LEFT JOIN nguoi_dung nd ON sp.ma_nong_ho = nd.ma_nguoi_dung AND nd.trang_thai = 'da_duyet'
                    GROUP BY dm.ma_danh_muc, dm.ten_danh_muc
                    {$dieuKienHaving}
                    ORDER BY so_san_pham DESC, dm.ten_danh_muc ASC";

        $stmt = mysqli_prepare($this->db, $cauLenh);
        $danhSach = [];
        if ($stmt) {
            if ($types !== '') {
                mysqli_stmt_bind_param($stmt, $types, ...$params);
            }
            mysqli_stmt_execute($stmt);
            $ketQua = mysqli_stmt_get_result($stmt);
            while ($ketQua && ($dong = mysqli_fetch_assoc($ketQua))) {
                $danhSach[] = $dong;
            }
        }

        // Nếu sàn chưa có sản phẩm nào và người dùng không lọc thì lấy hết danh mục hiện có
        if (empty($danhSach) && !$coBoLocKhac) {
            return $this->layTatCa();
        }
        return $danhSach;
    }

    /**
     * Kiểm tra xem tên danh mục đã tồn tại chưa (so sánh không phân biệt hoa/thường, loại trừ khoảng trắng thừa)
     * Trả về bản ghi danh mục nếu trùng, null nếu chưa có
     */
    public function kiemTraTonTai($tenDanhMuc, $loaiTruId = 0) {
        $tenChuan = mb_strtolower(trim(preg_replace('/\s+/u', ' ', $tenDanhMuc ?? '')), 'UTF-8');
        if (empty($tenChuan)) return null;

        $cauLenh = "SELECT * FROM danh_muc 
                    WHERE LOWER(TRIM(ten_danh_muc)) = ? 
                      AND ma_danh_muc != ? 
                    LIMIT 1";
        $stmt = mysqli_prepare($this->db, $cauLenh);
        if (!$stmt) return null;

        $loaiTruId = (int)$loaiTruId;
        mysqli_stmt_bind_param($stmt, "si", $tenChuan, $loaiTruId);
        mysqli_stmt_execute($stmt);
        $res = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($res) ?: null;
    }

    /**
     * Thêm mới danh mục hoặc lấy ID nếu đã tồn tại (không phân biệt hoa/thường)
     * Dùng khi nông dân tự thêm danh mục nông sản mới từ form sản phẩm
     */
    public function layHoacThemMoi($tenDanhMuc) {
        $tenDanhMuc = trim(preg_replace('/\s+/u', ' ', $tenDanhMuc ?? ''));
        if (empty($tenDanhMuc)) return 0;

        // 1. Kiểm tra xem đã có danh mục nào trùng tên chưa
        $daTonTai = $this->kiemTraTonTai($tenDanhMuc);
        if ($daTonTai) {
            return (int)$daTonTai['ma_danh_muc'];
        }

        // 2. Viết hoa chữ cái đầu cho chuẩn mực thẩm mỹ
        $tenChuanHoa = mb_strtoupper(mb_substr($tenDanhMuc, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($tenDanhMuc, 1, null, 'UTF-8');

        // 3. Chưa có -> Thêm mới vào CSDL an toàn với try/catch
        try {
            $cauLenhInsert = "INSERT INTO danh_muc (ten_danh_muc) VALUES (?)";
            $stmtInsert = mysqli_prepare($this->db, $cauLenhInsert);
            mysqli_stmt_bind_param($stmtInsert, "s", $tenChuanHoa);
            if (mysqli_stmt_execute($stmtInsert)) {
                return (int)mysqli_insert_id($this->db);
            }
        } catch (mysqli_sql_exception $e) {
            // Nếu có xung đột đồng thời (race condition), truy vấn lại để lấy ID đã có
            $lai = $this->kiemTraTonTai($tenDanhMuc);
            if ($lai) return (int)$lai['ma_danh_muc'];
        } catch (\Throwable $e) {
            return 0;
        }

        return 0;
    }

    /**
     * Tìm danh mục theo mã ID
     */
    public function timTheoMa($maDanhMuc) {
        $cauLenh = "SELECT * FROM danh_muc WHERE ma_danh_muc = ? LIMIT 1";
        $stmt = mysqli_prepare($this->db, $cauLenh);
        mysqli_stmt_bind_param($stmt, "i", $maDanhMuc);
        mysqli_stmt_execute($stmt);
        $ketQua = mysqli_stmt_get_result($stmt);
        return mysqli_fetch_assoc($ketQua);
    }

    /**
     * Thêm mới danh mục có kiểm tra trùng lặp và bắt lỗi an toàn (Dùng cho Quản trị viên)
     */
    public function them($tenDanhMuc) {
        $tenDanhMuc = trim(preg_replace('/\s+/u', ' ', $tenDanhMuc ?? ''));
        if (empty($tenDanhMuc)) {
            return [
                'thanh_cong' => false,
                'ma_loi' => 'RONG',
                'thong_bao' => 'Vui lòng nhập tên danh mục nông sản.'
            ];
        }

        if (mb_strlen($tenDanhMuc, 'UTF-8') > 100) {
            return [
                'thanh_cong' => false,
                'ma_loi' => 'QUA_DAI',
                'thong_bao' => 'Tên danh mục không được vượt quá 100 ký tự.'
            ];
        }

        // Kiểm tra xem tên danh mục đã có sẵn chưa
        $daTonTai = $this->kiemTraTonTai($tenDanhMuc);
        if ($daTonTai) {
            return [
                'thanh_cong' => false,
                'ma_loi' => 'TRUNG_TEN',
                'danh_muc' => $daTonTai,
                'thong_bao' => "Danh mục '{$daTonTai['ten_danh_muc']}' đã tồn tại trong hệ thống, không thể thêm trùng."
            ];
        }

        // Viết hoa chữ cái đầu
        $tenChuanHoa = mb_strtoupper(mb_substr($tenDanhMuc, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($tenDanhMuc, 1, null, 'UTF-8');

        try {
            $cauLenh = "INSERT INTO danh_muc (ten_danh_muc) VALUES (?)";
            $stmt = mysqli_prepare($this->db, $cauLenh);
            mysqli_stmt_bind_param($stmt, "s", $tenChuanHoa);
            if (mysqli_stmt_execute($stmt)) {
                return [
                    'thanh_cong' => true,
                    'id' => (int)mysqli_insert_id($this->db),
                    'ten' => $tenChuanHoa,
                    'thong_bao' => "Đã thêm danh mục '{$tenChuanHoa}' thành công."
                ];
            }
        } catch (mysqli_sql_exception $e) {
            return [
                'thanh_cong' => false,
                'ma_loi' => 'TRUNG_TEN',
                'thong_bao' => "Danh mục '{$tenChuanHoa}' đã tồn tại trong hệ thống."
            ];
        } catch (\Throwable $e) {
            return [
                'thanh_cong' => false,
                'ma_loi' => 'LOI_CSDL',
                'thong_bao' => 'Có lỗi xảy ra khi lưu danh mục, vui lòng thử lại sau.'
            ];
        }

        return [
            'thanh_cong' => false,
            'thong_bao' => 'Không thể thêm danh mục.'
        ];
    }

    /**
     * Sửa tên danh mục có kiểm tra trùng lặp
     */
    public function sua($maDanhMuc, $tenDanhMuc) {
        $maDanhMuc = (int)$maDanhMuc;
        $tenDanhMuc = trim(preg_replace('/\s+/u', ' ', $tenDanhMuc ?? ''));
        if (empty($tenDanhMuc) || $maDanhMuc <= 0) {
            return ['thanh_cong' => false, 'thong_bao' => 'Tên danh mục không hợp lệ.'];
        }

        $daTonTai = $this->kiemTraTonTai($tenDanhMuc, $maDanhMuc);
        if ($daTonTai) {
            return [
                'thanh_cong' => false,
                'thong_bao' => "Danh mục '{$daTonTai['ten_danh_muc']}' đã tồn tại trong hệ thống."
            ];
        }

        $tenChuanHoa = mb_strtoupper(mb_substr($tenDanhMuc, 0, 1, 'UTF-8'), 'UTF-8') . mb_substr($tenDanhMuc, 1, null, 'UTF-8');
        try {
            $cauLenh = "UPDATE danh_muc SET ten_danh_muc = ? WHERE ma_danh_muc = ?";
            $stmt = mysqli_prepare($this->db, $cauLenh);
            mysqli_stmt_bind_param($stmt, "si", $tenChuanHoa, $maDanhMuc);
            if (mysqli_stmt_execute($stmt)) {
                return ['thanh_cong' => true, 'thong_bao' => 'Cập nhật danh mục thành công.'];
            }
        } catch (\Throwable $e) {
            return ['thanh_cong' => false, 'thong_bao' => 'Tên danh mục có thể đã bị trùng lặp.'];
        }
        return ['thanh_cong' => false, 'thong_bao' => 'Không thể cập nhật danh mục.'];
    }

    /**
     * Xóa danh mục (Kiểm tra nếu có sản phẩm hoặc tin nhu cầu thì không cho xóa để tránh lỗi khóa ngoại)
     */
    public function xoa($maDanhMuc) {
        $maDanhMuc = (int)$maDanhMuc;
        if ($maDanhMuc <= 0) {
            return ['thanh_cong' => false, 'thong_bao' => 'Mã danh mục không hợp lệ.'];
        }

        // Kiểm tra xem có sản phẩm (kể cả đã ẩn) thuộc danh mục này không
        $checkSp = mysqli_prepare($this->db, "SELECT COUNT(*) as dem FROM san_pham WHERE ma_danh_muc = ?");
        mysqli_stmt_bind_param($checkSp, "i", $maDanhMuc);
        mysqli_stmt_execute($checkSp);
        $rowSp = mysqli_fetch_assoc(mysqli_stmt_get_result($checkSp));
        if ((int)($rowSp['dem'] ?? 0) > 0) {
            return ['thanh_cong' => false, 'thong_bao' => 'Không thể xóa vì đang có sản phẩm thuộc danh mục này.'];
        }

        // Kiểm tra xem có tin nhu cầu thu mua thuộc danh mục này không
        $checkNc = mysqli_prepare($this->db, "SELECT COUNT(*) as dem FROM nhu_cau WHERE ma_danh_muc = ?");
        mysqli_stmt_bind_param($checkNc, "i", $maDanhMuc);
        mysqli_stmt_execute($checkNc);
        $rowNc = mysqli_fetch_assoc(mysqli_stmt_get_result($checkNc));
        if ((int)($rowNc['dem'] ?? 0) > 0) {
            return ['thanh_cong' => false, 'thong_bao' => 'Không thể xóa vì đang có ' . (int)$rowNc['dem'] . ' tin nhu cầu thu mua thuộc danh mục này.'];
        }

        try {
            $cauLenh = "DELETE FROM danh_muc WHERE ma_danh_muc = ?";
            $stmt = mysqli_prepare($this->db, $cauLenh);
            mysqli_stmt_bind_param($stmt, "i", $maDanhMuc);
            if (mysqli_stmt_execute($stmt) && mysqli_stmt_affected_rows($stmt) > 0) {
                return ['thanh_cong' => true, 'thong_bao' => 'Đã xóa danh mục thành công.'];
            }
        } catch (mysqli_sql_exception $e) {
            return ['thanh_cong' => false, 'thong_bao' => 'Không thể xóa danh mục vì đang được sử dụng ở dữ liệu khác.'];
        } catch (\Throwable $e) {
            return ['thanh_cong' => false, 'thong_bao' => 'Lỗi hệ thống khi xóa danh mục.'];
        }
        return ['thanh_cong' => false, 'thong_bao' => 'Không tìm thấy danh mục cần xóa.'];
    }
}
