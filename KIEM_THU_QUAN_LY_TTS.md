# Kiểm thử quản lý thực tập sinh AZ Media

Ngày 28/11/2026. Phạm vi gồm portal admin, tài khoản cá nhân TTS, tiếp nhận đầu vào và duyệt đầu ra trên phiên bản trong workspace.

## Kết quả đã chạy

Chín ca PHPUnit có sẵn về lưu nháp bài đầu vào và hoàn thành đầu ra đều qua, với 40 phép kiểm tra. Bảy ca nghiệp vụ bổ sung dùng SQLite tạm được tạo từ migrations, với 43 phép kiểm tra xác nhận hành vi hiện tại. Các ca bổ sung dưới đây ghi nhận cả hành vi sai. Trên trình duyệt, một tài khoản admin mẫu đã đăng nhập và mở dashboard, danh sách CV, chi tiết ứng viên và danh sách chuẩn đầu ra. Phạm vi này chưa đo hiệu năng MySQL, tải đồng thời hay gửi thư thực tế.

| Ca nghiệp vụ | Kết quả quan sát | Ảnh hưởng |
|---|---|---|
| Đăng ký TTS khi chưa có đơn ứng tuyển rồi mở chuẩn đầu ra | Phiên có cờ đã tiếp nhận. Hệ thống tạo hồ sơ đầu ra với mã liên kết đơn ứng tuyển để trống. | Danh sách đầu ra có thể có người chưa qua tiếp nhận. |
| Đăng nhập đúng tài khoản có đơn bị từ chối | Dashboard hiện “Đang Thực Tập” và tạo hồ sơ đầu ra. | Dùng danh sách này làm danh sách lớp sẽ tính cả người bị từ chối. |
| Một TTS có hai đơn ứng tuyển ở hai thời điểm | Sau khi có đơn mới, dashboard hiển thị vị trí của đơn mới cùng hồ sơ đầu ra của đơn cũ. | Mentor, vị trí, kết quả và bảng công có thể thuộc các kỳ khác nhau. |
| Admin chuyển hai hồ sơ sang “Đã gửi Test” bằng thao tác riêng lẻ và hàng loạt | Hai hồ sơ cùng trạng thái nhưng lưu bước 2 và bước 3. Trang tra cứu dùng số bước này để vẽ tiến độ. | Admin và ứng viên có thể đọc hai tiến độ khác nhau cho cùng nghiệp vụ. |
| TTS đủ checklist, làm bài đầu ra đạt 80/100, ký, được trả bổ sung rồi ký lại | Admin duyệt thành công ở mức 80/100. TTS ký lại được ngay khi chưa cập nhật minh chứng. Nhận xét sau ghi đè nhận xét trước. | Nếu có ngưỡng đạt hoặc yêu cầu sửa cụ thể, hệ thống chưa thực thi chúng. |
| Admin xóa vị trí có TTS đã được nhận | Đơn ứng tuyển bị xóa theo vị trí. Hồ sơ đầu ra còn giữ ID của đơn đã mất. | Mất liên kết dùng để tra quyết định tiếp nhận và đối soát kỳ thực tập. |
| TTS đã đăng nhập quay lại trang đăng nhập | Trả HTTP 500. Nhánh chuyển hướng dùng biến ứng viên chưa được khởi tạo. | Người dùng gặp trang lỗi khi dùng lại đường dẫn đã lưu. |

Trên trình duyệt, danh sách CV hiển thị một người mẫu ở trạng thái “Nhận thực tập”, trong khi danh sách chuẩn đầu ra hiển thị 0 hồ sơ. Hai màn hình đang đếm hai đối tượng khác nhau. Hồ sơ đầu ra có thể được tạo ở lần đầu TTS mở dashboard hoặc trang chuẩn đầu ra. Admin thiếu danh sách xác định người phải đi làm ngay từ ngày bắt đầu kỳ. [Dashboard TTS](app/Http/Controllers/AZMedia/InternAuthController.php) · [Quản lý đầu ra](app/Http/Controllers/AZMedia/InternGraduationController.php)

## Các vấn đề cần ưu tiên

