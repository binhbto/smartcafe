# Tích hợp POS và VietQR vào SmartCafe

Nguồn chức năng: ntdrbm005/smartcafe. Dự án đích: binhbto/smartcafe, một quán, 3 vai trò.
Bản này giữ nguyên SQL và migrations của repository đích; không xóa hoặc nhập lại dữ liệu cũ.
Không thêm package Composer/NPM. Thư mục vendor và .env thật không nằm trong ZIP.

## Cập nhật project đã chạy trên Laragon (ưu tiên)
1. Sao lưu cơ sở dữ liệu bằng phpMyAdmin Export và sao lưu thư mục code. Dừng php artisan serve.
2. Giải nén bản **SmartCafe_POS_Update.zip** trực tiếp vào thư mục gốc dự án (nơi có artisan), cho phép ghi đè các file mã nguồn trùng tên. Không ghi đè .env, vendor và database đang dùng.
3. Mở .env hiện tại, thêm cấu hình bên dưới, điền thông tin tài khoản nhận tiền của quán.
4. Chạy `php artisan optimize:clear` rồi `php artisan serve`.
5. Đăng nhập Admin/Cashier, chọn "POS mới", "Đơn hàng", "VietQR", hoặc vào /cashier/pos.

### Cấu hình VietQR
```dotenv
VIETQR_BANK_BIN=
VIETQR_ACCOUNT_NUMBER=
VIETQR_ACCOUNT_NAME=
```
Điền BIN ngân hàng 6 số, số tài khoản thực, tên chủ tài khoản (đặt trong dấu ngoặc kép nếu có khoảng trắng). Không dùng số tài khoản ví dụ. Nếu để trống thì QR không hiện.
VietQR là hình ảnh lấy từ img.vietqr.io; cần mạng Internet. Không có tích hợp API ngân hàng/webhook, thu ngân phải đối soát ngân hàng rồi nhập mã giao dịch. Không coi việc quét mã là đã thu tiền.
Mã QR dùng mã đơn đã lưu và số dư thực từ DB. Mã giao dịch không được dùng lại. Đơn đã hoàn tất không được thu lại.

## Cài mới nếu chưa có project
Dùng SmartCafe_POS_Full.zip, giải nén, đọc HUONG_DAN_LARAGON.md. Nếu vendor trên máy chưa có, cần composer install --prefer-dist. Tạo .env từ .env.example nếu chưa có, khai báo MySQL đúng tên DB, tạo app key nếu chưa có rồi import smartcafe.sql vào DB MỚI. Không dùng migrate:fresh trên DB cũ.

## Luồng đã tích hợp
- POS mới: chọn món, size, tùy chọn, số lượng, ghi chú, bàn hoặc mang đi; lưu đơn hoặc thanh toán.
- Danh sách đơn: tìm theo mã/khách/bàn, lọc trạng thái, xem lịch sử thu tiền, thêm/hủy món hoặc hủy đơn chưa thu và chưa pha chế.
- Thanh toán tiền mặt và QR thủ công, in hóa đơn, ghi nhận lịch sử; đơn đã thanh toán sẽ vào hàng chờ pha chế theo đúng luồng dự án đích.
- Khách đặt món bằng QR bàn vẫn sử dụng luồng bảo mật token/session của dự án đích.
- Không thay đổi nghiệp vụ kho hiện có: không mang sang cơ chế tự trừ kho của dự án nguồn. Đổi món thực hiện bằng hủy món và thêm món; không hỗ trợ hoàn tiền tự động cho đơn đã thu.
- POS cũ vẫn truy cập qua /cashier để không làm mất nghiệp vụ sơ đồ bàn/hóa đơn của dự án đích.

## Kiểm thử sau cập nhật
- Đăng nhập cashier, tạo đơn mang đi và tại bàn. Kiểm tra số tiền đúng size/topping.
- Tạo đơn trả sau, thử thêm/hủy một món, kiểm tra lại tổng đơn.
- Thu tiền mặt, kiểm tra tiền thừa, trạng thái và in hóa đơn.
- Cấu hình VietQR, tạo đơn mới, kiểm tra mã QR đúng mã đơn/số tiền; đối soát ngân hàng và xác nhận thủ công. Thử gửi xác nhận lần hai (phải bị từ chối).
- Kiểm tra barista nhận đơn sau thanh toán; barista không có quyền vào /cashier/pos hoặc /cashier/payment.
- Kiểm tra khách đặt QR bàn vẫn tạo đơn và xem trạng thái như trước.
- Chạy `php artisan test --filter=RoleAccessTest` (cần SQLite extension theo phpunit.xml).
Chỉ đã kiểm tra cú pháp JavaScript bằng Node và đối chiếu mã nguồn/schema/route tĩnh trong môi trường chuẩn bị bản ZIP; chưa chạy Laravel/PHP/MySQL thực tế tại đây.

## Đưa lên GitHub
Từ thư mục dự án đã cập nhật, kiểm tra remote:
```powershell
git remote -v
git status
git add .
git commit -m "Integrate cashier POS orders and VietQR"
git push origin HEAD
```
Nếu cần đồng bộ thay đổi từ GitHub khác, xử lý merge/rebase trước khi push. Không commit .env hoặc vendor. Không dùng force push.
