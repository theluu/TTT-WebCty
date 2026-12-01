# 3T Website – Project Specification

## 1. Mục tiêu

Xây dựng website chính thức cho Thuan Thanh Tech (3T), phục vụ giới thiệu doanh nghiệp, quảng bá dịch vụ IT outsourcing, tuyển dụng, xuất bản bài viết và thu thập khách hàng tiềm năng.

Chuyển đổi 6 file HTML được cung cấp thành website động, có CMS quản trị tập trung, giữ nguyên thiết kế, responsive và hiệu ứng hiện tại.

## 2. Technology Stack

| Thành phần | Công nghệ |
|---|---|
| Backend | Laravel 13, PHP 8.4 |
| Frontend | Vue.js 3, Composition API, Inertia.js SSR, Vite |
| Admin | Filament PHP (Livewire), `/admin` |
| Database | MySQL 8.4 LTS |
| Cache / Queue | Redis |
| Authorization | Laravel Policies, Spatie Permission |
| Deployment | Docker Compose, Nginx, PHP-FPM, Node SSR |
| Testing | Pest/PHPUnit, Playwright |

Kiểm tra tương thích các package trước khi cài đặt; khóa phiên bản dependency bằng lockfile.

## 3. Phạm vi chức năng

| Trang | Route mặc định | Yêu cầu |
|---|---|---|
| Home | `/` | Hero, dịch vụ, công nghệ, lĩnh vực, quy trình, dự án, bài viết nổi bật, CTA |
| Products & Services | `/services` | Dịch vụ outsourcing, công nghệ, sản phẩm, quy trình, FAQ |
| About Us | `/about-us` | Giới thiệu, thông tin doanh nghiệp, đội ngũ, dự án, văn phòng |
| Careers | `/careers` | Danh sách việc làm, quy trình tuyển dụng, form ứng tuyển |
| Blog | `/blog` | Bài nổi bật, danh sách bài viết, tìm kiếm, lọc chủ đề/thị trường, phân trang, newsletter |
| Contact | `/contact` | Form yêu cầu tư vấn/báo giá, thông tin liên hệ, FAQ |

Bổ sung các route chi tiết: `/services/{slug}`, `/products/{slug}`, `/blog/{slug}`, `/careers/{slug}` và trang chính sách bảo mật.

## 4. Admin Dashboard

Sử dụng Filament để xây dựng CRUD và dashboard, không tự xây admin bằng Vue.

- **Content:** Pages, Page Sections, Services, Products, Technologies, Industries, Case Studies, Team Members, Offices, FAQs.
- **Blog:** Posts, Categories, Markets, Subscribers.
- **Recruitment:** Jobs, Job Applications; quản lý trạng thái và tải CV theo quyền.
- **Business:** Contact Leads; trạng thái New, Contacted, Qualified, Converted, Closed.
- **System:** Media, Menus, SEO, Languages, Users, Roles, Settings.
- **Dashboard:** Thống kê bài viết, việc làm, hồ sơ ứng viên và liên hệ mới.

Phân quyền: Super Admin (toàn quyền), Marketing (nội dung/SEO), HR (tuyển dụng), Sales (leads). Áp dụng authorization ở backend, không chỉ ẩn menu.

Nội dung hỗ trợ Draft/Published khi phù hợp, sắp xếp, bật/tắt hiển thị, đánh dấu nổi bật và quản lý bản dịch.

## 5. Kiến trúc và cách triển khai

Sử dụng Laravel modular monolith: một repository, một backend, một database. Public website dùng Vue + Inertia SSR; Filament dùng chung models và services. Không tách SPA/API hoặc microservices khi chưa có nhu cầu.

```text
app/Models/                  # Eloquent models
app/Http/Controllers/        # Public controllers
app/Http/Requests/           # Validation
app/Services/                # Business logic
app/Policies/                # Authorization
app/Jobs/                    # Background jobs
app/Filament/                # Admin resources, widgets
resources/js/pages/          # Vue pages
resources/js/layouts/        # Shared website layout
resources/js/components/     # Reusable components
resources/css/               # CSS từ HTML gốc
resources/views/             # Inertia root template
routes/web.php               # Public routes
database/migrations/         # Database schema
database/seeders/            # Initial content
tests/                       # Automated tests
```

### Chuyển đổi HTML

- Sử dụng 6 HTML gốc làm nguồn thiết kế và nội dung ban đầu; không redesign.
- Tách Header, Footer, Mobile Menu, Hero, Cards, FAQ, CTA và Forms thành Vue components tái sử dụng.
- Hợp nhất CSS/JS trùng lặp; tách ảnh/logo nhúng thành assets; thay URL demo bằng Laravel named routes.
- Chuyển JavaScript tương tác sang Vue state/composables; giữ animation và responsive.
- Seed nội dung từ HTML vào database; không publish dữ liệu placeholder hoặc chưa xác nhận.
- Dùng các section có schema cố định; admin chỉnh nội dung, ảnh, thứ tự và trạng thái. Không xây drag-and-drop page builder.

