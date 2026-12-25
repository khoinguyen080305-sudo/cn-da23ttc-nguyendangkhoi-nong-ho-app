# TÀI LIỆU PHÂN TÍCH HỆ THỐNG NÔNG HỘ APP (THÔNG VỤ)

> **Đề tài:** Nền tảng web kết nối trực tiếp Nông Hộ & Tiêu thụ Nông sản mùa vụ  
> **Người thực hiện:** Sinh viên Nguyễn Đăng Khôi (MSSV: 110123117)  
> _Tài liệu tóm tắt kiến trúc, luồng nghiệp vụ và cơ sở dữ liệu được trình bày dễ hiểu, thực tế và bám sát đời sống bà con nông dân._

---

cài node.js : node -v
xem: node --version
chạy: npx localtunnel --port 8083

## 🌾 1. VÌ SAO EM LÀM DỰ ÁN NÀY? (NỖI ĐAU THỰC TẾ)

Là một người con miền Tây, em thường xuyên chứng kiến cảnh bà con nông dân quê mình:

1. **Bị ép giá qua nhiều tầng cò lái:** Nông sản thu hoạch rộ phải qua 3 – 4 tầng trung gian (cò vườn, vựa nhỏ, vựa lớn, chợ đầu mối). Đến tay người tiêu dùng thì giá đắt đỏ, nhưng tiền vào túi người trồng lại chẳng được bao nhiêu.
2. **Nghịch lý "Được mùa mất giá":** Đến ngày cắt trái mà không có thương lái đến hỏi mua, nông sản chín rụng đầy vườn, bà con đành cắn răng bán tống bán tháo hoặc đổ bỏ.
3. **Thương lái cũng gặp khó khăn:** Muốn đi gom hàng tận gốc để có giá tốt và trái cây tươi ngon, nhưng không biết vườn nào đang có hàng sẵn, vườn nào 3 – 5 ngày nữa mới chín để chuẩn bị xe tải xuống chở.

👉 **Mục tiêu của dự án:** Em xây dựng **Nông Hộ App (Thông Vụ)** để làm chiếc cầu nối trực tuyến đơn giản nhất giữa **Nhà vườn** và **Người mua sỉ (Thương lái)**:

- Nông dân tự đăng bán nông sản của mình lên mạng, chủ động tìm đầu ra.
- Cho phép chào bán nông sản ngay từ khi còn ở trên cây (_Sắp thu hoạch_), đếm ngược ngày cắt để thương lái đặt cọc giữ chỗ trước.
- Hỗ trợ thương lượng giá cả linh hoạt như ngoài đời thực.
- Thiết kế giao diện thân thiện tối đa với người lớn tuổi: chữ to, nút bấm lớn, bấm vào số điện thoại là gọi ngay, không dùng email phức tạp.

---

## 👥 2. HỆ THỐNG GỒM CÓ NHỮNG AI? (3 VAI TRÒ CHÍNH)

Hệ thống dùng **Số điện thoại (10 chữ số)** làm tài khoản đăng nhập duy nhất (bà con nông dân không cần phải nhớ email hay mật khẩu rườm rà).

| Vai trò                       | Họ là ai ngoài đời?                             | Họ làm gì trên trang web?                                                                                                                                                                                                                                                                                                                                                      |
| :---------------------------- | :---------------------------------------------- | :----------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------------- |
| **👨‍🌾 Nông Hộ (Nhà Vườn)**     | Bà con nông dân, chủ vườn, hợp tác xã           | - Đăng ký tài khoản (chờ Admin xác minh tránh tài khoản ảo).<br>- Đăng bán nông sản: nhập sản lượng trong kho, chọn ngày thu hoạch, giá niêm yết.<br>- Tiếp nhận đơn đặt mua, thương lượng giá hoặc chốt đơn trừ kho.<br>- Xem gợi ý ghép nối % thông minh để biết người mua nào đang cần gom đúng loại quả vườn mình có.<br>- Xem báo cáo doanh thu và đơn hàng cần làm ngay. |
| **🛒 Người Mua (Thương Lái)** | Chủ vựa, thương lái gom hàng, cửa hàng nông sản | - Xem sàn nông sản, tìm kiếm theo tên quả, lọc theo danh mục hoặc theo tỉnh.<br>- **Vai trò duy nhất có Giỏ Hàng** để gom nhiều món cùng lúc.<br>- Đặt đơn và đề xuất mức giá mong muốn (thương lượng giá).<br>- Đăng tin nhu cầu thu mua để các nhà vườn thấy và chủ động liên hệ.<br>- Xem báo cáo chi tiêu và số tiền được nhà vườn giảm giá.                               |
| **⚙️ Quản Trị Viên (Admin)**  | Ban quản trị hệ thống                           | - Xác minh và duyệt hồ sơ nhà vườn mới (gọi điện thoại kiểm tra 1-chạm).<br>- Cấp lại mật khẩu tạm nhanh trong 30 giây khi bà con bị quên.<br>- Khóa tài khoản có hành vi gian lận; quản lý danh mục nông sản.                                                                                                                                                                 |

---

## 💡 7 ĐIỂM ĐẶC SẮC NHẤT DO EM TỰ THIẾT KẾ VÀ CÀI ĐẶT

### 1. Tách riêng "Số lượng trong kho" và "Đơn vị tính giá bán"

- **Thực tế:** Nông dân thu hoạch được **3 tấn** bưởi, nhưng khi bán thì tính giá theo **45.000 đ / kg**; hoặc dừa xiêm có sẵn **500 quả** trong kho nhưng bán theo giá **110.000 đ / chục**.
- **Giải pháp của em:** Tách biệt 2 trường dữ liệu riêng biệt:
  - Một ô nhập số lượng tồn kho (kèm đơn vị kho: _tấn, tạ, kg, chục, thùng, buồng..._).
  - Một ô nhập giá tiền niêm yết (kèm đơn vị giá: _đ/kg, đ/chục, đ/tấn..._).
  - Có tùy chọn _"Giá liên hệ"_ nếu nhà vườn muốn thương lượng trực tiếp chứ không niêm yết giá cứng.

### 2. Quản lý mùa vụ & Đếm ngược ngày thu hoạch

Mỗi món nông sản đăng lên sàn có 3 trạng thái rõ ràng:

- 🟢 **Còn hàng:** Hàng đã hái sẵn trong kho, thương lái có thể điều xe đến chở ngay.
- 🟡 **Sắp thu hoạch:** Nông sản còn trên cây/ngoài ruộng. Nông hộ chọn ngày dự kiến cắt (ví dụ: ngày 28 tới). Ngoài trang chủ sẽ hiện huy hiệu đếm ngược: _"Còn 5 ngày nữa thu hoạch"_, giúp thương lái đặt mua giữ chỗ trước, giải quyết tận gốc cảnh bị ép giá sát ngày cắt.
- ⚪ **Tạm hết hàng:** Vườn đang dưỡng cây chờ vụ sau.

### 3. Đăng bán thông minh: Gợi ý đổi chữ mờ & Tự nén ảnh nhẹ máy

- **Đổi gợi ý theo danh mục:** Khi nông dân chọn danh mục _Trái cây_, ô nhập tên tự hiện chữ mờ: `Ví dụ: Xoài cát, Bưởi Da Xanh...`. Chuyển sang _Rau củ_, chữ mờ tự đổi thành: `Ví dụ: Cà chua beef, Xà lách xoong...`. Nông dân nhìn vào là biết ngay cần gõ gì.
- **Thêm danh mục chống trùng:** Nông dân muốn thêm danh mục mới chỉ cần bấm `+ Thêm danh mục mới...`. Hệ thống tự kiểm tra chữ không dấu, nếu gõ trùng danh mục đã có sẵn thì báo ngay để tránh làm rác cơ sở dữ liệu.
- **Tự động nén ảnh trên trình duyệt (Canvas WebP):** Ảnh bà con chụp bằng điện thoại thường nặng 5 – 10 MB. Hệ thống tự động co nhỏ về dưới 300 KB ngay trên máy trước khi tải lên, giúp đăng bài trong chớp mắt và tiết kiệm dung lượng 4G.

### 4. Kho hàng tự động: Ẩn món nào là món đó tự chìm xuống đáy

- Khi nông dân muốn tạm ngưng bán một món, chỉ cần bấm nút **"Ẩn"**.
- Món hàng đó sẽ **tự động chìm xuống cuối danh sách**, nhường vị trí trên cùng cho các mặt hàng đang bán. Khi có hàng lại chỉ cần bấm **"Hiện"** là nông sản tự nổi lên lại bình thường. Không cần xóa món hàng để giữ lại lịch sử đơn hàng cũ.

### 5. Quy trình giao dịch 3 bước: Mặc cả giá & Trừ kho tự động

Không giống như mua hàng tiêu dùng bấm nút mua là xong, buôn bán sỉ nông sản bắt buộc phải qua thương lượng:

```
[BƯỚC 1: CHỜ BÁO GIÁ]
- Người mua gửi đơn: Đặt 2 chục dừa, đề xuất giá 110.000 đ/chục (giá niêm yết là 120.000 đ).
- Nông hộ nhận đơn: Có thể đồng ý bán luôn, hoặc báo lại giá khác, hoặc bớt thêm tiền cho khách.

[BƯỚC 2: ĐÃ CHỐT & TRỪ KHO]
- Hai bên thống nhất mức giá cuối cùng.
- Nông hộ bấm "Chốt Đơn" -> Hệ thống kích hoạt Database Transaction tự động trừ đúng số lượng trong kho.
- Cả hai bên bấm nút gọi điện thoại trực tiếp để hẹn giờ xe đến chở hàng và thanh toán tiền mặt/chuyển khoản.

[BƯỚC 3: HOÀN THÀNH / LỊCH SỬ]
- Giao nhận hàng xong, nông hộ bấm "Hoàn tất".
- Đơn hàng chuyển vào tab Lịch sử và cộng doanh thu vào hồ sơ nhà vườn.
```

### 6. Cách tính giá và hiển thị giao dịch minh bạch (Không gây hiểu lầm)

- **Công thức:** `= (Số lượng × Đơn giá thương lượng) - Tiền nông hộ giảm (nếu có) = Thành tiền cuối`.
- **Trình bày trực quan trên thẻ đơn hàng:**
  > **Số lượng:** **2 chục** | **Đơn giá:** **110.000 đ**/chục | **Nông hộ giảm:** **-20.000 đ** | **Thành tiền:** **200.000 đ**
- Phép tính rõ ràng từng bước, loại bỏ hoàn toàn chữ "tiết kiệm so với giá niêm yết" gây khó hiểu trước đây.

### 7. Thuật toán Ghép nối cung - cầu Smart Matching (%)

Khi người mua đăng tin cần gom hàng (ví dụ: _Cần 1.5 tấn Bưởi Da Xanh tại Vĩnh Long, giá trần 50.000 đ/kg_), hệ thống tự động so khớp với kho của các nhà vườn theo thang điểm 100%:

1. **Điều kiện tiên quyết (Bắt buộc):** Cùng danh mục nông sản VÀ Khớp đúng tên loại nông sản (`khop_ten_nong_san`). Nếu khác loại $\rightarrow$ **0% (Bỏ qua ngay)**. Nếu đúng loại $\rightarrow$ **Cộng 40 điểm nền tảng**.
2. **Khả năng cung ứng tồn kho (Tối đa 30 điểm):** Quy đổi về cùng đơn vị. Kho có đủ hoặc thừa hàng $\rightarrow$ **+30 điểm**. Thiếu hàng $\rightarrow$ Cộng điểm theo tỷ lệ `(Kho / Nhu cầu) * 30`.
3. **Tương thích mức giá (Tối đa 15 điểm):**
   - Giá vườn $\le$ Giá trần khách tìm: **+15 điểm**.
   - Giá vườn cao hơn nhẹ $\le 15\%$: **+5 điểm** (vẫn tiềm năng thương lượng).
   - Giá vườn cao hơn từ $15\% - 30\%$: **+0 điểm**.
   - Giá vườn đắt hơn trên $30\%$ (như vườn bán 21k mà khách tìm 15k): **Phạt trừ 15 điểm** để hạ tỷ lệ matching xuống mức hợp lý, tránh báo ảo điểm cao.
4. **Cùng tỉnh thành (Tối đa 10 điểm):** Cùng tỉnh giúp xe tải gom hàng gần, giảm chi phí vận chuyển $\rightarrow$ **+10 điểm**.
5. **Kịp mùa vụ (Tối đa 5 điểm):** Sẵn hàng hoặc ngày thu hoạch trước hạn cần hàng của khách $\rightarrow$ **+5 điểm**.

---

## 📊 3. BỘ CHỈ SỐ KPI HỒ SƠ CHUẨN XÁC (KHÔNG MÂU THUẪN ĐƠN VỊ)

Trước đây hệ thống từng mắc lỗi lấy quả dừa, thùng thanh long cộng chung với kg bưởi rồi ép đổi ra "tấn". Em đã tái cấu trúc lại toàn bộ 4 thẻ KPI của 2 bên cực kỳ khoa học và thực tế:

### Phân hệ Nông Hộ:

1. **Doanh thu:** Tổng tiền bán hàng thực tế đã thu về từ các đơn thành công.
2. **Đơn thành công:** Số lượng đơn hàng đã giao dịch xong xuôi.
3. **Đang xử lý:** Số lượng đơn hàng mới khách vừa gửi đang chờ nông hộ phản hồi báo giá hoặc chốt đơn (giúp nông dân biết ngay việc cần làm hôm nay).
4. **Nông sản:** Số loại mặt hàng hiện đang mở bán trên sàn.

### Phân hệ Người Mua:

1. **Tổng chi tiêu:** Số tiền đã thanh toán cho các đơn hàng hoàn tất.
2. **Ưu đãi giảm giá:** Tổng số tiền được các nhà vườn bớt cho qua thương lượng.
3. **Đơn thành công:** Số lượng đơn hàng đã mua hàng thành công.
4. **Đang trao đổi:** Số lượng đơn đặt mua đã gửi đi nhưng đang chờ nhà vườn phản hồi.

---

## 🎯 4. SƠ ĐỒ USE CASE HỆ THỐNG (CHUẨN VISUAL PARADIGM GIẢNG ĐƯỜNG)

### 4.1. Sơ đồ trực quan hệ thống (Use Case Diagram)

> _Sơ đồ được thiết kế theo đúng tiêu chuẩn công cụ **Visual Paradigm** giảng dạy trên lớp: Khung System Boundary chữ nhật màu xanh biển (`#87CEEB`) bao bọc các Use Case hình bầu dục, Tác nhân (Actor) phân bổ trực quan hai bên, các đường kết nối với tác nhân là **đường thẳng trơn (không có mũi tên)**, thể hiện rõ ràng các mối quan hệ nghiệp vụ đặc thù gồm `<<include>>` (Bắt buộc) và `<<extend>>` kèm điều kiện kích hoạt `[Extension Point]`._

