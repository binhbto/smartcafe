# SmartCafe — một quán cà phê, một Admin

Bản chuyển đổi độc lập từ repository **binhbto/binh_project**, không ghi lên GitHub gốc.

## 1. Chuẩn bị
- Laragon có PHP **8.3 trở lên** phù hợp với `composer.lock` (PHP CLI và PHP của Laragon cần cùng phiên bản), Composer 2, MySQL 8.4 hoặc MySQL 8 tương thích. Bản SQL đã đổi collation về utf8mb4_unicode_ci; MariaDB chưa được kiểm thử.
- Bật MySQL trong Laragon. Mở VS Code tại thư mục dự án giải nén có `artisan` và `composer.json`.
- Không ghi đè thư mục đang chạy và **không import SQL mới lên database đang dùng**. Tạo database mới để có thể quay lại bản cũ.

## 2. Cài mới từ bản SQL đã chuyển đổi

1. Giải nén ZIP vào một thư mục riêng, ví dụ `D:\laragon\www\SmartCafe-SingleStore`.
2. Từ phpMyAdmin (`http://localhost/phpmyadmin/`), tạo database tên `smartcafe_single` với collation `utf8mb4_unicode_ci`. Chọn database vừa tạo, vào Import, chọn `smartcafe.sql` trong project (hoặc file SQL riêng đính kèm — hai file giống nhau).
3. Trong Terminal PowerShell, tại thư mục có artisan:

```powershell
composer install --prefer-dist
Copy-Item .env.example .env
php artisan key:generate
php artisan config:clear
php artisan db:show
```

Nếu đã có .env thì không chạy Copy-Item, chỉ sửa thông tin sau:

```ini
APP_ENV=local
APP_DEBUG=false
APP_URL=http://127.0.0.1:8000
APP_TIMEZONE=Asia/Ho_Chi_Minh
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=smartcafe_single
DB_USERNAME=root
DB_PASSWORD=
DB_TIMEZONE="+07:00"
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
```

Nếu MySQL có mật khẩu, điền mật khẩu thật. Dùng session/cache file để tránh lỗi thiếu bảng sessions/cache bạn gặp với dự án cũ.

4. **Thiết lập Admin trước khi mở website**. Do dữ liệu cũ là dữ liệu mẫu công khai, không dùng mật khẩu cũ để triển khai. Lệnh sau cho phép nhập tên, email và mật khẩu mới (ẩn khi nhập):

```powershell
php artisan smartcafe:setup-admin
```

Đây là tài khoản Admin duy nhất (ID 1 trong bản SQL đã chuyển). Không có mật khẩu mặc định mới được viết cứng trong code. Muốn thử nghiệm tài khoản nhân viên, dùng ID trong bảng users, ví dụ:

```powershell
php artisan smartcafe:reset-staff-password 100002
php artisan smartcafe:reset-staff-password 100004
```

Tra email tương ứng trong phpMyAdmin. Không cần tự nhập mật khẩu thô vào bảng users. Mật khẩu mới sẽ được băm bằng Hash::make.

5. Khởi động:

```powershell
php artisan serve
```

Mở http://127.0.0.1:8000 rồi đăng nhập bằng thông tin ở bước 4. Giao diện chủ yếu dùng Blade và CDN sẵn có từ dự án gốc, cần Internet để tải thư viện CSS/icon/biểu đồ. Không cần npm cho các màn hình Blade hiện tại.

Không chạy `migrate:fresh`, `migrate:refresh`, `db:seed` hoặc `composer update` để tránh xóa dữ liệu hay thay đổi thư viện. SQL đã chứa schema ứng dụng; các migration mặc định chỉ cần chạy nếu muốn tạo thêm bảng Laravel. `php artisan migrate` có thể dùng sau import SQL mới để tạo bảng framework còn thiếu; sao lưu trước.

## 3. Chuyển đổi database cũ thực tế

**Chỉ thực hiện nếu database cũ đúng schema đa chi nhánh của binhbto/binh_project.** Database 23 bảng đã chỉnh tay ở một repo khác không phải schema đầu vào được hỗ trợ.

- Dừng website cũ, export FULL database bằng phpMyAdmin, bao gồm cấu trúc và dữ liệu; lưu backup ngoài thư mục dự án. Kiểm tra import backup vào một database mới, ví dụ smartcafe_upgrade.
- Dùng mã nguồn mới, cấu hình .env trỏ vào database bản sao smartcafe_upgrade và chạy:

```powershell
php artisan down
php artisan config:clear
php artisan migrate:status
php artisan migrate
php artisan smartcafe:setup-admin
php artisan up
```

Migration `2026_12_27_000000_convert_to_single_store.php` thực hiện chuyển dữ liệu, bỏ FK/index/cột chi nhánh, đổi bảng inventory và revenue_targets, cập nhật vai trò, vô hiệu hóa Admin dư và xóa bảng OTP. Nếu đã import SQL mới thì migration chuyển đổi không thực hiện lại việc gộp.

MySQL tự commit DDL: không thể rollback toàn bộ bằng transaction. Nếu migration báo lỗi, **không chạy lại trên database đã chuyển dở** và không dùng migrate:rollback; hãy khôi phục từ bản backup sang một database khác. Migration được xây dựng theo schema gốc nhưng chưa chạy thực tế trên MySQL trong môi trường tạo bản ZIP.

