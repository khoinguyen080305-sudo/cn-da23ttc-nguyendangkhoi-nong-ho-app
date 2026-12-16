<div align="center">

  <img src="[assets/images/logo_icon.svg](https://github.com/khoinguyen080305-sudo/cn-da23ttc-nguyendangkhoi-nong-ho-app/issues/1#issue-7041244561)" alt="THÔNG VỤ Logo" width="88" />

  <h1>THÔNG VỤ</h1>

  <p>
    Ứng dụng hỗ trợ nông hộ tiếp cận thị trường và tiêu thụ nông sản theo mùa vụ — kết nối 1–1 với người mua và tự động trừ kho khi chốt đơn.
  </p>

  <p>
    <img src="https://img.shields.io/badge/PHP-8.4%2B-777BB4?style=flat&logo=php&logoColor=white" alt="PHP 8.4+" />
    <img src="https://img.shields.io/badge/MySQL-InnoDB%206%20B%E1%BA%A3ng-4479A1?style=flat&logo=mysql&logoColor=white" alt="MySQL InnoDB" />
    <img src="https://img.shields.io/badge/UI-Bootstrap%205.3-7952B3?style=flat&logo=bootstrap&logoColor=white" alt="Bootstrap 5.3" />
    <img src="https://img.shields.io/badge/Architecture-MVC%20Thu%E1%BA%A7n-15803d?style=flat" alt="MVC Thuần" />
    <img src="https://img.shields.io/badge/Smart%20Matching-5%20Ti%C3%AAu%20Ch%C3%AD-f59e0b?style=flat" alt="Smart Matching" />
  </p>

  <p>
    <a href="#-thông-tin-đồ-án">Thông tin đồ án</a> ·
    <a href="#-hướng-dẫn-cài-đặt--chạy-dự-án">Hướng dẫn cài đặt</a> ·
    <a href="#-danh-sách-tài-khoản-mẫu-để-test-ngay-nông-hộ--người-mua">Tài khoản test</a> ·
    <a href="#-cấu-trúc-thư-mục-mã-nguồn-mvc">Cấu trúc MVC</a>
  </p>

  <br />

  <a href="#-hướng-dẫn-cài-đặt--chạy-dự-án">
    <img src="[assets/images/readme_banner.png](https://github.com/khoinguyen080305-sudo/cn-da23ttc-nguyendangkhoi-nong-ho-app/issues/2#issue-7041256437)" alt="THÔNG VỤ - Kết nối trực tiếp nông hộ và người mua" width="100%" />
  </a>

</div>

---

## 📌 THÔNG TIN ĐỒ ÁN

- **Tên đề tài:** Xây dựng ứng dụng hỗ trợ nông hộ tiếp cận thị trường và tiêu thụ sản phẩm
- **Sinh viên thực hiện:** NGUYỄN ĐĂNG KHÔI
- **Mã số sinh viên:** 110123117
- **Lớp:** DA23TTC
- **Trường:** Trường Kỹ thuật & Công nghệ – Đại học Trà Vinh
- **Công nghệ nền tảng:** PHP 8.4.27 thuần theo mô hình kiến trúc MVC, CSDL MariaDB / MySQL, Bootstrap 5.3, JavaScript.

---

## 🚀 HƯỚNG DẪN CÀI ĐẶT & CHẠY DỰ ÁN

Bạn chỉ cần thực hiện đúng **4 bước đơn giản** dưới đây là có thể chạy ngay ứng dụng trên máy tính của mình:

### Bước 1: Chuẩn bị phần mềm & Đặt mã nguồn

1. Cài đặt phần mềm **XAMPP** (hỗ trợ PHP 7.4 hoặc PHP 8.x).
2. Sao chép (copy) toàn bộ thư mục `nongho-app` đặt vào thư mục `htdocs` của XAMPP:
   - Nếu cài XAMPP ở ổ `C`: đường dẫn là `C:\xampp\htdocs\nongho-app`
   - Nếu cài XAMPP ở ổ `D`: đường dẫn là `D:\xampp\htdocs\nongho-app`

### Bước 2: Khởi động máy chủ XAMPP

1. Mở ứng dụng **XAMPP Control Panel**.
2. Nhấn nút **Start** tại dòng **Apache**.
3. Nhấn nút **Start** tại dòng **MySQL**.  
   _(Đảm bảo cả 2 dịch vụ đều chuyển sang **màu xanh lá cây**)._

### Bước 3: Tạo Cơ Sở Dữ Liệu & Nạp dữ liệu mẫu

1. Mở trình duyệt web (Chrome, Cốc Cốc, Edge), truy cập địa chỉ:  
   👉 **`http://localhost/phpmyadmin/`**
2. Nhấp vào mục **Databases** (hoặc _Cơ sở dữ liệu_):
   - Nhập tên CSDL: **`nong_ho_db`**
   - Bảng mã (Collation): chọn **`utf8mb4_unicode_ci`**
   - Bấm nút **Create** (Tạo).
3. Nhấp chọn cơ sở dữ liệu `nong_ho_db` vừa tạo ở thanh danh sách bên trái.
4. Nhấn vào thẻ **Import** (Nhập) ở menu phía trên.
5. Tại mục chọn tệp, bấm **Choose File** (hoặc _Chọn tệp_) và chọn đến file:  
   👉 **`nongho-app/database/nong_ho_db.sql`**
6. Cuộn xuống dưới cùng và bấm nút **Import** (Nhập). Chờ 3 giây để hệ thống nạp toàn bộ cấu trúc 6 bảng và dữ liệu mẫu.

### Bước 4: Mở ứng dụng trên trình duyệt