### Database

- CMS: `pages`, `page_sections`, `services`, `products`, `technologies`, `industries`, `case_studies`, `team_members`, `offices`, `faqs`.
- Blog: `posts`, `categories`, `markets`, `post_market`, `subscribers`.
- Business: `jobs`, `job_applications`, `contact_leads`.
- System: `media`, `menus`, `menu_items`, `seo_metadata`, `settings`, `users`, bảng roles/permissions.

Sử dụng migrations, foreign keys, indexes, unique constraints và Eloquent relationships. Các section lưu dữ liệu JSON có validation theo từng loại; nội dung nghiệp vụ dùng bảng riêng.

### Forms & Notifications

Contact, Careers, Newsletter phải hoạt động thực tế: validate server-side, chống spam/rate limit, lưu database, trả trạng thái thành công/lỗi. Gửi email thông báo Sales/HR qua queue sau khi lưu thành công; có retry khi lỗi. CV lưu private storage, giới hạn kích thước/định dạng và kiểm tra quyền khi tải xuống. Lưu consent theo yêu cầu từng form.

## 6. Đa ngôn ngữ, SEO & Security

- Hỗ trợ EN (mặc định), VI, JA, KO; URL có locale prefix (`/en/services`, `/vi/services`). Redirect URL không prefix về phiên bản mặc định, kể cả `/`.
- Laravel Localization cho chuỗi giao diện; trường nội dung đa ngôn ngữ dùng JSON hoặc Spatie Translatable. Chỉ index bản dịch đã xuất bản.
- Inertia SSR cho toàn bộ trang public; meta title/description, canonical, hreflang, Open Graph, sitemap.xml, robots.txt, JSON-LD phù hợp nội dung.
- Tối ưu SEO/GEO bằng semantic HTML, thông tin doanh nghiệp xác thực, internal links, FAQ và nội dung có cấu trúc.
- Tối ưu ảnh, lazy loading, cache và tránh N+1 queries; kiểm tra mobile/desktop.
- CSRF, XSS sanitization cho rich text, server-side validation, RBAC, HTTPS, bảo vệ dữ liệu cá nhân; không commit secrets.
- Production chạy queue worker, scheduler, SSR process; backup database/files, log rotation và monitoring.

## 7. Kế hoạch triển khai

| Phase | Công việc | Effort |
|---|---|---:|
| 1 | Setup Laravel, Vue, Filament, Docker | 1 ngày |
| 2 | Database, models, migrations, seeders, CMS | 3 ngày |
| 3 | Shared components và chuyển đổi 6 trang HTML | 4 ngày |
| 4 | Forms, Blog, Careers và các trang chi tiết | 2 ngày |
| 5 | Đa ngôn ngữ | 1 ngày |
| 6 | SSR, SEO/GEO, performance | 1 ngày |
| 7 | Testing, security, bug fixing | 2 ngày |
| 8 | Deploy, documentation, handover | 1 ngày |
| | **Tổng dự kiến** | **15 man-days** |

Estimate cho 1 developer, tái sử dụng HTML hiện có; không bao gồm chờ duyệt nội dung, dịch thuật hoặc yêu cầu phát sinh. Rà soát lại sau khi chốt scope và kiểm tra dependency.

## 8. Acceptance Criteria

- [ ] 6 trang đúng thiết kế gốc, responsive, không còn link demo hoặc lỗi JavaScript.
- [ ] Admin quản trị được nội dung, media, menu, SEO và các bản dịch; phân quyền đúng.
- [ ] Blog, dịch vụ, sản phẩm và việc làm có trang chi tiết; tìm kiếm/bộ lọc hoạt động.
- [ ] Contact, Careers, Newsletter lưu dữ liệu thực; email queue hoạt động; CV được bảo vệ.
- [ ] SSR trả nội dung trong HTML response; sitemap, canonical, hreflang hoạt động đúng.
- [ ] Automated tests cho routes, form validation, authorization và luồng nghiệp vụ chính.
- [ ] Deploy HTTPS thành công, có backup, README setup/deploy và hướng dẫn quản trị.

## 9. Assumptions & Out of Scope

- Công ty cung cấp nội dung chính thức, bản dịch, bài viết đầy đủ, chính sách bảo mật, domain và SMTP.
- Các trang chi tiết và workflow quản trị là phạm vi đề xuất bổ sung ngoài 6 HTML, cần xác nhận trước triển khai.
- Booking consultation dùng form liên hệ; chưa tích hợp lịch hẹn, CRM ngoài, ATS đầy đủ hoặc hệ thống email marketing.
- Không tự tạo dữ liệu dự án, khách hàng, nhân sự hay tuyên bố năng lực chưa được công ty xác thực.
- Ưu tiên giải pháp đơn giản, dễ bảo trì; không thay đổi UI hoặc mở rộng scope nếu chưa được duyệt.