1. **Chặn triển khai điểm danh thực tế cho đến khi xác thực và phân quyền đáng tin cậy.** Qua đọc mã, portal có nhánh tự cấp phiên admin và nhánh tạo admin từ tài khoản người dùng thông thường. Luồng đăng nhập TTS chấp nhận mật khẩu cố định dùng chung. Luồng kích hoạt có thể đặt lại mật khẩu của hồ sơ đã tồn tại mà thiếu xác minh chủ sở hữu. Ở đầu ra, thao tác duyệt chỉ kiểm tra có phiên portal. Cần bỏ các nhánh cấp quyền mặc định, xác minh quyền sở hữu khi kích hoạt, kiểm tra tài khoản còn hiệu lực và kiểm tra quyền phía máy chủ cho từng quyết định. [Xác thực portal](app/Http/Controllers/AZMedia/AZMediaATSController.php) · [Xác thực TTS](app/Http/Controllers/AZMedia/InternAuthController.php) · [Nhóm route](routes/web.php)
2. **Tách quyết định tiếp nhận khỏi tiến độ bài đầu vào.** Luồng nộp CV khởi tạo trạng thái đã gửi test. Theo mã nguồn, khi một hồ sơ đã nhận thực tập nộp bài đầu vào, phần lưu bài lại gán trạng thái đã làm test, bước 3. Ngoài ra, lưu nháp kiểm tra bài thuộc đúng TTS, trong khi phần nộp cuối thiếu điều kiện tương ứng. Cần dùng chung kiểm tra chủ hồ sơ, trạng thái được làm bài và giữ lại quyết định tiếp nhận khi ghi kết quả. [Nộp CV](app/Http/Controllers/AZMedia/AZMediaCareersController.php) · [Bài đầu vào](app/Http/Controllers/AZMedia/CandidatePortalController.php)
3. **Xác định kỳ thực tập mà admin đã tiếp nhận.** Gắn kỳ với TTS, đơn được nhận, mentor, ngày bắt đầu, ngày kết thúc và trạng thái đang thực tập, tạm dừng hoặc kết thúc. Đây là căn cứ cho danh sách phải đi làm. Với dữ liệu cũ có nhiều đơn hoặc thiếu liên kết, admin cần thấy các trường hợp cần đối chiếu trước khi tổng hợp công. Vị trí đã có lịch sử nên được đóng tuyển hoặc lưu trữ. [Chọn hồ sơ trên dashboard](app/Http/Controllers/AZMedia/InternAuthController.php) · [Quan hệ đơn ứng tuyển](database/migrations/2026_10_13_000004_create_applications_table.php)
4. **Phân biệt ca đăng ký với lịch được duyệt.** TTS tự đổi được ca sáng, chiều, cả ngày hoặc linh hoạt trên trang cá nhân. Với ca linh hoạt, trường này chưa cho biết sinh viên phải đến vào thứ mấy. Cần lưu lịch theo ngày hoặc quy luật tuần, ngày hiệu lực và người duyệt đổi ca. Mỗi lượt điểm danh tham chiếu đúng kỳ và ca đã phân. [Cập nhật hồ sơ](app/Http/Controllers/AZMedia/InternAuthController.php) · [Biểu mẫu ca thực tập](resources/views/azmedia/intern/profile.blade.php)
5. **Thống nhất điều kiện ký và lưu lịch sử duyệt.** Thông báo yêu cầu bài đầu ra đạt 100 điểm, còn điều kiện ký chỉ xét thời điểm nộp bài cùng checklist. Bộ test hiện có cũng cho mở chữ ký ở 80 điểm. Chủ quy trình cần chốt điều kiện đạt. Mỗi lần trả, nộp lại, duyệt hoặc mở lại nên lưu người thực hiện, thời điểm, lý do và phiên bản minh chứng. [Tính tiến độ](app/Models/InternGraduation.php) · [Duyệt hồ sơ](app/Http/Controllers/AZMedia/InternGraduationController.php) · [Test tiến độ hiện hành](tests/Unit/InternGraduationProgressTest.php)

## Ca nghiệm thu cho phiên bản điểm danh

- **Tiếp nhận và quyền cá nhân.** TTS đã được nhận xuất hiện ngay trong danh sách của admin kể cả trước lần đăng nhập đầu. Chỉ kỳ đang hoạt động mới được ghi công. Kiểm tra cả hồ sơ chờ duyệt, bị từ chối, tạm dừng, đã kết thúc và một TTS có hai kỳ.
- **Lịch và số công.** Với lịch sáng thứ Hai và chiều thứ Tư, hệ thống phải phân biệt có mặt, vắng và ngày không có lịch. Gửi cùng lượt hai lần vẫn cho một kết quả. Ca đổi từ tuần sau giữ nguyên bảng công của tuần trước.
- **Đối soát và quyền sửa.** TTS xem được công cá nhân. Mentor xử lý trong phạm vi phụ trách. Khi admin sửa giờ vào hoặc giờ ra, bảng công giữ cả giá trị trước và sau, người sửa và lý do.
- **Duyệt cuối kỳ.** Áp dụng ngưỡng bài test và chuyên cần do đơn vị thống nhất. Hồ sơ trả bổ sung thể hiện mục cần sửa và lần nộp lại. Khi đã duyệt, admin tra được lịch sử và dữ liệu công dùng cho quyết định đó.