## 4. Quy tắc chuyển đổi

- Ba vai trò: admin, cashier, barista. Quản trị duy nhất ưu tiên tài khoản cấp cao cũ đang hoạt động; nếu không có, chọn ID nhỏ nhất của Admin đang hoạt động. 50 Admin dư trong SQL mẫu được chuyển sang inactive, giữ thông tin và quan hệ lịch sử; không có chức năng tạo thêm Admin qua web. Admin có thể chỉnh tên/email/mật khẩu của chính mình. Thu ngân và pha chế được giữ nguyên.
- Gộp tồn kho theo ingredient_id: tổng tồn, tổng định mức, giữ ID nhỏ nhất và cập nhật cuối cùng. Trạng thái hết món được chuyển sang products.is_available; ưu tiên ngừng bán nếu có dữ liệu cũ báo hết. Không xóa nguyên liệu.
- Xóa dữ liệu phân công chi nhánh và cấu hình OTP; bỏ branch_id cùng ràng buộc và các index chi nhánh. Lịch sử giao dịch và tài khoản vẫn giữ. Lịch sử số tồn trước/sau là số tại thời điểm phát sinh cũ, không phải chuỗi số dư tổng của quán mới.
- Hóa đơn, chi tiết, thanh toán, nhập hàng, bảng lương, ca làm, công thức, nhà cung cấp được giữ các ID. Bảng lương lịch sử có thể trùng kỳ vì gộp nhiều điểm bán; không tự cộng lại hoặc trả lương lần hai. Giữ tất cả mục tiêu KPI cá nhân cũ ở bảng revenue_targets để đối soát; dashboard tổng hợp cùng ngày và trạng thái. Một số kỳ cũ chồng lấn nên cần rà soát trước khi dùng cho KPI chính thức.
- Giữ tài khoản mẫu và hash để bảo toàn dữ liệu; hãy đổi mật khẩu tất cả tài khoản hoạt động trước khi dùng ngoài localhost. Bỏ OTP, bỏ đăng nhập PIN mô phỏng phía trình duyệt; không dùng tài khoản demo viết cứng, đăng nhập bằng email/mật khẩu Laravel, giới hạn 5 lần sai theo email/IP trong 60 giây.
- Admin được truy cập cả ba khu vực; Cashier và Barista chỉ được truy cập khu vực của vai trò; tài khoản inactive bị cấm. Khách QR chỉ xem trạng thái đơn do phiên hiện tại tạo ra.
- Thêm trang quản trị hệ thống trong menu Admin, quản lý KPI, báo cáo 12 tháng, danh mục nhà cung cấp và hồ sơ Admin. Các chức năng so sánh nhiều chi nhánh không còn vì không áp dụng. Giữ phong cách Dashboard/Thu ngân/Pha chế gốc và màn hình đặt QR; chỉnh riêng màn hình đăng nhập để bỏ các tính năng mô phỏng.

## 5. Kiểm thử trên máy Laragon

```powershell
php artisan test
php artisan route:list
```

Đã bổ sung Feature/RoleAccessTest cho điều hướng đăng nhập, quyền từng vai trò, tài khoản inactive, giới hạn đăng nhập, và riêng tư trạng thái đơn. PHPUnit dùng SQLite in-memory; không chạy trên database thật. Cần extension pdo_sqlite được bật nếu test yêu cầu.

Checklist thủ công sau import:
- Đăng nhập Admin trực tiếp, không OTP; vào Dashboard, quản trị hệ thống, KPI, kho và nhân sự.
- Đăng nhập Cashier; thử vào /admin/dashboard và /barista (phải 403).
- Đăng nhập Barista; thử vào /admin/dashboard và /cashier (phải 403).
- Tạo hóa đơn tại bàn, chọn món, thanh toán tiền mặt; kiểm tra món xuất hiện ở hàng chờ pha chế, thao tác nhận pha, hoàn tất và phục vụ.
- Mở đường dẫn QR của một bàn có token từ bảng cafe_tables, gửi đơn, thanh toán ở quầy và xem trạng thái trên trang khách.
- Thử hết món, tồn kho, nhập hàng, phân ca, duyệt chấm công và báo cáo.
- Đăng xuất và truy cập lại các trang nghiệp vụ.

## 6. Kết quả và giới hạn kiểm tra

- Kiểm tra SQL tĩnh bằng Python: 41 bảng, 3.161 bản ghi, 49 FK, 66 ràng buộc key duy nhất/primary, không thấy tham chiếu mồ côi hoặc trùng key theo giá trị gốc; đúng 3 vai trò, 1 Admin hoạt động.
- Kiểm tra cú pháp Node cho các file JS và 9 script nhúng Blade sau khi thay biểu thức Blade bằng giá trị thử.
- Môi trường tạo bản này không có PHP, Composer, MySQL hay Laravel vendor. Chưa chạy PHP lint, Pint, artisan test, import MySQL hoặc kiểm thử tích hợp trên trình duyệt thật. Đây là bản mã nguồn chuyển đổi hoàn chỉnh để chạy thử; chưa được chứng nhận sẵn sàng production.
- Các dependency trong composer.lock không được thay đổi. ZIP không chứa vendor, node_modules, .env hay lịch sử Git. Chạy composer install theo bước 2.

