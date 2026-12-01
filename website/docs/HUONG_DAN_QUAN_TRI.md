# Hướng dẫn quản trị website Thuan Thanh Tech

Đăng nhập: `https://<domain>/admin`. Tài khoản do Super Admin tạo (Hệ thống › Người dùng) hoặc bằng lệnh `php artisan app:create-admin`.

## 1. Vai trò

| Vai trò | Được làm |
|---|---|
| **Super Admin** | Toàn quyền, gồm Người dùng, Vai trò, Ngôn ngữ, Cài đặt |
| **Marketing** | Nội dung (Trang, Dịch vụ, Sản phẩm, Công nghệ, Lĩnh vực, Dự án, Đội ngũ, Văn phòng, FAQ), Blog, SEO, Menu, Media |
| **HR** | Việc làm, Hồ sơ ứng viên (kể cả tải CV), Media |
| **Sales** | Liên hệ (Leads) |

Người dùng không có vai trò sẽ không vào được trang quản trị.

## 2. Ngôn ngữ và bản dịch

- Ô chọn ngôn ngữ ở góc phải mỗi màn hình sửa (English / Tiếng Việt / 日本語 / 한국어) quyết định bạn đang sửa bản dịch nào. Các trường không dịch (slug, ảnh, thứ tự…) dùng chung.
- Mục **"Ngôn ngữ đã duyệt"** quyết định nội dung xuất hiện ở đâu:
  - Có tích **English**: nội dung xuất hiện ở mọi ngôn ngữ; ngôn ngữ chưa tích hiển thị bản tiếng Anh (có `noindex`).
  - Không tích English (ví dụ bài chỉ có tiếng Việt): nội dung **chỉ** xuất hiện ở các ngôn ngữ đã tích, ví dụ chỉ ở `/vi/blog`.
- Quy trình gợi ý: dịch xong → kiểm tra trên website → tích ngôn ngữ đó → Lưu.
- Nhãn giao diện cố định (nút, menu phụ…) nằm trong `lang/vi.json`, `lang/ja.json`, `lang/ko.json` (bản nháp do đội kỹ thuật dịch, cần công ty duyệt).

## 3. Xuất bản

- **Bản nháp / Đã xuất bản**: chỉ nội dung "Đã xuất bản" và có ngày xuất bản ≤ hiện tại mới hiện trên website. Để trống ngày thì hệ thống tự dùng thời điểm lưu.
- **Hiển thị** (công tắc): dùng cho FAQ, công nghệ, văn phòng, đội ngũ… Tắt là ẩn ngay.
- **Nổi bật**: bài viết nổi bật xuất hiện ở trang chủ và đầu trang Blog.
- **Thứ tự**: kéo thả trong danh sách (biểu tượng ⇅) hoặc nhập số.
- Một khối dữ liệu (ví dụ "Dự án tiêu biểu", "Đội ngũ") tự ẩn khỏi trang khi chưa có mục nào được xuất bản.

> Quy tắc nội dung: **không xuất bản** thông tin dự án, khách hàng, nhân sự, số liệu chưa được công ty xác thực. Dữ liệu mẫu từ bản thiết kế đã được để ở trạng thái Nháp/Ẩn.

## 4. Trang và section

Nội dung → **Trang** → chọn trang (home, services, about, careers, blog, contact, privacy).

- Phần trên: tên trang, trạng thái xuất bản.
- Bảng **Các section**: mỗi dòng là một khối trên trang. Có thể sửa nội dung, bật/tắt, kéo thả để đổi thứ tự, thêm section mới.
- Mỗi loại section có form riêng (Hero, Quy trình, FAQ, CTA…). **Nền section**: Trắng / Xám xanh nhạt / Xanh navy.
- Ô **Đích** của nút: `contact` (trang liên hệ), `contact#form` (tới form), `services.index`, `about`, `careers.index`, `blog.index`, `#roles` (neo trong trang) hoặc URL đầy đủ `https://…`.
- Section danh sách (Dịch vụ, Sản phẩm, FAQ, Việc làm…) lấy dữ liệu từ các mục tương ứng trong menu Nội dung/Blog/Tuyển dụng.
- **Chính sách bảo mật** (privacy) đang là Nháp: dán nội dung chính thức vào section "Nội dung tự do", rồi chuyển trang sang "Đã xuất bản". Link ở footer tự hiện.