Mở tab mới trên trình duyệt và truy cập:  
👉 **`http://localhost/nongho-app/`**

> **Lưu ý cấu hình kết nối:** Mặc định tệp `config.php` đã cấu hình sẵn cho XAMPP (`root`, mật khẩu trống `""`, CSDL `nong_ho_db`). Nếu MySQL trên máy bạn có đặt mật khẩu riêng, hãy mở file `config.php` để điền mật khẩu tương ứng.

---

## 📁 CẤU TRÚC THƯ MỤC MÃ NGUỒN MVC

```
nongho-app/
├── index.php                      # Bộ điều phối trung tâm (Router tiếp nhận và chuyển tiếp mọi trang)
├── config.php                     # Cấu hình kết nối CSDL, CSRF, hằng số và các hàm tiện ích dùng chung
│
├── models/                        # TẦNG DỮ LIỆU & NGHIỆP VỤ (MODEL)
│   ├── NguoiDung.php              # Xử lý tài khoản, đăng ký, đăng nhập, phân quyền, cấp mật khẩu tạm
│   ├── DanhMuc.php                # Xử lý danh mục nông sản, cơ chế chống trùng lặp
│   ├── SanPham.php                # Xử lý nông sản, bộ lọc sàn, kho hàng, trừ kho
│   ├── DonHang.php                # Quản lý đơn hàng 3 bước, thông báo chuông, thống kê KPI
│   └── NhuCau.php                 # Quản lý tin thu mua, thuật toán ghép nối % (Smart Matching)
│
├── controllers/                   # TẦNG ĐIỀU KHIỂN (CONTROLLER)
│   ├── CongKhaiController.php     # Điều khiển sàn nông sản, xem chi tiết, đăng ký, đăng nhập, đổi MK tạm
│   ├── NguoiMuaController.php     # Điều khiển giỏ hàng, gửi đơn, tin nhu cầu thu mua, hồ sơ người mua
│   ├── NongHoController.php       # Điều khiển kho nông sản, form đăng bán (dọn ảnh cũ), ghép nối %, hồ sơ
│   ├── DonHangController.php      # Điều khiển quy trình đơn hàng 3 bước, báo giá lại, chốt đơn, hoàn thành
│   └── AdminController.php        # Điều khiển duyệt nông hộ, cấp MK tạm, đổi SĐT, quản lý danh mục
│
├── views/                         # TẦNG GIAO DIỆN (VIEW)
│   ├── layouts/                   # Header tinh gọn, Footer hotline gọi 1-chạm, Mobile dock
│   ├── auth/                      # Màn hình đăng nhập, đăng ký bằng SĐT, đổi mật khẩu tạm
│   ├── public/                    # Sàn nông sản trang chủ, chi tiết sản phẩm
│   ├── don_hang/                  # Quản lý đơn hàng 3 tab (Chờ báo giá, Đã chốt, Lịch sử)
│   ├── nong_ho/                   # Bảng kho nông sản, form đăng bán, tab ghép nối %, báo cáo doanh thu
│   ├── nguoi_mua/                 # Giỏ hàng thu mua, danh sách tin gom hàng, báo cáo chi tiêu
│   └── admin/                     # Bảng quản trị: duyệt nông hộ, cấp mật khẩu tạm, SĐT gọi 1-chạm
│
├── database/                      # CƠ SỞ DỮ LIỆU
│   └── nong_ho_db.sql             # File xuất CSDL chuẩn 6 bảng InnoDB kèm sẵn dữ liệu mẫu
│
├── assets/                        # TÀI NGUYÊN TĨNH
│   ├── css/                       # style.css, lucian-theme-toggle.css, lucian-mobile-nav.css, ...
│   ├── js/                        # app.js, theme-toggle.js, lucian-mobile-nav.js, lucian-liquid-button.js
│   └── images/products/           # Nơi lưu trữ ảnh nông sản đã được nén tự động
│
├── phan_tich_du_an.md             # TÀI LIỆU PHÂN TÍCH CHI TIẾT (Use Case 3 tác nhân, Class Diagram)
├── so_do_he_thong.html            # SƠ ĐỒ HỆ THỐNG TRỰC QUAN (SVG chuẩn UML 2.5)
└── README.md                      # TÀI LIỆU HƯỚNG DẪN CÀI ĐẶT & SỬ DỤNG (FILE NÀY)
```

---

## 🛠️ XỬ LÝ SỰ CỐ THƯỜNG GẶP

1. **Lỗi không bật được Apache trong XAMPP (trùng cổng 80):**
   - Trong XAMPP Control Panel, tại dòng Apache bấm nút **Config** → chọn `httpd.conf`.
   - Tìm dòng `Listen 80` đổi thành `Listen 8080`, lưu lại và bấm **Start** lại.
   - Khi đó, truy cập web qua đường dẫn: `http://localhost:8080/nongho-app/`.
2. **Lỗi "Không thể kết nối cơ sở dữ liệu...":**
   - Kiểm tra nút **MySQL** trong XAMPP đã bấm Start sang màu xanh chưa.
   - Mở file `config.php` kiểm tra lại: database phải tên là `nong_ho_db`, username là `root`, nếu máy tính của bạn có đặt mật khẩu MySQL thì điền vào `$mat_khau`.
3. **Lỗi hiển thị dấu tiếng Việt:**
   - Đảm bảo khi tạo database `nong_ho_db` trong phpMyAdmin đã chọn bảng mã Collation là **`utf8mb4_unicode_ci`** trước khi bấm Import file SQL.

---

Chúc bạn có trải nghiệm tuyệt vời khi khám phá và kiểm thử dự án!