```mermaid
flowchart LR
    %% Định nghĩa phong cách Visual Paradigm chuẩn học đường (Xanh #87CEEB, viền đen)
    classDef actorStyle fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef boundaryStyle fill:#EBF5FB,stroke:#000000,stroke-width:1.5px,color:#000000;
    classDef ucMain fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef ucSub fill:#BAE6FD,stroke:#000000,stroke-width:1.5px,stroke-dasharray: 4 3,color:#000000;

    %% TÁC NHÂN BÊN TRÁI
    subgraph TAC_NHAN_TRAI [" "]
        FARMER["👨‍🌾 Nông Hộ\n(Chủ Vườn)"]:::actorStyle
    end

    %% KHUNG BIÊN GIỚI HỆ THỐNG (SYSTEM BOUNDARY)
    subgraph HE_THONG ["HỆ THỐNG QUẢN LÝ NÔNG HỘ APP (THÔNG VỤ)"]
        direction TB

        %% Chức năng cơ sở dùng chung
        UC_DANGKY(["Đăng ký tài khoản (SĐT)"]):::ucMain
        UC_DANGNHAP(["Đăng nhập"]):::ucMain
        UC_XEMSAN(["Tra cứu & Xem sàn nông sản"]):::ucMain
        UC_XEMCT(["Xem chi tiết & Gọi điện"]):::ucMain

        %% Chức năng Nông Hộ
        UC_DANG_BAN(["Đăng bán nông sản"]):::ucMain
        UC_KT_DUYET(["Kiểm tra duyệt tài khoản"]):::ucSub
        UC_QUAN_LY_KHO(["Quản lý kho hàng (Ẩn/Hiện)"]):::ucMain
        UC_TIEP_NHAN_DON(["Tiếp nhận đơn mua"]):::ucMain
        UC_BAO_GIA_LAI(["Báo giá lại & Bớt tiền"]):::ucSub
        UC_CHOT_DON(["Chốt đơn hàng"]):::ucMain
        UC_TRU_KHO(["Tự động trừ số lượng tồn kho"]):::ucSub
        UC_XEM_MATCHING(["Xem gợi ý Smart Matching"]):::ucMain
        UC_TINH_DIEM(["Tính điểm % tương thích"]):::ucSub

        %% Chức năng Người Mua
        UC_GIO_HANG(["Quản lý giỏ hàng"]):::ucMain
        UC_DAT_MUA(["Gửi đơn đặt mua"]):::ucMain
        UC_MAC_CA(["Đề xuất giá thương lượng"]):::ucSub
        UC_DANG_NHU_CAU(["Đăng tin nhu cầu cần mua"]):::ucMain
        UC_THEO_DOI_DON(["Theo dõi đơn hàng (3 Tab)"]):::ucMain

        %% Chức năng Quản Trị Viên
        UC_DUYET_NONG_HO(["Duyệt hồ sơ Nông Hộ"]):::ucMain
        UC_CAP_MK(["Cấp mật khẩu tạm"]):::ucMain
        UC_QUAN_LY_DM(["Quản lý danh mục"]):::ucMain

        %% Quan hệ INCLUDE (Nét đứt có mũi tên tới ca phụ thuộc)
        UC_DANG_BAN -.->|"&lt;&lt;include&gt;&gt;"| UC_KT_DUYET
        UC_CHOT_DON -.->|"&lt;&lt;include&gt;&gt;"| UC_TRU_KHO
        UC_XEM_MATCHING -.->|"&lt;&lt;include&gt;&gt;"| UC_TINH_DIEM

        %% Quan hệ EXTEND (Có điều kiện mở rộng Extension Point)
        UC_BAO_GIA_LAI -.->|"[Giá / SL chưa khớp]<br>&lt;&lt;extend&gt;&gt;"| UC_TIEP_NHAN_DON
        UC_MAC_CA -.->|"[Cần mua số lượng lớn]<br>&lt;&lt;extend&gt;&gt;"| UC_DAT_MUA
    end

    %% TÁC NHÂN BÊN PHẢI
    subgraph TAC_NHAN_PHAI [" "]
        BUYER["🛒 Người Mua\n(Thương Lái)"]:::actorStyle
        ADMIN["⚙️ Quản Trị Viên\n(Admin)"]:::actorStyle
    end

    %% ĐƯỜNG NỐI TÁC NHÂN NÔNG HỘ (Đường thẳng trơn không mũi tên chuẩn Visual Paradigm)
    FARMER --- UC_DANGKY
    FARMER --- UC_DANGNHAP
    FARMER --- UC_XEMSAN
    FARMER --- UC_XEMCT
    FARMER --- UC_DANG_BAN
    FARMER --- UC_QUAN_LY_KHO
    FARMER --- UC_TIEP_NHAN_DON
    FARMER --- UC_CHOT_DON
    FARMER --- UC_XEM_MATCHING

    %% ĐƯỜNG NỐI TÁC NHÂN PHẢI (Đường thẳng trơn không mũi tên chuẩn Visual Paradigm)
    BUYER --- UC_DANGKY
    BUYER --- UC_DANGNHAP
    BUYER --- UC_XEMSAN
    BUYER --- UC_XEMCT
    BUYER --- UC_GIO_HANG
    BUYER --- UC_DAT_MUA
    BUYER --- UC_DANG_NHU_CAU
    BUYER --- UC_THEO_DOI_DON

    ADMIN --- UC_DANGNHAP
    ADMIN --- UC_DUYET_NONG_HO
    ADMIN --- UC_CAP_MK
    ADMIN --- UC_QUAN_LY_DM
```

---

### 4.2. Mã nguồn PlantUML tạo Sơ đồ Use Case chuẩn Visual Paradigm (Giống hình mẫu slide trên lớp)

> _Thầy cô hoặc sinh viên chỉ cần copy đoạn mã dưới đây dán vào trang web **PlantText.com** hoặc công cụ **Visual Paradigm** (chọn `Tools -> PlantUML`) sẽ sinh ra ngay sơ đồ màu xanh trời viền đen `#87CEEB` giống hệt 100% hình bài giảng trên lớp._

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam packageStyle rectangle
skinparam roundCorner 12
skinparam defaultFontName "Arial"

' ================= MÀU SẮC VISUAL PARADIGM CHUẨN LỚP HỌC =================
skinparam actor {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontStyle bold
    FontSize 13
}
skinparam usecase {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    ArrowColor #000000
    ArrowThickness 1
}
skinparam rectangle {
    BackgroundColor #EBF5FB
    BorderColor #000000
    BorderThickness 1.5
    FontColor #000000
    FontStyle bold
    FontSize 14
}

' ================= CÁC TÁC NHÂN (ACTORS) =================
left to right direction
actor "Nông Hộ\n(Chủ Vườn)" as Farmer
actor "Người Mua\n(Thương Lái)" as Buyer
actor "Quản Trị Viên\n(Admin)" as Admin

' ================= KHUNG HỆ THỐNG (SYSTEM BOUNDARY) =================
rectangle "Hệ thống Quản lý Nông Hộ App (Thông Vụ)" {
    ' Nhóm dùng chung
    usecase "Đăng ký tài khoản (SĐT)" as UC_DangKy
    usecase "Đăng nhập hệ thống" as UC_DangNhap
    usecase "Tra cứu & Xem sàn nông sản" as UC_XemSan
    usecase "Xem chi tiết & Gọi điện 1-chạm" as UC_ChiTiet

    ' Nhóm Nông Hộ
    usecase "Đăng bán nông sản mùa vụ" as UC_DangBan
    usecase "Kiểm tra duyệt tài khoản" as UC_KTDuyet
    usecase "Quản lý kho hàng (Ẩn/Hiện)" as UC_KhoHang
    usecase "Tiếp nhận đơn mua hàng" as UC_TiepNhanDon
    usecase "Báo giá lại & Bớt tiền" as UC_BaoGiaLai
    usecase "Xác nhận chốt đơn" as UC_ChotDon
    usecase "Tự động trừ tồn kho" as UC_TruKho
    usecase "Xem gợi ý Smart Matching" as UC_Matching
    usecase "Tính điểm tương thích %" as UC_TinhDiem

    ' Nhóm Người Mua
    usecase "Quản lý giỏ hàng thu mua" as UC_GioHang
    usecase "Gửi đơn đặt mua" as UC_DatMua
    usecase "Đề xuất giá thương lượng" as UC_ThuongLuong
    usecase "Đăng tin nhu cầu cần mua" as UC_DangNhuCau
    usecase "Theo dõi đơn qua 3 Tab" as UC_TheoDoiDon

    ' Nhóm Quản Trị Viên
    usecase "Duyệt hồ sơ Nông Hộ mới" as UC_DuyetNongHo
    usecase "Cấp lại mật khẩu tạm" as UC_CapMKTam
    usecase "Quản lý danh mục nông sản" as UC_QuanLyDM

    ' Quan hệ INCLUDE (Nét đứt có mũi tên đến ca phụ thuộc)
    UC_DangBan .> UC_KTDuyet : <<include>>
    UC_ChotDon .> UC_TruKho : <<include>>
    UC_Matching .> UC_TinhDiem : <<include>>

    ' Quan hệ EXTEND với Extension Point trong ngoặc vuông
    UC_BaoGiaLai .> UC_TiepNhanDon : <<extend>>\n[Giá/SL chưa khớp]
    UC_ThuongLuong .> UC_DatMua : <<extend>>\n[Cần mua sỉ số lượng lớn]
}

' ================= LIÊN KẾT TÁC NHÂN TỚI USE CASE =================
' Dùng đường nối thẳng 2 dấu gạch ngang (--) không mũi tên đúng chuẩn Visual Paradigm
Farmer -- UC_DangKy
Farmer -- UC_DangNhap
Farmer -- UC_XemSan
Farmer -- UC_ChiTiet
Farmer -- UC_DangBan
Farmer -- UC_KhoHang
Farmer -- UC_TiepNhanDon
Farmer -- UC_ChotDon
Farmer -- UC_Matching

Buyer -- UC_DangKy
Buyer -- UC_DangNhap
Buyer -- UC_XemSan
Buyer -- UC_ChiTiet
Buyer -- UC_GioHang
Buyer -- UC_DatMua
Buyer -- UC_DangNhuCau
Buyer -- UC_TheoDoiDon

Admin -- UC_DangNhap
Admin -- UC_DuyetNongHo
Admin -- UC_CapMKTam
Admin -- UC_QuanLyDM
@enduml
```

---

### 4.3. Prompt mẫu dán cho AI (ChatGPT / Claude / Gemini) tự tạo Sơ đồ Use Case chuẩn lớp học

> _Bạn chỉ cần copy nguyên văn đoạn prompt dưới đây dán vào ChatGPT hoặc bất kỳ AI nào. AI sẽ hiểu ngay lập tức và xuất ra mã PlantUML / sơ đồ chuẩn phong cách môn Phân tích Thiết kế Hệ thống trên lớp:_

```text
[PROMPT COPY DÁN CHO AI: VẼ SƠ ĐỒ USE CASE CHUẨN VISUAL PARADIGM GIẢNG ĐƯỜNG]

Bạn là giảng viên chuyên ngành Kỹ thuật Phần mềm (Software Engineering). Hãy thiết kế Sơ đồ Use Case (Use Case Diagram) cho đồ án "Hệ thống Quản lý Nông Hộ App" bằng mã nguồn PlantUML, tuân thủ chặt chẽ phong cách trực quan của phần mềm Visual Paradigm chuẩn học đường như sau:

1. Quy cách thẩm mỹ chuẩn Visual Paradigm:
   - Màu sắc chủ đạo: Khung hệ thống (System Boundary) nền màu xanh nhạt (#EBF5FB), viền đen (#000000).
   - Các Use Case (hình oval): Nền xanh biển chuẩn Visual Paradigm (#87CEEB), viền đen mảnh (#000000), chữ đen in thường rõ ràng.
   - Tác nhân (Actor): Hình người que màu xanh (#87CEEB), viền đen, tên tác nhân in đậm bên dưới.
   - Đường nối giữa Actor và Use Case: BẮT BUỘC dùng đường thẳng trơn không có mũi tên (sử dụng cú pháp: Actor -- UseCase), KHÔNG dùng mũi tên (-->).

2. Bố cục phân bổ 3 tác nhân chính (Không dùng tác nhân Khách vãng lai):
   - Bên trái: "Nông Hộ (Chủ Vườn)".
   - Bên phải: "Người Mua (Thương Lái)", "Quản Trị Viên (Admin)".
   - Toàn bộ các hình oval Use Case nằm trọn trong khung hình chữ nhật: "Hệ thống Quản lý Nông Hộ App (Thông Vụ)".

3. Ràng buộc quan hệ chuẩn UML:
   - Quan hệ <<include>> (Nét đứt có mũi tên):
     + "Đăng bán nông sản mùa vụ" ..> "Kiểm tra duyệt tài khoản" : <<include>>
     + "Xác nhận chốt đơn" ..> "Tự động trừ tồn kho" : <<include>>
     + "Xem gợi ý Smart Matching" ..> "Tính điểm tương thích %" : <<include>>
   - Quan hệ <<extend>> kèm điểm mở rộng Extension Point trong ngoặc vuông:
     + "Báo giá lại & Bớt tiền" ..> "Tiếp nhận đơn mua hàng" : <<extend>>\n[Giá/SL chưa khớp]
     + "Đề xuất giá thương lượng" ..> "Gửi đơn đặt mua" : <<extend>>\n[Cần mua sỉ số lượng lớn]

4. Yêu cầu đầu ra:
   - Xuất trọn vẹn khối mã PlantUML (bắt đầu bằng @startuml và kết thúc bằng @enduml) có đầy đủ thiết lập skinparam màu xanh #87CEEB viền đen #000000 để người dùng copy dán vào PlantText.com hoặc Visual Paradigm là xem được ngay.
   - Giải thích ngắn gọn ý nghĩa các quan hệ include và extend theo chuẩn học thuật.
```

---

## 🏛️ 5. SƠ ĐỒ LỚP THỰC THỂ NGHIỆP VỤ (DOMAIN CLASS DIAGRAM CHUẨN VISUAL PARADIGM GIẢNG ĐƯỜNG)

### 5.1. Sơ đồ lớp chi tiết (Domain Model)

> _Sơ đồ lớp dưới đây được thiết kế theo đúng chuẩn **Visual Paradigm Enterprise** và khớp **100% với cấu trúc 6 bảng CSDL thực tế trong `database/nong_ho_db.sql`** cùng tầng `models/`: Hộp lớp 3 ngăn rõ ràng (Tên lớp, Thuộc tính kèm kiểu dữ liệu CSDL, Phương thức nghiệp vụ thực tế), các đường liên kết sử dụng đường thẳng trơn kèm chỉ số bội số (Multiplicity: `1`, `0..*`)._

```mermaid
classDiagram
    direction TB

    class NguoiDung {
        -ma_nguoi_dung: int
        -sdt: varchar(15)
        -mat_khau: varchar(255)
        -ho_ten: varchar(100)
        -vai_tro: enum
        -trang_thai: enum
        -phai_doi_mk: tinyint(1)
        -tinh: varchar(50)
        -dia_chi: varchar(255)
        -ngay_tao: timestamp
        +dangKy() int
        +dangNhap() array
        +timTheoSDT() array
        +doiMatKhau() bool
        +capNhatHoSo() bool
        +capNhatSoDienThoai() array
        +capMatKhauTam() bool
        +capNhatTrangThai() bool
        +xoaNongHoChoDuyet() bool
    }

    class DanhMuc {
        -ma_danh_muc: int
        -ten_danh_muc: varchar(100)
        +layTatCa() array
        +layDanhSachCoSanPham() array
        +kiemTraTonTai() array
        +layHoacThemMoi() int
        +them() array
        +sua() array
        +xoa() array
    }

    class SanPham {
        -ma_san_pham: int
        -ma_nong_ho: int
        -ma_danh_muc: int
        -ten: varchar(150)
        -san_luong: decimal(10,2)
        -don_vi_san_luong: varchar(20)
        -gia: decimal(12,2)
        -don_vi_gia: varchar(20)
        -anh: varchar(255)
        -danh_sach_anh: text
        -tinh_trang: enum
        -ngay_thu_hoach: date
        -chung_nhan: set
        -an: tinyint(1)
        -ngay_tao: timestamp
        +layDanhSachSan() array
        +chiTiet() array
        +them() int
        +sua() bool
        +anHien() bool
        +truKho() bool
        +tuDongCapNhatThuHoach() void
    }

    class DonHang {
        -ma_don_hang: int
        -ma_nguoi_mua: int
        -ma_san_pham: int
        -so_luong: decimal(10,2)
        -don_vi: varchar(20)
        -gia: decimal(12,2)
        -gia_ban_dau: decimal(12,2)
        -tong_tien: decimal(14,2)
        -don_vi_gia: varchar(20)
        -trang_thai: enum
        -ghi_chu: varchar(255)
        -ngay_tao: timestamp
        +taoDonHang() int
        +nongHoBaoGia() bool
        +xacNhanDonHang() array
        +hoanThanhDon() bool
        +huyDonHang() bool
        +layThongKeNongHo() array
        +layThongKeNguoiMua() array
    }

    class NhuCau {
        -ma_nhu_cau: int
        -ma_nguoi_mua: int
        -ma_danh_muc: int
        -ten_nong_san: varchar(100)
        -so_luong: decimal(10,2)
        -don_vi: varchar(20)
        -gia_toi_da: decimal(12,2)
        -tinh: varchar(50)
        -han_can: date
        -ngay_tao: timestamp
        +them() bool
        +sua() bool
        +xoa() bool
        +layTheoNguoiMua() array
        +layDanhSachThiTruong() array
        +tinhGhepNoiChoNongHo() array
    }

    class ThongBao {
        -ma_thong_bao: int
        -ma_nguoi_nhan: int
        -noi_dung: varchar(255)
        -da_doc: tinyint(1)
        -ngay_tao: timestamp
        +guiThongBao() bool
        +layThongBao() array
        +demThongBaoChuaDoc() int
        +danhDauDaDoc() bool
    }

    %% LIÊN KẾT THỰC THỂ & BỘI SỐ (MULTIPLICITY)
    DanhMuc "1" -- "0..*" SanPham : phân loại
    DanhMuc "1" -- "0..*" NhuCau : thuộc danh mục

    NguoiDung "1" -- "0..*" SanPham : đăng bán
    NguoiDung "1" -- "0..*" NhuCau : đăng nhu cầu
    NguoiDung "1" -- "0..*" ThongBao : nhận
    NguoiDung "1" -- "0..*" DonHang : đặt mua

    SanPham "1" -- "0..*" DonHang : thuộc đơn
```

---

### 5.2. Mã nguồn PlantUML tạo Sơ đồ Lớp chuẩn Visual Paradigm (Giống 100% slide môn học)

> _Mã nguồn PlantUML này tái hiện trọn vẹn màu sắc xanh đặc trưng của **Visual Paradigm Enterprise** (`#87CEEB`), viền đen mảnh `#000000`, đầy đủ thuộc tính/phương thức có kiểu dữ liệu, liên kết đường thẳng có bội số ở hai đầu đúng mẫu của thầy cô._

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam roundCorner 0
skinparam defaultFontName "Arial"

' ================= TÙY CHỈNH MÀU SẮC CHUẨN VISUAL PARADIGM LỚP HỌC =================
skinparam class {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    HeaderBackgroundColor #87CEEB
    FontColor #000000
    FontStyle bold
    FontSize 13
    AttributeFontColor #000000
    AttributeFontSize 11
    MethodFontColor #000000
    MethodFontSize 11
    ArrowColor #000000
    ArrowThickness 1.2
}

' ================= ĐỊNH NGHĨA CÁC LỚP THỰC THỂ =================

class "NguoiDung" as NguoiDung {
    - maND: int
    - hoTen: String
    - sdt: String
    - matKhau: String
    - vaiTro: String
    - tinhThanh: String
    - diaChi: String
    - trangThaiDuyet: String
    - daKhoa: boolean
    - ngayTao: Date
    --
    + dangKy(): int
    + kiemTraDangNhap(): boolean
    + doiMatKhau(): boolean
    + capNhatHoSo(): boolean
    + duyetNongHo(): boolean
    + khoaTaiKhoan(): boolean
}

class "DanhMuc" as DanhMuc {
    - maDM: int
    - tenDanhMuc: String
    - moTa: String
    - ngayTao: Date
    --
    + themDanhMuc(): int
    + kiemTraTonTai(): boolean
    + capNhatDanhMuc(): boolean
    + layTatCa(): List
}

class "SanPham" as SanPham {
    - maSP: int
    - maNongHo: int
    - maDanhMuc: int
    - tenSanPham: String
    - soLuongKho: double
    - donViKho: String
    - giaNiemYet: double
    - donViGia: String
    - hinhAnh: String
    - ngayThuHoach: Date
    - trangThaiVu: String
    - daAn: boolean
    --
    + themSanPham(): int
    + capNhatThongTin(): boolean
    + doiTrangThaiAn(): boolean
    + truKho(): boolean
    + laySoNgayThuHoach(): int
}

class "DonHang" as DonHang {
    - maDH: int
    - maNguoiMua: int
    - maNongHo: int
    - ngayTao: Date
    - tongTien: double
    - tienGiamGia: double
    - thanhTien: double
    - trangThai: String
    - ghiChu: String
    --
    + taoDonHang(): int
    + xacNhanChotDon(): boolean
    + huyDonHang(): boolean
    + hoanThanhDon(): boolean
    + tinhTongThanhToan(): double
}

class "ChiTietDonHang" as ChiTietDonHang {
    - maCTDH: int
    - maDH: int
    - maSP: int
    - soLuongDat: double
    - donViTinh: String
    - giaThuongLuong: double
    - thanhTienItem: double
    --
    + tinhThanhTien(): double
    + capNhatGiaBaoLai(): void
}

class "NhuCauThuMua" as NhuCau {
    - maNC: int
    - maNguoiMua: int
    - maDanhMuc: int
    - tenNongSan: String
    - soLuongCan: double
    - donVi: String
    - giaTran: double
    - tinhThanh: String
    - hanChot: Date
    - ngayTao: Date
    --
    + dangNhuCau(): int
    + xoaNhuCau(): boolean
    + tinhDiemGhepNoi(): int
    + kiemTraKipVu(): boolean
}

class "ThongBao" as ThongBao {
    - maTB: int
    - maNguoiDung: int
    - tieuDe: String
    - noiDung: String
    - daDoc: boolean
    - ngayTao: Date
    --
    + guiThongBao(): int
    + danhDauDaDoc(): boolean
    + layChuaDoc(): List
}

' ================= LIÊN KẾT & BỘI SỐ (MULTIPLICITY) =================
' Sử dụng đường thẳng nét liền và ghi chú bội số ở 2 đầu theo đúng chuẩn Visual Paradigm
DanhMuc "1" -- "0..*" SanPham
DanhMuc "1" -- "0..*" NhuCau

NguoiDung "1" -- "0..*" SanPham
NguoiDung "1" -- "0..*" NhuCau
NguoiDung "1" -- "0..*" ThongBao
NguoiDung "1" -- "0..*" DonHang

DonHang "1" -- "1..*" ChiTietDonHang
SanPham "1" -- "0..*" ChiTietDonHang
@enduml
```

---

### 5.3. Prompt mẫu dán cho AI (ChatGPT / Claude / Gemini) tự tạo Class Diagram chuẩn bài giảng

> _Bạn chỉ cần copy nguyên văn đoạn prompt dưới đây dán vào ChatGPT hoặc bất kỳ AI nào để yêu cầu vẽ hoặc tinh chỉnh Sơ đồ lớp:_

```text
[PROMPT COPY DÁN CHO AI: VẼ SƠ ĐỒ LỚP DOMAIN CLASS DIAGRAM CHUẨN VISUAL PARADIGM GIẢNG ĐƯỜNG]

Bạn là chuyên gia phân tích thiết kế hướng đối tượng (OOAD). Hãy vẽ Sơ đồ lớp miền nghiệp vụ (Domain Class Diagram) cho đồ án "Hệ thống Quản lý Nông Hộ App" bằng mã nguồn PlantUML, tuân thủ đúng định dạng và phong cách công cụ Visual Paradigm thường dùng trong các trường đại học:

1. Hình thức thiết kế chuẩn Visual Paradigm:
   - Màu sắc hộp lớp: Toàn bộ hộp lớp (Header và Thân) có màu nền xanh biển đặc trưng (#87CEEB), viền đen nét mảnh (#000000, thickness 1.2), chữ màu đen (#000000).
   - Mỗi lớp gồm 3 ngăn cách nhau bằng vạch kẻ:
     + Ngăn 1: Tên lớp (Class Name) in đậm ở giữa.
     + Ngăn 2: Danh sách thuộc tính riêng tư (- tenThuocTinh: KieuDuLieu). Kiểu dữ liệu sử dụng: int, double, String, boolean, Date.
     + Ngăn 3: Danh sách phương thức (+ tenPhuongThuc(): KieuTraVe). Kiểu trả về: void, boolean, int, double, List.
   - Quan hệ liên kết: BẮT BUỘC dùng đường thẳng trơn không có mũi tên (Association: --), hiển thị rõ bội số (Multiplicity: "1", "0..*", "1..*") ở 2 đầu liên kết. KHÔNG dùng mũi tên chỉ hướng (-->) và KHÔNG dùng nhãn nhọn (>).

2. Danh sách các thực thể nghiệp vụ chuẩn hóa:
   - NguoiDung: Quản lý tài khoản Nông Hộ, Người Mua, Quản Trị Viên.
   - DanhMuc: Danh mục phân loại nông sản.
   - SanPham: Nông sản do Nông Hộ đăng bán (kho, giá niêm yết, mùa vụ, ẩn/hiện).
   - DonHang: Đơn giao dịch tổng thể (ngày tạo, tổng tiền, tiền giảm giá, thành tiền, trạng thái).
   - ChiTietDonHang: Thực thể yếu trung gian liên kết giữa DonHang và SanPham (tương tự ChiTietPhieuMuon trong thư viện: số lượng đặt, đơn vị, giá thương lượng, thành tiền món).
   - NhuCauThuMua: Tin đăng cần gom hàng của thương lái (loại quả, khối lượng, giá trần, hạn cần).
   - ThongBao: Thông báo đẩy cho người dùng.

3. Bội số liên kết giữa các lớp:
   - DanhMuc "1" -- "0..*" SanPham
   - DanhMuc "1" -- "0..*" NhuCauThuMua
   - NguoiDung "1" -- "0..*" SanPham
   - NguoiDung "1" -- "0..*" NhuCauThuMua
   - NguoiDung "1" -- "0..*" ThongBao
   - NguoiDung "1" -- "0..*" DonHang
   - DonHang "1" -- "1..*" ChiTietDonHang
   - SanPham "1" -- "0..*" ChiTietDonHang

4. Yêu cầu đầu ra:
   - Xuất mã nguồn PlantUML hoàn chỉnh (@startuml ... @enduml) với skinparam #87CEEB viền đen để người dùng dán vào PlantText.com hoặc Visual Paradigm xem ngay.
   - Giải thích ngắn gọn vai trò của lớp trung gian ChiTietDonHang trong việc giải quyết quan hệ nhiều - nhiều giữa DonHang và SanPham theo chuẩn lý thuyết phần mềm.
```

---

## 🔄 6. SƠ ĐỒ HOẠT ĐỘNG (ACTIVITY DIAGRAMS CHUẨN BÀI GIẢNG VISUAL PARADIGM)

> **Phương pháp thiết kế theo bài giảng trên lớp:**
> Bám sát tuyệt đối hình ảnh bài tập mẫu trên lớp của thầy cô (phần mềm Visual Paradigm), toàn bộ các quy trình nghiệp vụ trong hệ thống được **chia nhỏ thành từng luồng độc lập, mạch lạc, dễ quan sát**. Không vẽ một sơ đồ khổng lồ gây rối mắt.
>
> **Quy chuẩn ký hiệu chuẩn 100% slide giảng đường:**
>
> - **Nút Bắt đầu:** Chấm tròn đen đặc `●`.
> - **Nút Hoạt động:** Hình chữ nhật bo tròn góc màu xanh da trời nhạt (`#87CEEB`), viền đen (`#000000`), chữ in đậm sắc nét.
> - **Nút Rẽ nhánh điều kiện:** Hình thoi màu xanh (`#87CEEB`), gắn nhãn điều kiện rõ ràng: `[Đúng] / [Sai]`, `[Thành công] / [Thất bại]`, nhánh lặp lại `[Nhập lại]` quay về bước nhập trước đó.
> - **Thanh đồng bộ kết thúc (Synchronization Bar):** Thanh chữ nhật nằm ngang hoặc dọc màu đen đặc (`===BAR_END===`). Nhánh `[Hủy bỏ]` và nhánh hoàn tất đều gom về thanh Bar này trước khi kết thúc.
> - **Nút Kết thúc:** Nút tròn mắt bò (vòng tròn lồng chấm tròn đen `◉`).

---

### 6.1. Sơ đồ hoạt động 1: Đăng ký tài khoản mới (Nông hộ / Người mua)

> _Mô tả quy trình đăng ký tài khoản với số điện thoại định dạng 10 số, kiểm tra trùng số điện thoại trong CSDL và mã hóa mật khẩu Bcrypt._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Nhập thông tin đăng ký<br>(Họ tên, SĐT, Mật khẩu, Vai trò, Địa chỉ)"]:::action
    A2["Kiểm tra định dạng SĐT (10 số)<br>& Độ mạnh mật khẩu"]:::action
    D1{"Hợp lệ?"}:::decision
    A3["Kiểm tra SĐT trong CSDL MySQL"]:::action
    D2{"SĐT đã<br>tồn tại?"}:::decision
    A4["Mã hóa mật khẩu Bcrypt<br>& Lưu vào CSDL"]:::action
    D_FAIL1{"Tùy chọn"}:::decision
    D_FAIL2{"Tùy chọn"}:::decision
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> A2 --> D1
    D1 -- "Đúng" --> A3 --> D2
    D1 -- "Sai" --> D_FAIL1
    D2 -- "Chưa có" --> A4 --> BAR
    D2 -- "Đã có" --> D_FAIL2

    D_FAIL1 -- "Nhập lại" --> A1
    D_FAIL1 -- "Hủy bỏ" --> BAR
    D_FAIL2 -- "Đổi SĐT khác" --> A1
    D_FAIL2 -- "Hủy bỏ" --> BAR

    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Đăng ký Tài khoản Mới (Visual Paradigm)
(*) --> "Nhập thông tin (Họ tên, SĐT, Mật khẩu, Vai trò)" as Step1
--> "Kiểm tra định dạng SĐT và Mật khẩu" as Step2

if "Định dạng hợp lệ?" then
    -->[Đúng] "Kiểm tra SĐT trong CSDL" as Step3
    if "SĐT đã tồn tại?" then
        -->[Chưa tồn tại] "Bcrypt hash mật khẩu & Lưu CSDL" as Step4
        --> ===BAR_END===
    else
        if "Tùy chọn?" then
            -->[Nhập lại] Step1
        else
            -->[Hủy bỏ] ===BAR_END===
        endif
    endif
else
    if "Tùy chọn?" then
        -->[Nhập lại] Step1
    else
        -->[Hủy bỏ] ===BAR_END===
    endif
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.2. Sơ đồ hoạt động 2: Đăng nhập hệ thống (Mẫu chuẩn hàng 1 bài giảng)

> _Mô tả luồng người dùng (Nông hộ, Người mua, Admin) đăng nhập bằng Số điện thoại và Mật khẩu cá nhân, có xử lý nhập lại khi sai mật khẩu hoặc hủy bỏ._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Nhập thông tin<br>(SĐT & Mật khẩu)"]:::action
    A2["Kiểm tra thông tin<br>(Truy vấn CSDL & Verify Bcrypt)"]:::action
    D1{"Thông tin<br>chính xác?"}:::decision
    A3["Khởi tạo Session<br>& Vào ứng dụng"]:::action
    D2{"Tùy chọn"}:::decision
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> A2 --> D1
    D1 -- "Đúng" --> A3 --> BAR
    D1 -- "Sai" --> D2
    D2 -- "Nhập lại" --> A1
    D2 -- "Hủy bỏ" --> BAR
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Đăng nhập Hệ thống (Visual Paradigm)
(*) --> "Nhập thông tin (SĐT & Mật khẩu)" as Step1
--> "Kiểm tra thông tin tài khoản" as Step2

if "Thông tin đúng?" then
    -->[Đúng] "Vào ứng dụng & Khởi tạo Session" as Step3
    --> ===BAR_END===
else
    if "Tùy chọn?" then
        -->[Nhập lại] Step1
    else
        -->[Hủy bỏ] ===BAR_END===
    endif
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.3. Sơ đồ hoạt động 3: Đổi mật khẩu tài khoản (Mẫu chuẩn hàng 2 bài giảng)

> _Mô tả quy trình người dùng đổi mật khẩu: Nhập mật khẩu hiện tại, nhập mật khẩu mới, kiểm tra khớp dữ liệu và cập nhật CSDL._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Nhập mật khẩu cũ"]:::action
    A2["Nhập mật khẩu mới<br>& Xác nhận mật khẩu mới"]:::action
    A3["Xác minh mật khẩu cũ với CSDL"]:::action
    D1{"Mật khẩu cũ<br>chính xác?"}:::decision
    A4["Bcrypt mật khẩu mới<br>& Cập nhật CSDL"]:::action
    D2{"Tùy chọn"}:::decision
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> A2 --> A3 --> D1
    D1 -- "Đúng" --> A4 --> BAR
    D1 -- "Sai" --> D2
    D2 -- "Nhập lại" --> A1
    D2 -- "Hủy bỏ" --> BAR
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Đổi Mật khẩu Tài khoản (Visual Paradigm)
(*) --> "Nhập mật khẩu cũ" as OldPass
--> "Nhập mật khẩu mới" as NewPass

if "Mật khẩu cũ đúng?" then
    -->[Đúng] "Cập nhật mật khẩu mới vào CSDL"
    --> ===BAR_END===
else
    if "Tùy chọn?" then
        -->[Nhập lại] OldPass
    else
        -->[Hủy bỏ] ===BAR_END===
    endif
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.4. Sơ đồ hoạt động 4: Đăng bán nông sản mùa vụ & Nén ảnh WebP (Mẫu chuẩn hàng 3 bài giảng)

> _Mô tả thao tác Nông hộ đăng tải món hàng mùa vụ mới: Chọn ảnh chụp tại vườn, hệ thống tự động nén tối ưu WebP, kiểm tra form và lưu kho CSDL._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Nhập thông tin nông sản<br>(Tên, Loại, Giá sỉ, Tồn kho, ĐVT, Ngày thu hoạch)"]:::action
    A2["Chọn ảnh nông sản<br>& Tự động nén WebP"]:::action
    A3["Kiểm tra tính hợp lệ dữ liệu"]:::action
    D1{"Hợp lệ?"}:::decision
    A4["Lưu nông sản vào CSDL<br>& Hiển thị ra chợ"]:::action
    D2{"Tùy chọn"}:::decision
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> A2 --> A3 --> D1
    D1 -- "Thành công" --> A4 --> BAR
    D1 -- "Thất bại" --> D2
    D2 -- "Nhập lại" --> A1
    D2 -- "Hủy bỏ" --> BAR
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Đăng bán Nông sản mùa vụ (Visual Paradigm)
(*) --> "Nhập thông tin nông sản & Chọn ảnh" as InputProd
--> "Nén ảnh WebP & Kiểm tra hợp lệ" as ProcessProd

if "Thông tin hợp lệ?" then
    -->[Thành công] "Lưu nông sản vào CSDL & Hiển thị chợ"
    --> ===BAR_END===
else
    if "Tùy chọn?" then
        -->[Nhập lại] InputProd
    else
        -->[Hủy bỏ] ===BAR_END===
    endif
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.5. Sơ đồ hoạt động 5: Quản lý nông sản - Ẩn/Hiện sản phẩm (Tự động chìm xuống đáy)

> _Mô tả nghiệp vụ đặc sắc: Nông hộ bấm Ẩn món hàng tạm hết mùa, hệ thống tự động đẩy món đó chìm xuống đáy danh sách mà không xóa để giữ lịch sử giao dịch._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Nông hộ mở danh sách nông sản của vườn"]:::action
    A2["Chọn thao tác Đổi trạng thái (Ẩn / Hiện)"]:::action
    D1{"Hành động?"}:::decision
    A3["Cập nhật trang_thai = 0<br>(Ẩn khỏi chợ & Chìm xuống đáy kho)"]:::action
    A4["Cập nhật trang_thai = 1<br>(Mở bán lại & Nổi lên đầu kho)"]:::action
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> A2 --> D1
    D1 -- "Bấm [Ẩn]" --> A3 --> BAR
    D1 -- "Bấm [Hiện]" --> A4 --> BAR
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Quản lý Ẩn/Hiện Nông sản (Visual Paradigm)
(*) --> "Mở danh sách nông sản cá nhân" as ViewList
--> "Chọn thao tác Ẩn hoặc Hiện món hàng" as ChooseAction

if "Nông hộ chọn?" then
    -->[Bấm Ẩn] "Cập nhật trang_thai = 0 (Chìm xuống đáy kho)"
    --> ===BAR_END===
else
    -->[Bấm Hiện] "Cập nhật trang_thai = 1 (Mở bán lại bình thường)"
    --> ===BAR_END===
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.6. Sơ đồ hoạt động 6: Tra cứu & Lọc tìm nông sản theo vị trí và mùa vụ

> _Mô tả quy trình Người mua tìm kiếm nông sản: Lọc theo danh mục, tỉnh thành nhà vườn, khoảng cách km (Haversine) và ngày thu hoạch dự kiến._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Người mua nhập từ khóa hoặc chọn bộ lọc<br>(Danh mục, Tỉnh thành, Khoảng cách km, Sắp thu hoạch)"]:::action
    A2["Hệ thống truy vấn CSDL & Tính khoảng cách tọa độ"]:::action
    D1{"Có kết quả<br>phù hợp?"}:::decision
    A3["Hiển thị danh sách thẻ nông sản<br>(Kèm khoảng cách km & Đếm ngược ngày cắt)"]:::action
    A4["Hiển thị thông báo Không tìm thấy<br>& Gợi ý nông sản lân cận"]:::action
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> A2 --> D1
    D1 -- "Tìm thấy" --> A3 --> BAR
    D1 -- "Không có" --> A4 --> BAR
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Tra cứu & Lọc Nông sản (Visual Paradigm)
(*) --> "Chọn tiêu chí lọc (Tỉnh, Khoảng cách km, Mùa vụ)" as FilterStep
--> "Truy vấn CSDL & Tính khoảng cách GPS" as QueryStep

if "Có sản phẩm thỏa mãn?" then
    -->[Đúng] "Hiển thị danh sách thẻ sản phẩm kèm số km"
    --> ===BAR_END===
else
    -->[Không] "Hiển thị thông báo rỗng & Gợi ý lân cận"
    --> ===BAR_END===
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.7. Sơ đồ hoạt động 7: Đặt mua, Thương lượng giá & Chốt đơn trừ kho tự động (Mẫu chuẩn hàng 4 bài giảng)

> _Mô tả quy trình cốt lõi nhiều chốt kiểm tra tuần tự (tương tự quy trình rút tiền ATM trong slide bài giảng): Đề xuất giá $
ightarrow$ Nhà vườn duyệt $
ightarrow$ Kiểm tra tồn kho $
ightarrow$ Khóa dòng Row-lock và Transaction trừ kho an toàn._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Người mua chọn nông sản từ Giỏ hàng<br>& Gửi mức giá đề xuất thương lượng"]:::action
    A2["Nông hộ mở đơn hàng xem xét mức giá"]:::action
    D1{"Nông hộ phản hồi?"}:::decision
    A3["Kiểm tra tồn kho thực tế trong CSDL"]:::action
    D2{"Tồn kho đủ?"}:::decision
    A4["Kích hoạt Transaction:<br>Khóa dòng FOR UPDATE & Trừ tồn kho"]:::action
    A5["Nông hộ nhập giá phản hồi mới"]:::action
    A6["Hủy đơn hàng thương lượng"]:::action
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> A2 --> D1
    D1 -- "Đồng ý chốt" --> A3 --> D2
    D1 -- "Báo giá lại" --> A5 --> BAR
    D1 -- "Từ chối" --> A6 --> BAR
    D2 -- "Thỏa mãn đủ hàng" --> A4 --> BAR
    D2 -- "Thiếu hàng" --> A6
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Đặt mua, Thương lượng & Chốt đơn trừ kho (Visual Paradigm)
(*) --> "Người mua gửi đề xuất giá từ Giỏ hàng" as SendOffer
--> "Nông hộ xem xét mức giá" as ReviewPrice

if "Giá đề xuất?" then
    -->[Chấp thuận] "Kiểm tra tồn kho thực tế" as CheckStock
    if "Tồn kho đủ?" then
        -->[Thỏa mãn] "Thực hiện Transaction chốt đơn & Trừ kho"
        -->[Thành công] ===BAR_END===
    else
        -->[Không đủ hàng] "Hủy đơn & Thông báo thiếu kho"
        --> ===BAR_END===
    endif
else
    if "Tùy chọn phản hồi?" then
        -->[Báo giá lại] "Nhập mức giá mới gửi lại khách"
        --> ===BAR_END===
    else
        -->[Từ chối] "Hủy bỏ đơn giao dịch"
        --> ===BAR_END===
    endif
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.8. Sơ đồ hoạt động 8: Đăng tin tìm nguồn hàng & Gợi ý ghép nối Smart Matching 5 tiêu chí

> _Mô tả quy trình Người mua đăng tin gom sỉ và Động cơ tính điểm Smart Matching tự động so khớp theo 5 tiêu chí để tìm vườn phù hợp._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Người mua nhập nhu cầu thu mua<br>(Loại trái, Khối lượng cần, Giá trần, Hạn chót, Tỉnh thành)"]:::action
    A2["Lưu tin thu mua vào bảng nhu_cau"]:::action
    A3["Chạy thuật toán Smart Matching 5 tiêu chí"]:::action
    D1{"Có vườn đạt<br>điểm matching?"}:::decision
    A4["Hiển thị danh sách nhà vườn tương thích theo thứ tự % điểm cao xuống thấp"]:::action
    A5["Thông báo đang chờ nhà vườn có nông sản phù hợp đăng bán"]:::action
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> A2 --> A3 --> D1
    D1 -- "Có vườn khớp (Score > 0)" --> A4 --> BAR
    D1 -- "Chưa có vườn khớp" --> A5 --> BAR
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Đăng tin Nhu cầu & Smart Matching (Visual Paradigm)
(*) --> "Người mua nhập nhu cầu thu mua sỉ" as PostDemand
--> "Lưu nhu cầu vào CSDL" as SaveDemand
--> "Chạy thuật toán Smart Matching 5 tiêu chí" as RunMatching

if "Có vườn thỏa mãn?" then
    -->[Khớp điểm] "Xếp hạng danh sách nhà vườn theo điểm % giảm dần"
    --> ===BAR_END===
else
    -->[Chưa có] "Hiển thị thông báo chờ nhà vườn vào mùa vụ"
    --> ===BAR_END===
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.9. Sơ đồ hoạt động 9: Người mua xác nhận đã nhận hàng & Đánh giá giao dịch

> _Mô tả bước cuối cùng của chu trình đơn hàng: Người mua kiểm tra chất lượng nông sản khi xe tải giao tới vườn và bấm xác nhận hoàn tất._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Người mua kiểm tra nông sản giao thực tế"]:::action
    D1{"Nông sản đạt chuẩn?"}:::decision
    A2["Bấm nút [Xác nhận đã nhận hàng]"]:::action
    A3["Cập nhật trạng thái đơn: hoàn tất (da_hoan_thanh)"]:::action
    A4["Gửi đánh giá & Phản hồi nhà vườn"]:::action
    A5["Bấm [Khiếu nại / Báo sự cố] & Gọi điện nhà vườn"]:::action
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> D1
    D1 -- "Đạt chuẩn" --> A2 --> A3 --> A4 --> BAR
    D1 -- "Hư hại / Không đúng" --> A5 --> BAR
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Xác nhận Nhận hàng (Visual Paradigm)
(*) --> "Kiểm tra thực tế nông sản giao" as CheckProd

if "Đạt chất lượng thỏa thuận?" then
    -->[Đạt chuẩn] "Bấm xác nhận đã nhận hàng"
    --> "Cập nhật trạng thái đơn hàng: Hoàn tất"
    --> ===BAR_END===
else
    -->[Không đạt] "Bấm báo sự cố & Liên hệ đổi trả"
    --> ===BAR_END===
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.10. Sơ đồ hoạt động 10: Phê duyệt hồ sơ Nông hộ qua cuộc gọi 1-chạm (Admin)

> _Mô tả quy trình Quản trị viên duyệt hồ sơ nhà vườn mới đăng ký bằng cách gọi điện thoại một chạm (`tel:`) xác minh vị trí vườn thật._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Quản trị viên mở trang Hồ sơ chờ duyệt"]:::action
    A2["Bấm nút gọi 1-chạm (tel:SĐT) để thẩm định nhà vườn"]:::action
    D1{"Kết quả<br>xác minh?"}:::decision
    A3["Bấm nút [Duyệt hồ sơ] (da_duyet = 1)"]:::action
    A4["Bấm nút [Từ chối / Khóa] và ghi lý do"]:::action
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> A2 --> D1
    D1 -- "Đạt chuẩn vườn thật" --> A3 --> BAR
    D1 -- "Số ảo / Không liên lạc được" --> A4 --> BAR
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Phê duyệt Hồ sơ Nông hộ 1-chạm (Visual Paradigm)
(*) --> "Xem danh sách hồ sơ Nông hộ mới" as ViewProfiles
--> "Bấm gọi 1-chạm (tel:) xác minh thực tế" as CallFarmer

if "Kết quả thẩm định?" then
    -->[Đạt chuẩn nhà vườn] "Cập nhật trạng thái Đã duyệt"
    --> ===BAR_END===
else
    if "Hướng xử lý?" then
        -->[Yêu cầu bổ sung] ViewProfiles
    else
        -->[Từ chối / Khóa tài khoản] ===BAR_END===
    endif
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.11. Sơ đồ hoạt động 11: Quản trị viên Quản lý danh mục loại nông sản & Khóa tài khoản vi phạm

> _Mô tả thao tác quản trị của Admin: Thêm/Sửa/Xóa danh mục trái cây và Khóa tài khoản người dùng vi phạm quy chế._

#### Sơ đồ trực quan (Mermaid):

```mermaid
flowchart TD
    classDef startEnd fill:#000000,stroke:#000000,stroke-width:2px,color:#ffffff,font-weight:bold;
    classDef action fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:600;
    classDef decision fill:#87CEEB,stroke:#000000,stroke-width:1.5px,color:#000000,font-weight:bold;
    classDef syncBar fill:#000000,stroke:#000000,stroke-width:6px,color:#000000;

    START((●<br>Bắt Đầu)):::startEnd
    A1["Quản trị viên chọn nghiệp vụ quản trị"]:::action
    D1{"Nghiệp vụ?"}:::decision
    A2["Nhập tên loại nông sản mới & Lưu CSDL"]:::action
    A3["Chọn tài khoản người dùng & Bấm Khóa tài khoản (da_khoa = 1)"]:::action
    BAR["█ THANH ĐỒNG BỘ KẾT THÚC █"]:::syncBar
    END_NODE(((◉<br>Kết Thúc))):::startEnd

    START --> A1 --> D1
    D1 -- "Quản lý danh mục" --> A2 --> BAR
    D1 -- "Xử lý vi phạm" --> A3 --> BAR
    BAR --> END_NODE
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
skinparam roundCorner 10
skinparam activity {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 12
    FontStyle bold
    ArrowColor #000000
    ArrowThickness 1.2
}
skinparam activityDiamond {
    BackgroundColor #87CEEB
    BorderColor #000000
    BorderThickness 1.2
    FontColor #000000
    FontSize 11
    FontStyle bold
}
skinparam activityBar {
    BackgroundColor #000000
    BorderColor #000000
}

title Sơ đồ Hoạt động: Quản trị Danh mục & Khóa Vi phạm (Visual Paradigm)
(*) --> "Admin chọn chức năng quản trị" as SelectTask

if "Loại chức năng?" then
    -->[Quản lý danh mục] "Thêm / Cập nhật danh mục nông sản vào CSDL"
    --> ===BAR_END===
else
    -->[Khóa tài khoản] "Cập nhật da_khoa = 1 ngăn đăng nhập"
    --> ===BAR_END===
endif

===BAR_END=== --> (*)
@enduml
```

---

### 6.12. Prompt mẫu dán cho AI (ChatGPT / Claude / Gemini) tự tạo toàn bộ Sơ đồ Hoạt động chuẩn bài giảng

> _Bạn chỉ cần copy nguyên văn đoạn prompt dưới đây dán vào ChatGPT hoặc bất kỳ AI nào để yêu cầu vẽ hoặc tinh chỉnh Sơ đồ hoạt động:_

```text
[PROMPT COPY DÁN CHO AI: VẼ SƠ ĐỒ HOẠT ĐỘNG CHIA NHỎ CHUẨN VISUAL PARADIGM GIẢNG ĐƯỜNG]

Bạn là giảng viên chuyên ngành Kỹ thuật Phần mềm (Software Engineering). Hãy thiết kế các Sơ đồ Hoạt động (Activity Diagrams) cho các chức năng của đồ án "Hệ thống Quản lý Nông Hộ App" bằng mã nguồn PlantUML, tuân thủ đúng định dạng và phong cách bài tập mẫu trên lớp của phần mềm Visual Paradigm như sau:

1. Yêu cầu cấu trúc sơ đồ (Chia nhỏ thành từng luồng riêng biệt, dễ quan sát):
   - Không gộp chung thành một sơ đồ khổng lồ rối mắt. Hãy chia thành các sơ đồ độc lập:
     + Luồng 1: Đăng ký tài khoản (Bắt đầu -> Nhập SĐT & Mật khẩu -> Kiểm tra định dạng & CSDL -> Đúng/Sai -> Lưu CSDL / Nhập lại / Hủy bỏ -> Thanh bar -> Kết thúc).
     + Luồng 2: Đăng nhập hệ thống (Bắt đầu -> Nhập SĐT & Mật khẩu -> Kiểm tra thông tin -> Đúng/Sai -> Vào ứng dụng / Nhập lại / Hủy bỏ -> Thanh bar -> Kết thúc).
     + Luồng 3: Đổi mật khẩu tài khoản (Bắt đầu -> Nhập pass cũ -> Nhập pass mới -> Đúng/Sai -> Cập nhật CSDL / Nhập lại / Hủy bỏ -> Thanh bar -> Kết thúc).
     + Luồng 4: Đăng bán nông sản mùa vụ (Bắt đầu -> Nhập thông tin & Ảnh WebP -> Kiểm tra form -> Thành công/Thất bại -> Lưu kho / Nhập lại / Hủy bỏ -> Thanh bar -> Kết thúc).
     + Luồng 5: Quản lý ẩn/hiện nông sản (Bắt đầu -> Chọn món hàng -> Bấm Ẩn/Hiện -> Cập nhật trang_thai -> Chìm xuống đáy / Nổi lên đầu -> Thanh bar -> Kết thúc).
     + Luồng 6: Tra cứu & Lọc tìm nông sản (Bắt đầu -> Nhập bộ lọc tỉnh thành, khoảng cách km -> Truy vấn CSDL -> Hiển thị / Báo rỗng -> Thanh bar -> Kết thúc).
     + Luồng 7: Đặt mua & Chốt đơn trừ kho (Bắt đầu -> Đề xuất giá -> Nông hộ duyệt giá -> Kiểm tra tồn kho -> Trừ kho Transaction -> Thanh bar -> Kết thúc).
     + Luồng 8: Đăng tin nhu cầu & Smart Matching (Bắt đầu -> Nhập tin thu mua sỉ -> Chạy thuật toán 5 tiêu chí -> Xếp hạng điểm % -> Thanh bar -> Kết thúc).
     + Luồng 9: Xác nhận nhận hàng (Bắt đầu -> Kiểm tra hàng -> Đạt chuẩn -> Hoàn tất đơn / Khiếu nại -> Thanh bar -> Kết thúc).
     + Luồng 10: Phê duyệt hồ sơ 1-chạm (Bắt đầu -> Bấm gọi 1-chạm tel: -> Đạt chuẩn -> Duyệt / Khóa -> Thanh bar -> Kết thúc).
     + Luồng 11: Quản trị danh mục & Khóa vi phạm (Bắt đầu -> Chọn chức năng -> Cập nhật CSDL -> Thanh bar -> Kết thúc).

2. Quy cách thẩm mỹ Visual Paradigm:
   - Nút bắt đầu (*): Chấm tròn đen đặc.
   - Nút hoạt động: Hình chữ nhật bo tròn góc, nền màu xanh da trời (#87CEEB), viền đen (#000000), chữ đen in đậm.
   - Nút rẽ nhánh: Hình thoi màu xanh (#87CEEB), ghi rõ các nhãn điều kiện [Đúng / Sai], [Thành công / Thất bại], [Nhập lại], [Hủy bỏ].
   - Nút kết thúc: Dùng thanh đồng bộ kết thúc màu đen đặc (Synchronization Bar: ===BAR_END===) gom các nhánh kết thúc trước khi về nút tròn mắt bò Kết thúc (*).

3. Yêu cầu đầu ra:
   - Xuất mã nguồn PlantUML hoàn chỉnh cho từng luồng có đầy đủ skinparam #87CEEB viền đen để người dùng dán vào PlantText.com hoặc Visual Paradigm xem ngay.
```

---

## ⏱️ 7. SƠ ĐỒ TUẦN TỰ (SEQUENCE DIAGRAMS CHUẨN VISUAL PARADIGM & KIẾN TRÚC MVC)

> **Mục đích:**
> Thể hiện chi tiết dòng thời gian trao đổi thông điệp giữa các tầng kiến trúc **Model - View - Controller (MVC)** và Cơ sở dữ liệu MySQL InnoDB. Toàn bộ các quy trình nghiệp vụ được **chia nhỏ thành từng sơ đồ riêng biệt**, giúp người xem dễ dàng theo dõi logic gửi nhận dữ liệu mà không bị quá tải.
>
> **Quy cách thẩm mỹ chuẩn Visual Paradigm Enterprise:**
>
> - Các thành phần tham gia (Lifeline/Participant): Hộp chữ nhật màu xanh trời (`#87CEEB`), viền đen, chữ in đậm.
> - Hộp kích hoạt (Activation Box): Khối chữ nhật màu xanh trời (`#87CEEB`) hiển thị rõ khoảng thời gian xử lý nghiệp vụ của từng tầng.
> - Đánh số thông điệp tự động (`autonumber`): Rõ ràng, liền mạch từ bước 1 đến khi trả về giao diện.
> - Thông điệp đồng bộ: Mũi tên nét liền `->>`. Thông điệp phản hồi dữ liệu: Mũi tên nét đứt `-->>`.

---

### 7.1. Sơ đồ tuần tự 1: Đăng ký tài khoản người dùng mới (Nông hộ / Người mua)

> _Mô tả quá trình gửi form đăng ký từ giao diện View đến Controller kiểm tra tính hợp lệ, gọi Model kiểm tra số điện thoại duy nhất và mã hóa mật khẩu Bcrypt._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor User as 👤 Người Dùng
    participant View as 🌐 View: Form Đăng Ký
    participant Ctrl as 🎮 AuthController
    participant Model as 📦 NguoiDung Model
    participant DB as 🗄️ CSDL MySQL

    User->>View: Nhập Họ tên, SĐT, Mật khẩu, Vai trò, Tỉnh thành
    User->>View: Bấm nút [Đăng Ký Tài Khoản]
    View->>Ctrl: POST index.php?trang=dang_ky (formData)
    Ctrl->>Ctrl: Validate định dạng SĐT (10 số) & Mật khẩu >= 6 ký tự
    Ctrl->>Model: timTheoSDT($sdt)
    Model->>DB: SELECT id FROM nguoi_dung WHERE sdt = ?
    DB-->>Model: Trả về kết quả (rỗng hoặc tồn tại)

    alt Số điện thoại đã tồn tại
        Model-->>Ctrl: Báo lỗi trùng số điện thoại
        Ctrl-->>View: Hiển thị lỗi "Số điện thoại đã được đăng ký"
        View-->>User: Báo lỗi và yêu cầu đổi số khác
    else Số điện thoại hợp lệ chưa có người dùng
        Ctrl->>Ctrl: password_hash($matKhau, PASSWORD_BCRYPT)
        Ctrl->>Model: taoMoiNguoiDung($data)
        Model->>DB: INSERT INTO nguoi_dung (ho_ten, sdt, password_hash, vai_tro, ...)
        DB-->>Model: Trả về ID vừa tạo (lastInsertId)
        Model-->>Ctrl: Đăng ký thành công
        Ctrl->>Ctrl: Khởi tạo $_SESSION['nguoi_dung']
        Ctrl-->>View: Chuyển hướng sang trang chủ tương ứng
        View-->>User: Thông báo đăng ký thành công & Vào ứng dụng
    end
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Người Dùng" as User
participant "View: Form Đăng Ký" as View
participant "AuthController" as Ctrl
participant "NguoiDung Model" as Model
database "MySQL InnoDB" as DB

User -> View: Nhập thông tin & Bấm [Đăng Ký]
activate View
View -> Ctrl: POST dang_ky (sdt, mat_khau, ho_ten)
activate Ctrl

Ctrl -> Model: timTheoSDT(sdt)
activate Model
Model -> DB: SELECT id FROM nguoi_dung WHERE sdt = ?
activate DB
DB --> Model: Kết quả kiểm tra SĐT
deactivate DB

alt SĐT đã tồn tại
    Model --> Ctrl: Báo trùng SĐT
    Ctrl --> View: Báo lỗi "SĐT đã tồn tại"
    View --> User: Hiển thị thông báo nhập lại
else SĐT hợp lệ
    Model --> Ctrl: Chưa tồn tại
    deactivate Model
    Ctrl -> Ctrl: password_hash(mat_khau, BCRYPT)
    Ctrl -> Model: taoMoiNguoiDung(data)
    activate Model
    Model -> DB: INSERT INTO nguoi_dung (...)
    activate DB
    DB --> Model: ID bản ghi mới
    deactivate DB
    Model --> Ctrl: Đăng ký thành công
    deactivate Model
    Ctrl -> Ctrl: Khởi tạo Session
    Ctrl --> View: Chuyển hướng trang
    deactivate Ctrl
    View --> User: Vào ứng dụng thành công
end
deactivate View
@enduml
```

---

### 7.2. Sơ đồ tuần tự 2: Đăng nhập và xác thực phân quyền 3 vai trò

> _Mô tả quá trình người dùng gửi Số điện thoại và Mật khẩu, Controller gọi Model đối soát mã hóa Bcrypt và phân quyền chuyển hướng trang theo vai trò (`nong_ho`, `nguoi_mua`, `admin`)._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor User as 👤 Người Dùng
    participant View as 🌐 View: Form Đăng Nhập
    participant Ctrl as 🎮 AuthController
    participant Model as 📦 NguoiDung Model
    participant DB as 🗄️ CSDL MySQL

    User->>View: Nhập SĐT (10 số) và Mật khẩu
    User->>View: Bấm nút [Đăng Nhập]
    View->>Ctrl: POST index.php?trang=dang_nhap (sdt, mat_khau)
    Ctrl->>Model: timTheoSDT($sdt)
    Model->>DB: SELECT * FROM nguoi_dung WHERE sdt = ?
    DB-->>Model: Trả về bản ghi người dùng (chứa password_hash, vai_tro, da_khoa)

    alt Tài khoản bị khóa (da_khoa = 1)
        Model-->>Ctrl: Báo lỗi tài khoản bị khóa
        Ctrl-->>View: Hiển thị thông báo "Tài khoản của bạn đã bị khóa"
    else Tài khoản hợp lệ & Khớp mật khẩu Bcrypt
        Ctrl->>Ctrl: password_verify($matKhau, $hash)
        Ctrl->>Ctrl: Khởi tạo $_SESSION['nguoi_dung'] (ma_nguoi_dung, vai_tro, ho_ten)
        alt Vai trò là Nông Hộ (nong_ho)
            Ctrl-->>View: Chuyển hướng đến index.php?trang=nong_ho_san_pham
        else Vai trò là Người Mua (nguoi_mua)
            Ctrl-->>View: Chuyển hướng đến index.php?trang=san_pham
        else Vai trò là Quản Trị Viên (admin)
            Ctrl-->>View: Chuyển hướng đến index.php?trang=admin_tong_quan
        end
        View-->>User: Hiển thị giao diện phân quyền tương ứng & Toast thành công
    else Sai mật khẩu
        Ctrl-->>View: Báo lỗi "Số điện thoại hoặc mật khẩu không chính xác"
        View-->>User: Yêu cầu nhập lại
    end
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Người Dùng" as User
participant "View: Đăng Nhập" as View
participant "AuthController" as Ctrl
participant "NguoiDung Model" as Model
database "MySQL InnoDB" as DB

User -> View: Nhập SĐT & Mật khẩu -> Bấm [Đăng Nhập]
activate View
View -> Ctrl: POST dang_nhap (sdt, mat_khau)
activate Ctrl

Ctrl -> Model: timTheoSDT(sdt)
activate Model
Model -> DB: SELECT * FROM nguoi_dung WHERE sdt = ?
activate DB
DB --> Model: Dữ liệu người dùng & password_hash
deactivate DB
Model --> Ctrl: Đối tượng người dùng
deactivate Model

alt Mật khẩu chính xác (password_verify == true)
    Ctrl -> Ctrl: Tạo Session đăng nhập
    alt Phân quyền Nông Hộ
        Ctrl --> View: Chuyển hướng trang Nông Hộ
    else Phân quyền Người Mua
        Ctrl --> View: Chuyển hướng trang Mua Hàng
    else Phân quyền Admin
        Ctrl --> View: Chuyển hướng trang Admin
    end
    View --> User: Vào giao diện tương ứng
else Sai mật khẩu
    Ctrl --> View: Báo lỗi "Sai SĐT hoặc mật khẩu"
    deactivate Ctrl
    View --> User: Yêu cầu nhập lại
end
deactivate View
@enduml
```

---

### 7.3. Sơ đồ tuần tự 3: Đổi mật khẩu tài khoản người dùng

> _Mô tả luồng xử lý đối soát mật khẩu cũ và mã hóa cập nhật mật khẩu mới vào cơ sở dữ liệu._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor User as 👤 Người Dùng
    participant View as 🌐 View: Đổi Mật Khẩu
    participant Ctrl as 🎮 AuthController
    participant Model as 📦 NguoiDung Model
    participant DB as 🗄️ CSDL MySQL

    User->>View: Nhập mật khẩu cũ, mật khẩu mới, xác nhận mật khẩu mới
    User->>View: Bấm [Lưu Mật Khẩu Mới]
    View->>Ctrl: POST doi_mat_khau (mat_khau_cu, mat_khau_moi)
    Ctrl->>Model: layTheoId($_SESSION['user_id'])
    Model->>DB: SELECT password_hash FROM nguoi_dung WHERE id = ?
    DB-->>Model: Trả về password_hash hiện tại
    Model-->>Ctrl: Đối tượng xác thực

    alt Mật khẩu cũ không khớp
        Ctrl-->>View: Báo lỗi "Mật khẩu cũ không chính xác"
        View-->>User: Yêu cầu nhập lại mật khẩu cũ
    else Mật khẩu cũ khớp & Mật khẩu mới hợp lệ
        Ctrl->>Ctrl: password_hash($matKhauMoi, PASSWORD_BCRYPT)
        Ctrl->>Model: capNhatMatKhau($userId, $hashMoi)
        Model->>DB: UPDATE nguoi_dung SET password_hash = ? WHERE id = ?
        DB-->>Model: Cập nhật thành công (rowCount = 1)
        Model-->>Ctrl: Xác nhận đổi mật khẩu thành công
        Ctrl-->>View: Thông báo "Đổi mật khẩu thành công"
        View-->>User: Toast thành công & Đóng modal
    end
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Người Dùng" as User
participant "View: Đổi Mật Khẩu" as View
participant "AuthController" as Ctrl
participant "NguoiDung Model" as Model
database "MySQL InnoDB" as DB

User -> View: Nhập pass cũ & pass mới -> Bấm [Lưu]
activate View
View -> Ctrl: POST doi_mat_khau (cu, moi)
activate Ctrl

Ctrl -> Model: layThongTin(userId)
activate Model
Model -> DB: SELECT password_hash FROM nguoi_dung WHERE id = ?
activate DB
DB --> Model: password_hash
deactivate DB
Model --> Ctrl: Dữ liệu hiện tại
deactivate Model

alt Mật khẩu cũ đúng (verify == true)
    Ctrl -> Ctrl: Hash mật khẩu mới
    Ctrl -> Model: capNhatMatKhau(userId, hashMoi)
    activate Model
    Model -> DB: UPDATE nguoi_dung SET password_hash = ?
    activate DB
    DB --> Model: Thành công
    deactivate DB
    Model --> Ctrl: Hoàn tất
    deactivate Model
    Ctrl --> View: Báo thành công
    View --> User: Đổi mật khẩu thành công
else Sai mật khẩu cũ
    Ctrl --> View: Báo lỗi "Mật khẩu cũ không đúng"
    deactivate Ctrl
    View --> User: Yêu cầu nhập lại
end
deactivate View
@enduml
```

---

### 7.4. Sơ đồ tuần tự 4: Đăng bán nông sản mùa vụ kèm xử lý nén ảnh WebP

> _Mô tả thao tác Nông hộ tải ảnh lên, Controller tiếp nhận, tự động nén tối ưu định dạng WebP giảm 80% dung lượng và lưu thông tin mùa vụ vào CSDL._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor Farmer as 👨‍🌾 Nông Hộ
    participant View as 🌐 View: Đăng Nông Sản
    participant Ctrl as 🎮 SanPhamController
    participant ImgSvc as 🖼️ ImageCompressor (WebP)
    participant Model as 📦 SanPham Model
    participant DB as 🗄️ CSDL MySQL

    Farmer->>View: Nhập Tên nông sản, Loại, Giá sỉ, Tồn kho, Ngày thu hoạch
    Farmer->>View: Chọn file ảnh chụp tại vườn (JPG/PNG)
    Farmer->>View: Bấm [Đăng Bán Nông Sản]
    View->>Ctrl: POST multipart/form-data (data, file_anh)
    Ctrl->>ImgSvc: compressToWebP($uploadedFile, $quality = 80)
    ImgSvc->>ImgSvc: Chuyển đổi định dạng & Nén ảnh WebP
    ImgSvc-->>Ctrl: Trả về đường dẫn ảnh lưu trữ (assets/uploads/sp_xxx.webp)
    Ctrl->>Model: taoSanPhamMoi($data, $imagePath)
    Model->>DB: INSERT INTO san_pham (ma_nong_ho, ten_sp, gia_si, ton_kho, ngay_thu_hoach, hinh_anh, trang_thai)
    DB-->>Model: Trả về ID sản phẩm mới
    Model-->>Ctrl: Xác nhận lưu sản phẩm thành công
    Ctrl-->>View: Chuyển hướng về Danh sách sản phẩm của tôi
    View-->>Farmer: Hiển thị nông sản mới đăng lên đầu danh sách & Toast thành công
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Nông Hộ" as Farmer
participant "View: Đăng Sản Phẩm" as View
participant "SanPhamController" as Ctrl
participant "ImageCompressor" as Img
participant "SanPham Model" as Model
database "MySQL InnoDB" as DB

Farmer -> View: Nhập thông tin + Tải ảnh chụp vườn
activate View
View -> Ctrl: POST dang_san_pham (multipart/form-data)
activate Ctrl

Ctrl -> Img: compressToWebP(file_anh)
activate Img
Img -> Img: Nén tối ưu định dạng .webp
Img --> Ctrl: Đường dẫn file WebP
deactivate Img

Ctrl -> Model: taoSanPhamMoi(data, imagePath)
activate Model
Model -> DB: INSERT INTO san_pham (...)
activate DB
DB --> Model: ID sản phẩm mới
deactivate DB
Model --> Ctrl: Lưu thành công
deactivate Model

Ctrl --> View: Chuyển hướng trang
deactivate Ctrl
View --> Farmer: Hiển thị nông sản mới trên chợ
deactivate View
@enduml
```

---

### 7.5. Sơ đồ tuần tự 5: Quản lý nông sản: Ẩn/Hiện sản phẩm (Chìm xuống đáy kho)

> _Mô tả cơ chế cập nhật trạng thái `trang_thai = 0` (Ẩn) hoặc `trang_thai = 1` (Hiện), sắp xếp lại vị trí kho hàng tự động._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor Farmer as 👨‍🌾 Nông Hộ
    participant View as 🌐 View: Kho Nông Sản
    participant Ctrl as 🎮 SanPhamController
    participant Model as 📦 SanPham Model
    participant DB as 🗄️ CSDL MySQL

    Farmer->>View: Bấm nút [Ẩn] trên thẻ nông sản đang mở bán
    View->>Ctrl: POST doi_trang_thai (ma_san_pham, trang_thai_moi = 0)
    Ctrl->>Model: capNhatTrangThai($id, 0)
    Model->>DB: UPDATE san_pham SET trang_thai = 0 WHERE id = ? AND ma_nong_ho = ?
    DB-->>Model: rowCount = 1
    Model-->>Ctrl: Cập nhật thành công
    Ctrl->>Model: layDanhSachTheoNongHo($maNongHo)
    Model->>DB: SELECT * FROM san_pham ORDER BY trang_thai DESC, id DESC
    DB-->>Model: Trả về danh sách (các món ẩn tự chìm xuống cuối)
    Model-->>Ctrl: Danh sách đã tái sắp xếp
    Ctrl-->>View: Trả về HTML phân đoạn hoặc JSON cập nhật
    View-->>Farmer: Món hàng lập tức chìm xuống đáy kho mà không cần reload trang
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Nông Hộ" as Farmer
participant "View: Kho Của Tôi" as View
participant "SanPhamController" as Ctrl
participant "SanPham Model" as Model
database "MySQL InnoDB" as DB

Farmer -> View: Bấm nút [Ẩn sản phẩm]
activate View
View -> Ctrl: POST doi_trang_thai (id, trang_thai = 0)
activate Ctrl

Ctrl -> Model: capNhatTrangThai(id, 0)
activate Model
Model -> DB: UPDATE san_pham SET trang_thai = 0 WHERE id = ?
activate DB
DB --> Model: Cập nhật thành công
deactivate DB
Model --> Ctrl: Xác nhận
deactivate Model

Ctrl --> View: Trả về giao diện cập nhật
deactivate Ctrl
View --> Farmer: Sản phẩm tự động chìm xuống đáy kho
deactivate View
@enduml
```

---

### 7.6. Sơ đồ tuần tự 6: Người mua gửi đơn thương lượng giá từ Giỏ hàng Session

> _Mô tả luồng thương lái mở giỏ hàng, nhập khối lượng và mức giá đề xuất, Controller lưu đơn vào CSDL và gửi thông báo đẩy đến nhà vườn sở hữu nông sản._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor Buyer as 🛒 Người Mua
    participant View as 🌐 View: Giỏ Hàng
    participant Ctrl as 🎮 DonHangController
    participant Cart as 🧺 CartSession
    participant OrderModel as 📦 DonHang Model
    participant DB as 🗄️ CSDL MySQL

    Buyer->>View: Mở giỏ hàng, nhập số lượng & giá thương lượng đề xuất
    Buyer->>View: Bấm nút [Gửi Yêu Cầu Thương Lượng]
    View->>Ctrl: POST index.php?trang=gui_don_thuong_luong
    Ctrl->>Cart: layThongTinGioHang()
    Cart-->>Ctrl: Danh sách các món trong Session
    Ctrl->>OrderModel: taoDonHangMoi($buyerId, $nongHoId, $items, $giaDeXuat)

    OrderModel->>DB: INSERT INTO don_hang (ma_nguoi_mua, ma_nong_ho, tong_tien, trang_thai) VALUES (?, ?, ?, 'cho_bao_gia')
    DB-->>OrderModel: Trả về ma_don_hang (PK)

    loop Duyệt từng nông sản trong giỏ
        OrderModel->>DB: INSERT INTO chi_tiet_don_hang (ma_don_hang, ma_san_pham, so_luong, gia_thuong_luong) VALUES (?, ?, ?, ?)
        DB-->>OrderModel: Lưu thành công chi tiết
    end

    OrderModel-->>Ctrl: Tạo đơn hàng thương lượng thành công
    Ctrl->>Cart: xoaGioHang()
    Cart-->>Ctrl: Đã làm sạch Session giỏ hàng
    Ctrl-->>View: Chuyển hướng đến index.php?trang=don_mua
    View-->>Buyer: Hiển thị đơn ở trạng thái [Chờ Báo Giá] & Toast thông báo
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Người Mua" as Buyer
participant "View: Giỏ Hàng" as View
participant "DonHangController" as Ctrl
participant "Session Giỏ Hàng" as Cart
participant "DonHang Model" as Order
database "MySQL InnoDB" as DB

Buyer -> View: Nhập giá mặc cả -> Bấm [Gửi Đơn]
activate View
View -> Ctrl: POST gui_don_thuong_luong
activate Ctrl

Ctrl -> Cart: layThongTinGio()
activate Cart
Cart --> Ctrl: Danh sách nông sản
deactivate Cart

Ctrl -> Order: taoDonHang(buyerId, items, giaDeXuat)
activate Order
Order -> DB: INSERT INTO don_hang (trang_thai = 'cho_bao_gia')
activate DB
DB --> Order: ma_don_hang
Order -> DB: INSERT INTO chi_tiet_don_hang (...)
DB --> Order: Thành công
deactivate DB
Order --> Ctrl: Đã tạo đơn
deactivate Order

Ctrl -> Cart: xoaGioHang()
Ctrl --> View: Báo thành công
deactivate Ctrl
View --> Buyer: Hiển thị đơn hàng ở trạng thái Chờ Báo Giá
deactivate View
@enduml
```

---

### 7.7. Sơ đồ tuần tự 7: Nông hộ Báo giá lại & Chốt đơn kích hoạt Database Transaction trừ kho (ACID)

> _Mô tả quy trình nghiệp vụ cốt lõi: Nông hộ thương lượng bớt tiền, bấm Chốt Đơn kích hoạt Transaction khóa dòng (Row Lock), trừ hàng tồn kho và bảo đảm tính toàn vẹn tuyệt đối._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor Farmer as 👨‍🌾 Nông Hộ
    participant View as 🌐 View: Đơn Bán
    participant Ctrl as 🎮 DonHangController
    participant Model as 📦 DonHang Model
    participant StockModel as 📦 SanPham Model
    participant DB as 🗄️ CSDL MySQL (InnoDB)

    Farmer->>View: Mở đơn thương lượng, nhập Tiền giảm (ví dụ: bớt 20.000 đ)
    Farmer->>View: Bấm nút [Đồng Ý Chốt Đơn & Trừ Kho]
    View->>Ctrl: POST index.php?trang=chot_don (ma_don_hang, giam_gia)

    Ctrl->>Model: chotDonHangTransaction($maDonHang, $giamGia)
    Note over Model,DB: BẮT ĐẦU TRANSACTION (ACID)
    Model->>DB: START TRANSACTION

    Model->>DB: SELECT ma_san_pham, so_luong FROM chi_tiet_don_hang WHERE ma_don_hang = ?
    DB-->>Model: Trả về danh sách mặt hàng và số lượng cần mua

    loop Kiểm tra & Khóa tồn kho từng mặt hàng
        Model->>StockModel: kiemTraTonKhoVaKhoa($maSP)
        StockModel->>DB: SELECT ton_kho FROM san_pham WHERE id = ? FOR UPDATE
        DB-->>StockModel: Trả về tồn kho thực tế

        alt Tồn kho không đủ (ton_kho < so_luong)
            StockModel-->>Model: Thiếu hàng trong kho
            Model->>DB: ROLLBACK
            Model-->>Ctrl: Lỗi "Kho không đủ số lượng để chốt đơn"
            Ctrl-->>View: Hiển thị thông báo thất bại
            View-->>Farmer: Báo thiếu hàng và giữ nguyên trạng thái
        else Tồn kho thỏa mãn
            StockModel->>DB: UPDATE san_pham SET ton_kho = ton_kho - ? WHERE id = ?
            DB-->>StockModel: Đã trừ kho thành công
        end
    end

    Model->>DB: UPDATE don_hang SET trang_thai = 'da_chot', tien_giam = ?, tong_tien = ? WHERE id = ?
    DB-->>Model: Cập nhật đơn hàng thành công
    Model->>DB: COMMIT
    Note over Model,DB: HOÀN TẤT TRANSACTION

    Model-->>Ctrl: Chốt đơn và trừ kho an toàn 100%
    Ctrl-->>View: Cập nhật trạng thái đơn thành [Đã Chốt]
    View-->>Farmer: Hiển thị Toast chốt đơn thành công & Cập nhật tồn kho mới
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Nông Hộ" as Farmer
participant "View: Quản Lý Đơn" as View
participant "DonHangController" as Ctrl
participant "DonHang Model" as Order
participant "SanPham Model" as Stock
database "MySQL InnoDB" as DB

Farmer -> View: Nhập tiền giảm -> Bấm [Chốt Đơn Trừ Kho]
activate View
View -> Ctrl: POST chot_don (ma_don_hang, giam_gia)
activate Ctrl

Ctrl -> Order: chotDonVaTruKho(maDon, giamGia)
activate Order
Order -> DB: START TRANSACTION
activate DB

Order -> Stock: kiemTraKhoaDong(maSP)
activate Stock
Stock -> DB: SELECT ton_kho FROM san_pham FOR UPDATE
DB --> Stock: ton_kho hiện tại

alt Tồn kho đủ
    Stock -> DB: UPDATE san_pham SET ton_kho = ton_kho - soLuong
    DB --> Stock: Trừ kho thành công
    deactivate Stock
    Order -> DB: UPDATE don_hang SET trang_thai = 'da_chot'
    DB --> Order: Thành công
    Order -> DB: COMMIT
    deactivate DB
    Order --> Ctrl: Hoàn tất giao dịch
    Ctrl --> View: Chốt đơn thành công
    View --> Farmer: Cập nhật thẻ đơn [Đã Chốt]
else Thiếu hàng
    Stock --> Order: Không đủ hàng
    Order -> DB: ROLLBACK
    Order --> Ctrl: Lỗi thiếu kho
    deactivate Order
    Ctrl --> View: Thông báo lỗi
    deactivate Ctrl
    View --> Farmer: Cảnh báo không đủ hàng
end
deactivate View
@enduml
```

---

### 7.8. Sơ đồ tuần tự 8: Động cơ Smart Matching tự động ghép nối cung - cầu 5 tiêu chí

> _Mô tả cách thức hệ thống quét CSDL, áp dụng thuật toán 5 tiêu chí (Danh mục & tên quả, tồn kho, khoảng cách địa lý, giá trần, mùa vụ) để trả về danh sách nhà vườn tương thích 100%._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor Buyer as 🛒 Người Mua
    participant View as 🌐 View: Tìm Nguồn Cung
    participant Ctrl as 🎮 SmartMatchingController
    participant Engine as ⚙️ SmartMatchingEngine
    participant DemandModel as 📦 NhuCau Model
    participant FarmModel as 📦 SanPham Model
    participant DB as 🗄️ CSDL MySQL

    Buyer->>View: Đăng nhu cầu: Cần 1.5 tấn Bưởi Da Xanh tại Vĩnh Long, giá <= 50k
    Buyer->>View: Bấm [Tìm Vườn Ghép Nối]
    View->>Ctrl: GET index.php?trang=smart_matching&ma_nhu_cau=12
    Ctrl->>DemandModel: layChiTietNhuCau(12)
    DemandModel->>DB: SELECT * FROM nhu_cau WHERE id = 12
    DB-->>DemandModel: Dữ liệu nhu cầu thu mua
    DemandModel-->>Ctrl: Đối tượng NhuCau

    Ctrl->>FarmModel: layNongSanDangBan()
    FarmModel->>DB: SELECT sp.*, nd.tinh_thanh, nd.vi_do, nd.kinh_do FROM san_pham sp JOIN nguoi_dung nd ON sp.ma_nong_ho = nd.id WHERE sp.trang_thai = 1
    DB-->>FarmModel: Danh sách các vườn đang có nông sản mở bán
    FarmModel-->>Ctrl: Danh sách nguồn cung tiềm năng

    Ctrl->>Engine: tinhDiemTuongThich($nhuCau, $dsNguonCung)
    loop Quét qua từng nhà vườn
        Engine->>Engine: 1. Khớp loại nông sản? (+40 điểm, sai loại => 0 điểm bỏ qua)
        Engine->>Engine: 2. Tính tỷ lệ đáp ứng tồn kho: min(1, ton_kho / nhu_cau) * 30
        Engine->>Engine: 3. So khớp giá: gia_si <= gia_tran (+15), đắt hơn > 30% (-15 điểm phạt)
        Engine->>Engine: 4. Cùng tỉnh thành? (+10 điểm)
        Engine->>Engine: 5. Kịp ngày thu hoạch trước hạn giao? (+5 điểm)
    end
    Engine-->>Ctrl: Danh sách nhà vườn đã gán Điểm Matching (%) và xếp hạng giảm dần
    Ctrl-->>View: Trả về kết quả ghép nối trực quan
    View-->>Buyer: Hiển thị top vườn phù hợp (vd: Vườn Bác Ba 95%, Vườn Cô Sáu 82%) kèm nút gọi 1-chạm
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Người Mua" as Buyer
participant "View: Nhu Cầu" as View
participant "SmartMatchingController" as Ctrl
participant "SmartMatchingEngine" as Engine
participant "SanPham Model" as FarmModel
database "MySQL InnoDB" as DB

Buyer -> View: Đăng nhu cầu & Bấm [Tìm Nhà Vườn]
activate View
View -> Ctrl: GET goi_y_matching (ma_nhu_cau)
activate Ctrl

Ctrl -> FarmModel: layDanhSachVuonDangBan()
activate FarmModel
FarmModel -> DB: SELECT sp.*, nd.tinh_thanh FROM san_pham JOIN nguoi_dung
activate DB
DB --> FarmModel: Danh sách nông sản đang bán
deactivate DB
FarmModel --> Ctrl: ds_nong_san
deactivate FarmModel

Ctrl -> Engine: tinhDiemMatching(nhuCau, ds_nong_san)
activate Engine
Engine -> Engine: 1. Khớp loại nông sản (+40đ)
Engine -> Engine: 2. Tỷ lệ đáp ứng kho (+30đ)
Engine -> Engine: 3. Tương thích giá (+15đ / phạt -15đ)
Engine -> Engine: 4. Cùng tỉnh thành (+10đ)
Engine -> Engine: 5. Kịp mùa vụ (+5đ)
Engine --> Ctrl: Danh sách kèm số điểm % sắp xếp giảm dần
deactivate Engine

Ctrl --> View: Trả về kết quả ghép nối
deactivate Ctrl
View --> Buyer: Hiển thị các vườn điểm cao nhất kèm nút gọi 1-chạm
deactivate View
@enduml
```

---

### 7.9. Sơ đồ tuần tự 9: Người mua xác nhận đã nhận hàng & Hoàn tất chu trình đơn

> _Mô tả thao tác Người mua kiểm tra hàng khi xe tải giao tới vườn và bấm xác nhận hoàn tất giao dịch._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor Buyer as 🛒 Người Mua
    participant View as 🌐 View: Chi Tiết Đơn
    participant Ctrl as 🎮 DonHangController
    participant Model as 📦 DonHang Model
    participant DB as 🗄️ CSDL MySQL

    Buyer->>View: Kiểm tra nông sản thực tế & Bấm nút [Xác Nhận Đã Nhận Đủ Hàng]
    View->>Ctrl: POST xac_nhan_hoan_thanh (ma_don_hang)
    Ctrl->>Model: capNhatTrangThai($maDonHang, 'da_hoan_thanh')
    Model->>DB: UPDATE don_hang SET trang_thai = 'da_hoan_thanh', ngay_hoan_thanh = NOW() WHERE id = ? AND ma_nguoi_mua = ?
    DB-->>Model: rowCount = 1
    Model-->>Ctrl: Đơn hàng hoàn tất
    Ctrl-->>View: Chuyển trạng thái thẻ đơn sang [Hoàn Tất]
    View-->>Buyer: Toast thông báo chúc mừng & Mở form đánh giá nhà vườn
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Người Mua" as Buyer
participant "View: Đơn Mua" as View
participant "DonHangController" as Ctrl
participant "DonHang Model" as Model
database "MySQL InnoDB" as DB

Buyer -> View: Bấm [Xác Nhận Đã Nhận Đủ Hàng]
activate View
View -> Ctrl: POST xac_nhan_hoan_thanh (ma_don)
activate Ctrl

Ctrl -> Model: capNhatTrangThai(ma_don, 'da_hoan_thanh')
activate Model
Model -> DB: UPDATE don_hang SET trang_thai = 'da_hoan_thanh' WHERE id = ?
activate DB
DB --> Model: Thành công
deactivate DB
Model --> Ctrl: Cập nhật xong
deactivate Model

Ctrl --> View: Trả về trạng thái mới
deactivate Ctrl
View --> Buyer: Đơn hàng chuyển sang trạng thái Hoàn Tất
deactivate View
@enduml
```

---

### 7.10. Sơ đồ tuần tự 10: Quản trị viên thẩm định gọi 1-chạm & Phê duyệt hồ sơ Nông hộ

> _Mô tả quy trình Quản trị viên gọi điện một chạm (`tel:`) xác minh vườn thật và cập nhật cờ `da_duyet = 1` cho tài khoản nhà vườn._

#### Sơ đồ trực quan (Mermaid):

```mermaid
sequenceDiagram
    autonumber
    actor Admin as 👨‍💼 Quản Trị Viên
    participant View as 🌐 View: Admin Nông Hộ
    participant Ctrl as 🎮 AdminController
    participant Model as 📦 NguoiDung Model
    participant DB as 🗄️ CSDL MySQL

    Admin->>View: Mở danh sách hồ sơ nhà vườn chờ duyệt
    Admin->>View: Bấm nút gọi 1-chạm (tel:SĐT) để gọi điện thẩm định
    View-->>Admin: Mở ứng dụng gọi điện thoại trên thiết bị
    Note over Admin,View: Admin gọi nói chuyện, xác minh vị trí vườn & diện tích

    alt Xác minh nhà vườn thật & đủ điều kiện
        Admin->>View: Bấm nút [Phê Duyệt Hồ Sơ]
        View->>Ctrl: POST duyet_ho_so (ma_nong_ho, da_duyet = 1)
        Ctrl->>Model: capNhatPheDuyet($maNongHo, 1)
        Model->>DB: UPDATE nguoi_dung SET da_duyet = 1 WHERE id = ?
        DB-->>Model: rowCount = 1
        Model-->>Ctrl: Cập nhật thành công
        Ctrl-->>View: Trả về trạng thái Đã Duyệt (Huy hiệu tích xanh)
        View-->>Admin: Hồ sơ hiển thị huy hiệu [Đã Xác Minh]
    else Không liên lạc được / Hồ sơ ảo
        Admin->>View: Bấm nút [Từ Chối / Khóa Tài Khoản]
        View->>Ctrl: POST khoa_tai_khoan (ma_nong_ho, ly_do)
        Ctrl->>Model: khoaTaiKhoan($maNongHo, $lyDo)
        Model->>DB: UPDATE nguoi_dung SET da_khoa = 1 WHERE id = ?
        DB-->>Model: rowCount = 1
        Model-->>Ctrl: Đã khóa tài khoản
        Ctrl-->>View: Gỡ hồ sơ khỏi danh sách hoạt động
        View-->>Admin: Thông báo đã xử lý khóa tài khoản
    end
```

#### Mã nguồn PlantUML chuẩn Visual Paradigm:

```plantuml
@startuml
!theme plain
skinparam backgroundColor #FFFFFF
skinparam defaultFontName "Arial"
autonumber

skinparam sequence {
    ParticipantBackgroundColor #87CEEB
    ParticipantBorderColor #000000
    ParticipantBorderThickness 1.2
    ParticipantFontColor #000000
    ParticipantFontStyle bold
    ActorBackgroundColor #87CEEB
    ActorBorderColor #000000
    LifeLineBorderColor #000000
    LifeLineBackgroundColor #87CEEB
    ArrowColor #000000
    ArrowThickness 1.2
}

actor "Quản Trị Viên" as Admin
participant "View: Duyệt Hồ Sơ" as View
participant "AdminController" as Ctrl
participant "NguoiDung Model" as Model
database "MySQL InnoDB" as DB

Admin -> View: Bấm gọi 1-chạm thẩm định (tel:SĐT)
View --> Admin: Mở cuộc gọi điện thoại trực tiếp

alt Thẩm định đạt chuẩn
    Admin -> View: Bấm [Phê Duyệt]
    activate View
    View -> Ctrl: POST duyet_ho_so (ma_nong_ho)
    activate Ctrl
    Ctrl -> Model: capNhatDuyet(ma_nong_ho, 1)
    activate Model
    Model -> DB: UPDATE nguoi_dung SET da_duyet = 1 WHERE id = ?
    activate DB
    DB --> Model: Thành công
    deactivate DB
    Model --> Ctrl: Xác nhận duyệt
    deactivate Model
    Ctrl --> View: Báo thành công
    deactivate Ctrl
    View --> Admin: Cấp tích xanh xác minh nhà vườn
else Không đạt / Gian lận
    Admin -> View: Bấm [Khóa Tài Khoản]
    View -> Ctrl: POST khoa_tai_khoan (ma_nong_ho)
    activate Ctrl
    Ctrl -> Model: capNhatKhoa(ma_nong_ho, 1)
    activate Model
    Model -> DB: UPDATE nguoi_dung SET da_khoa = 1 WHERE id = ?
    activate DB
    DB --> Model: Đã khóa
    deactivate DB
    Model --> Ctrl: Hoàn tất
    deactivate Model
    Ctrl --> View: Báo đã khóa
    deactivate Ctrl
    View --> Admin: Loại bỏ hồ sơ khỏi hệ thống
    deactivate View
end
@enduml
```

---

### 7.11. Prompt mẫu dán cho AI (ChatGPT / Claude / Gemini) tự tạo toàn bộ Sơ đồ Tuần tự chuẩn bài giảng

> _Bạn chỉ cần copy nguyên văn đoạn prompt dưới đây dán vào ChatGPT hoặc bất kỳ AI nào để yêu cầu vẽ hoặc tinh chỉnh Sơ đồ tuần tự:_

```text
[PROMPT COPY DÁN CHO AI: VẼ SƠ ĐỒ TUẦN TỰ SEQUENCE DIAGRAM CHUẨN VISUAL PARADIGM THEO MÔ HÌNH MVC]

Bạn là chuyên gia phân tích thiết kế hệ thống phần mềm (UML Specialist). Hãy vẽ Sơ đồ tuần tự (Sequence Diagram) cho các quy trình nghiệp vụ của đồ án "Hệ thống Quản lý Nông Hộ App" bằng mã nguồn PlantUML, tuân thủ đúng định dạng và phong cách công cụ Visual Paradigm theo chuẩn kiến trúc MVC:

1. Phân tầng kiến trúc trong sơ đồ tuần tự:
   - Tác nhân (Actor): Người Dùng (hoặc Nông Hộ / Người Mua / Admin).
   - Lớp biên (Boundary/View): Giao diện HTML5/Web Browser.
   - Lớp điều khiển (Controller): Bộ điều khiển tiếp nhận Router (AuthController, SanPhamController, DonHangController, SmartMatchingController, AdminController).
   - Lớp thực thể (Model): Tầng xử lý nghiệp vụ dữ liệu (NguoiDung, SanPham, DonHang, NhuCau).
   - Cơ sở dữ liệu (Database): MySQL InnoDB lưu trữ dữ liệu an toàn.

2. Danh sách các quy trình nghiệp vụ được chia nhỏ:
   - Luồng 1: Đăng ký tài khoản người dùng mới (Kiểm tra định dạng, trùng SĐT, Bcrypt hash).
   - Luồng 2: Đăng nhập & Xác thực phân quyền 3 vai trò (Bcrypt verify, phân quyền Session).
   - Luồng 3: Đổi mật khẩu tài khoản người dùng (Verify pass cũ, cập nhật pass mới).
   - Luồng 4: Đăng bán nông sản mùa vụ kèm nén ảnh WebP (Xử lý ảnh WebP, lưu CSDL).
   - Luồng 5: Quản lý nông sản: Ẩn/Hiện sản phẩm (Chìm xuống đáy kho khi ẩn).
   - Luồng 6: Người mua gửi đơn thương lượng giá từ Giỏ hàng Session.
   - Luồng 7: Nông hộ Báo giá lại & Chốt đơn trừ kho tự động (ACID Transaction + FOR UPDATE).
   - Luồng 8: Động cơ Smart Matching tự động ghép nối cung - cầu 5 tiêu chí.
   - Luồng 9: Người mua xác nhận đã nhận hàng & Hoàn tất chu trình đơn.
   - Luồng 10: Quản trị viên gọi 1-chạm thẩm định & Phê duyệt hồ sơ Nông hộ.

3. Quy cách thẩm mỹ Visual Paradigm:
   - Màu sắc chủ đạo: Các participant và actor có nền xanh da trời (#87CEEB), viền đen (#000000, thickness 1.2), chữ đen in đậm.
   - Đường sinh tồn (Lifeline): Nét đứt màu đen.
   - Hộp kích hoạt (Activation Box): Hình chữ nhật màu xanh (#87CEEB) khi thành phần đang xử lý logic.
   - Thông điệp đồng bộ: Mũi tên nét liền đầu nhọn (->), thông điệp trả về: Mũi tên nét đứt (-->).
   - Có đánh số thứ tự thông điệp tự động (autonumber).

4. Yêu cầu đầu ra:
   - Xuất mã nguồn PlantUML hoàn chỉnh cho từng luồng để người dùng dán vào PlantText.com hoặc Visual Paradigm xem ngay.
```

---

## 🗄️ 8. THIẾT KẾ CƠ SỞ DỮ LIỆU (CSDL CHUẨN 6 BẢNG INNODB)

Cơ sở dữ liệu MySQL Engine **InnoDB** gồm 6 bảng chuẩn hóa, có đầy đủ khóa chính (PK) và khóa ngoại (FK) ràng buộc toàn vẹn:

```mermaid
erDiagram
    NGUOI_DUNG ||--o{ SAN_PHAM : "nông hộ đăng bán"
    NGUOI_DUNG ||--o{ DON_HANG : "người mua đặt đơn"
    NGUOI_DUNG ||--o{ NHU_CAU : "người mua đăng tin thu mua"
    NGUOI_DUNG ||--o{ THONG_BAO : "nhận thông báo hệ thống"

    DANH_MUC ||--o{ SAN_PHAM : "phân loại nông sản"
    DANH_MUC ||--o{ NHU_CAU : "phân loại nhu cầu"

    SAN_PHAM ||--o{ DON_HANG : "sản phẩm trong đơn"

    NGUOI_DUNG {
        int ma_nguoi_dung PK "Khóa chính"
        varchar sdt UK "SĐT đăng nhập (10 số, duy nhất)"
        varchar mat_khau "Mã hóa mật khẩu Bcrypt"
        varchar ho_ten "Tên người dùng / Tên nhà vườn"
        enum vai_tro "nong_ho | nguoi_mua | admin"
        varchar tinh "Tỉnh thành"
        text dia_chi "Địa chỉ chi tiết"
        enum trang_thai "cho_duyet | da_duyet | bi_khoa"
        tinyint phai_doi_mk "1: Đang dùng pass tạm (bắt đổi mới)"
    }

    DANH_MUC {
        int ma_danh_muc PK "Khóa chính"
        varchar ten_danh_muc UK "Tên danh mục (Trái cây, Rau củ...)"
        text mo_ta "Mô tả ngắn"
    }

    SAN_PHAM {
        int ma_san_pham PK "Khóa chính"
        int ma_nong_ho FK "Chủ vườn"
        int ma_danh_muc FK "Danh mục"
        varchar ten "Tên nông sản"
        decimal gia "Giá niêm yết (để trống nếu liên hệ)"
        varchar don_vi_gia "Đơn vị tính giá (mỗi kg, mỗi tấn...)"
        decimal san_luong "Khối lượng trong kho"
        varchar don_vi_san_luong "Đơn vị kho (tấn, kg, sọt...)"
        enum tinh_trang "con_hang | sap_thu_hoach | het_hang"
        date ngay_thu_hoach "Ngày dự kiến thu hoạch (nếu có)"
        varchar anh "Ảnh nông sản đại diện"
        tinyint an "0: Đang bán, 1: Ẩn (tự chìm xuống đáy)"
    }

    DON_HANG {
        int ma_don_hang PK "Khóa chính"
        int ma_nguoi_mua FK "Người mua"
        int ma_san_pham FK "Nông sản đặt mua"
        decimal so_luong "Số lượng đặt"
        varchar don_vi "Đơn vị đặt"
        decimal gia "Đơn giá chốt/thương lượng"
        decimal tong_tien "Thành tiền thực tế sau khi nông hộ bớt"
        enum trang_thai "moi | da_bao_gia | da_xac_nhan | hoan_thanh | da_huy"
        text ghi_chu "Ghi chú giao nhận / thỏa thuận"
    }

    NHU_CAU {
        int ma_nhu_cau PK "Khóa chính"
        int ma_nguoi_mua FK "Người mua cần gom hàng"
        int ma_danh_muc FK "Danh mục"
        varchar ten_nong_san "Loại nông sản cần tìm"
        decimal so_luong "Khối lượng cần gom"
        decimal gia_toi_da "Giá trần có thể trả"
        varchar tinh "Tỉnh cần nhận hàng"
        date han_can "Ngày chót cần hàng"
    }

    THONG_BAO {
        int ma_thong_bao PK "Khóa chính"
        int ma_nguoi_dung FK "Người nhận"
        text noi_dung "Nội dung thông báo"
        tinyint da_doc "0: Chưa đọc, 1: Đã đọc"
    }
```

---

## 📁 9. CẤU TRÚC THƯ MỤC SOURCE CODE MVC

```
nongho-app/
├── index.php                      # Bộ điều phối trung tâm (Router tiếp nhận và chuyển tiếp mọi trang)
├── config.php                     # Kết nối MySQL, hàm tiện ích, quy đổi đơn vị, so khớp từ khóa
│
├── models/                        # TẦNG DỮ LIỆU (MODEL)
│   ├── NguoiDung.php              # Xử lý tài khoản, duyệt nông hộ, cấp mật khẩu tạm
│   ├── DanhMuc.php               # Quản lý danh mục nông sản, chống trùng lặp
│   ├── SanPham.php               # Đăng bán, kho hàng, trừ tồn kho an toàn bằng Transaction
│   ├── DonHang.php               # Quy trình 3 bước, tính toán bớt tiền, báo cáo doanh thu & chi tiêu
│   ├── NhuCau.php                # Tin thu mua, thuật toán ghép nối Smart Matching (%)
│   └── ThongBao.php              # Quản lý lịch sử thông báo hệ thống
│
├── controllers/                   # TẦNG ĐIỀU KHIỂN (CONTROLLER)
│   ├── AuthController.php        # Đăng ký, Đăng nhập SĐT, Đổi mật khẩu
│   ├── SanPhamController.php     # Sàn nông sản, xem chi tiết, quản lý kho
│   ├── DonHangController.php     # Giỏ hàng, gửi đơn, báo giá lại, chốt đơn, hoàn thành
│   ├── NhuCauController.php      # Đăng tin thu mua, ghép nối nhu cầu
│   ├── AdminController.php       # Duyệt nông hộ, cấp mật khẩu tạm, quản lý danh mục
│   └── HoSoController.php        # Xem báo cáo KPI 4 thẻ và sửa thông tin cá nhân
│
├── views/                         # TẦNG GIAO DIỆN (VIEW)
│   ├── layouts/                  # Header, Footer hotline, Mobile dock điều hướng dưới đáy
│   ├── auth/                     # Màn hình đăng nhập, đăng ký bằng SĐT
│   ├── public/                   # Trang chủ sàn nông sản, bộ lọc tỉnh động, chi tiết sản phẩm
│   ├── nong_ho/                  # Kho hàng, form đăng bán, tab ghép nối %, báo cáo hồ sơ
│   ├── nguoi_mua/                # Giỏ hàng, đơn mua của tôi, tin thu mua, báo cáo chi tiêu
│   └── admin/                    # Bảng quản trị: duyệt nhà vườn gọi 1-chạm, cấp pass tạm
│
└── assets/                        # TÀI NGUYÊN GIAO DIỆN
    ├── css/                      # CSS toàn hệ thống, Lucian UX/UI theme, Dark mode
    ├── js/                       # Nén ảnh Canvas, AJAX lọc động, Toast thông báo
    └── uploads/                  # Thư mục lưu ảnh nông sản đã được nén tối ưu
```

---

## 🏆 10. LỜI KẾT & TÂM ĐẮC CỦA EM VỀ DỰ ÁN

Qua quá trình xây dựng dự án này, em tâm đắc nhất ở 3 điểm:

1. **Tính ứng dụng thực tiễn:** Không làm những tính năng "viển vông" xa vời, mà bám sát từng thói quen của người nông dân miền Tây: đăng nhập bằng số điện thoại, bấm vào SĐT là gọi ngay, cho đăng bán đón đầu mùa vụ khi trái còn trên cây, và có quy trình thương lượng giá tiền y như ngoài chợ nổi.
2. **Loại bỏ sự phi logic:** Từng phép toán (như tính tiền theo đơn giá chốt, trừ tiền giảm giá rõ ràng, loại bỏ việc cộng dồn các đơn vị khác nhau thành tấn) đều được em rà soát và chuẩn hóa cẩn thận để không có bất kỳ mâu thuẫn số liệu nào.
3. **Kỹ thuật nền tảng vững vàng:** Kiến trúc MVC thuần sạch sẽ, dễ bảo trì; cơ sở dữ liệu InnoDB 6 bảng ràng buộc khóa ngoại chặt chẽ; tự động nén ảnh nhẹ máy giúp trang web chạy mượt mà ngay cả khi dùng sóng 3G/4G yếu ở vùng nông thôn.