## 5. Blog

- **Bài viết**: tiêu đề, slug (đường dẫn), tóm tắt, nội dung (trình soạn thảo), chủ đề, thị trường, tác giả, ảnh bìa, phút đọc.
- 36 bài tiếng Việt chuyển từ site cũ (chỉ hiện ở `/vi/blog`). 5 bài tin báo chí (Apple, Bitcoin, Elon Musk, start-up, bình chọn CTO) để Nháp: nên kiểm tra bản quyền trước khi xuất bản.
- 11 bài tiếng Anh từ lịch SEO đang ở dạng Nháp và chưa có nội dung. Viết nội dung, kiểm tra nguồn và tác giả rồi mới xuất bản.
- **Chủ đề / Thị trường** dùng cho bộ lọc trên trang Blog.
- **Người đăng ký bản tin**: danh sách email (kèm ngôn ngữ, thời điểm đồng ý). Có thể đánh dấu hủy đăng ký.

## 6. Tuyển dụng (HR)

- 13 tin tuyển dụng cũ từ site trước được nhập ở dạng **Nháp**: cập nhật mô tả, hạn nộp rồi mới xuất bản.
- **Việc làm**: tạo vị trí, mô tả, địa điểm, hình thức, hạn nộp. Quá hạn nộp thì vị trí tự ẩn khỏi website và sitemap.
- **Hồ sơ ứng viên**: xem thông tin, đổi trạng thái (Mới → Đang xem xét → Phỏng vấn → …), ghi chú nội bộ, bấm **Tải CV**. CV không được gửi qua email để bảo vệ dữ liệu cá nhân.
- Email báo hồ sơ mới được gửi tới địa chỉ trong Cài đặt › "HR (form ứng tuyển)".

## 7. Liên hệ / Leads (Sales)

- Mỗi yêu cầu từ form Liên hệ thành một lead: trạng thái **Mới, Đã liên hệ, Tiềm năng, Đã chuyển đổi, Đã đóng**, người phụ trách, ghi chú.
- Thông tin khách nhập là chỉ đọc. Trường UTM và Trang nguồn cho biết khách đến từ đâu.
- Email báo lead mới gửi tới Cài đặt › "Sales (form liên hệ)". Có thể trả lời trực tiếp email đó (reply-to là email khách).

## 8. SEO

- Hệ thống › **SEO** → Tạo mới → chọn đối tượng (trang, dịch vụ, bài viết…) → nhập Meta title (~60 ký tự), Meta description (~155 ký tự), ảnh chia sẻ (Open Graph), tùy chọn noindex. Mỗi ngôn ngữ nhập riêng.
- Nếu không khai báo, hệ thống dùng tiêu đề và tóm tắt của nội dung.
- Sitemap `/sitemap.xml` và `robots.txt` tự cập nhật. Khai báo sitemap trong Google Search Console sau khi go-live.

## 9. Media

- Hệ thống › **Media** → Tạo mới → tải ảnh (JPG/PNG/WebP/AVIF/SVG, ≤ 5 MB) → nhập **mô tả ảnh (alt)** cho từng ngôn ngữ.
- Chọn ảnh trong các form (ảnh bìa bài viết, ảnh dịch vụ, ảnh thành viên…) theo tên tệp.
- Nên tối ưu ảnh trước khi tải: chiều ngang ≤ 1600px, WebP nếu có thể.

## 10. Menu, Ngôn ngữ, Cài đặt (Super Admin / Marketing)

- **Menu**: header, footer "Services", footer "Company". Mỗi mục là trang nội bộ (`about`, `services.index#staff-augmentation`…) hoặc URL ngoài. Nhãn dịch theo ngôn ngữ.
- **Ngôn ngữ** (Super Admin): bật/tắt VI/JA/KO trên website, sửa tên hiển thị. Tiếng Anh luôn bật.
- **Cài đặt** (Super Admin): tên pháp lý, địa chỉ, email, điện thoại, LinkedIn, giờ làm việc (để trống thì ẩn), email nhận thông báo, SEO mặc định.

## 11. Bảng điều khiển

Thống kê theo quyền: bài viết đã xuất bản, người đăng ký, việc làm đang mở, hồ sơ mới, liên hệ mới; kèm danh sách lead và hồ sơ gần nhất.
