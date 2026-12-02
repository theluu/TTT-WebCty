# Website Thuan Thanh Tech (3T)

Website chính thức của Thuan Thanh Tech: Laravel 13 + Vue 3/Inertia SSR cho trang public, Filament 5 cho trang quản trị (`/admin`), MySQL 8.4, Redis, Docker.

- Thiết kế: `../Design_V2/*.html` (theme sáng). Font Plus Jakarta Sans/Inter, chọn ngôn ngữ bằng dropdown.
- Ngôn ngữ: EN (mặc định), VI, JA, KO. URL luôn có tiền tố: `/en/services`, `/vi/services`… URL không có tiền tố (kể cả `/`) được 301 về `/en/...`.
- Spec & kế hoạch: `../docs/superpowers/specs`, `../docs/superpowers/plans`.
- Hướng dẫn quản trị nội dung: [docs/HUONG_DAN_QUAN_TRI.md](docs/HUONG_DAN_QUAN_TRI.md).

## Kiến trúc nhanh

| Thư mục | Vai trò |
|---|---|
| `app/Http/Controllers` | Controller trang public (render Inertia), `Forms/*` cho 3 form |
| `app/Sections` | Định nghĩa các loại section cố định (schema + validate + form admin) |
| `app/Services` | `PageContentService` (section + cache), `SeoService` (meta, canonical, hreflang), `MenuService` |
| `app/Policies`, `app/Support/Permissions.php` | Phân quyền theo vai trò (Super Admin, Marketing, HR, Sales) |
| `app/Filament` | Trang quản trị |
| `resources/js/components/sections` | Component Vue cho từng loại section |
| `resources/css/app.css` | CSS gốc của Design V2 + phần bổ sung |
| `database/seeders` | Nội dung ban đầu lấy từ HTML (nội dung chưa xác thực để Draft/ẩn) |

## Chạy local (Docker)

```bash
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate
docker compose exec app php artisan migrate --seed
docker compose exec app php artisan db:seed --class=LegacyContentSeeder   # nội dung chuyển từ site cũ
docker compose exec app php artisan db:seed --class=TranslationSeeder     # bản dịch VI/JA/KO/EN (chạy sau LegacyContentSeeder)
docker compose exec app php artisan storage:link
docker compose exec app php artisan app:create-admin you@company.com --name="Tên bạn"
npm ci && npm run build          # build JS/CSS + SSR bundle
docker compose restart ssr
```

- Website: http://localhost:8080/en · Admin: http://localhost:8080/admin · Mailpit (xem email thử): http://localhost:8025
- Phát triển frontend: `npm run dev` (Vite HMR).

### Chạy local không cần Docker

PHP ≥ 8.4, Composer, Node 20+. Đặt `DB_CONNECTION=sqlite`, `QUEUE_CONNECTION=database`, `CACHE_STORE=database`, `SESSION_DRIVER=database`, `MAIL_MAILER=log` trong `.env`, rồi:

```bash
composer install && npm ci && npm run build
php artisan migrate --seed && php artisan storage:link
php artisan serve & php artisan inertia:start-ssr & php artisan queue:work
```

## Bản dịch đa ngôn ngữ

`TranslationSeeder` áp dụng các gói dịch trong `database/seeders/data/translations`:
- `site-{vi,ja,ko}.json`: toàn bộ nội dung trang (section, dịch vụ, sản phẩm, FAQ, văn phòng, menu, SEO…).
- `posts-{en,ja,ko}.json`: 31 bài viết tiếng Việt đã xuất bản, dịch sang EN/JA/KO.

Seeder chỉ điền các trường còn trống, nên không ghi đè nội dung đã sửa trong admin. Bản dịch do AI tạo, **cần người bản ngữ rà soát** trước khi chạy chính thức.
Để xuất gói nguồn cho một ngôn ngữ mới: `php artisan app:translations:export ko --scope=site --out=site-ko.json`.

## Nội dung chuyển từ site cũ (thuanthanhtech.com)

`LegacyContentSeeder` nhập dữ liệu đã được trích xuất sẵn trong `database/seeders/data/legacy` (không tải lại từ server cũ):
36 bài viết tiếng Việt (31 xuất bản, 5 tin báo chí để Nháp), 13 tin tuyển dụng cũ (Nháp), 3 dự án (ETC, Banking, Promotion),
Tầm nhìn – Sứ mệnh – Giá trị cốt lõi (trang About), hotline, Facebook, YouTube, địa chỉ văn phòng tiếng Việt và bản tiếng Việt của trang Blog.
URL cũ (`/tin-tuc/...`, `/loai-tin/...`, `/tuyen-dung/...`, `/lienhe`) được 301 sang trang mới tương ứng dưới `/vi`.
Ngày đăng bài là ước tính theo ngày upload ảnh trên site cũ (site cũ không hiển thị ngày).

## Kiểm thử

```bash
./vendor/bin/pest                       # 117 test: routes, locale, form, phân quyền, SEO, seeder, admin
BASE_URL=http://localhost:8000 npx playwright test   # E2E desktop + mobile (site phải đang chạy)
```

## Triển khai production

Yêu cầu: máy chủ Linux có Docker, domain trỏ về IP máy chủ, SMTP.

1. **Chuẩn bị**: `git clone` repo, `cd website`, `cp .env.example .env` rồi sửa:
   `APP_ENV=production`, `APP_DEBUG=false`, `APP_URL=https://<domain>`, `SERVER_NAME=<domain>`, `SESSION_SECURE_COOKIE=true`,
   mật khẩu DB mạnh (`DB_PASSWORD`, `DB_ROOT_PASSWORD`), SMTP (`MAIL_*`), `NOTIFY_SALES_EMAIL`, `NOTIFY_HR_EMAIL`, `LOG_LEVEL=warning`.
   Không commit `.env`.
2. **Chứng chỉ HTTPS lần đầu** (cổng 80 phải trống):
   ```bash
   docker compose -f compose.prod.yaml run --rm -p 80:80 --entrypoint certbot certbot \
     certonly --standalone -d <domain> --email <email-quản-trị> --agree-tos --no-eff-email
   ```
   Sau đó container `certbot` tự gia hạn mỗi 12 giờ (reload nginx: `docker compose -f compose.prod.yaml exec nginx nginx -s reload`, nên đặt cron hằng tuần).
3. **Khởi động**:
   ```bash
   docker compose -f compose.prod.yaml up -d --build
   docker compose -f compose.prod.yaml exec app php artisan key:generate --force   # chỉ lần đầu
   docker compose -f compose.prod.yaml exec app php artisan migrate --force --seed
   docker compose -f compose.prod.yaml exec app php artisan db:seed --class=LegacyContentSeeder --force
   docker compose -f compose.prod.yaml exec app php artisan storage:link
   docker compose -f compose.prod.yaml exec app php artisan app:create-admin admin@<domain> --name="Super Admin"
   docker compose -f compose.prod.yaml exec app php artisan optimize
   ```
4. **Cập nhật phiên bản**: `git pull && docker compose -f compose.prod.yaml up -d --build && docker compose -f compose.prod.yaml exec app php artisan migrate --force && docker compose -f compose.prod.yaml exec app php artisan optimize && docker compose -f compose.prod.yaml exec app php artisan queue:restart`.

Các process chạy thường trực: `app` (PHP-FPM), `nginx` (TLS, HTTP/2, gzip), `ssr` (Node SSR), `queue` (gửi email, retry 5 lần), `scheduler` (backup, dọn dẹp), `mysql`, `redis`, `certbot`.

### Backup & log

- `php artisan app:backup` chạy tự động 02:00 mỗi ngày (scheduler): dump MySQL (gzip) + nén file upload (ảnh và CV) vào `storage/backups`, giữ 14 ngày.
  **Bắt buộc** sao chép thư mục này ra ngoài máy chủ (rsync/S3), vì backup trên cùng máy không chống được sự cố ổ đĩa.
- Khôi phục DB: `gunzip < db-YYYYMMDD-HHMMSS.sql.gz | docker compose -f compose.prod.yaml exec -T mysql mysql -u root -p<root-pass> <db>`; file: `tar -xzf files-....tar.gz -C storage/app`.
- Log ứng dụng: `storage/logs/laravel-YYYY-MM-DD.log` (xoay vòng hằng ngày, giữ 14 ngày). Log container: giới hạn 20 MB × 5 file.
- Giám sát: endpoint `/up` (200 khi ứng dụng sống). Nên gắn UptimeRobot/BetterStack vào `https://<domain>/up` và theo dõi `failed_jobs` (Admin > Bảng điều khiển hoặc `php artisan queue:failed`).

## Bảo mật

- Phân quyền ở backend bằng Policy (không chỉ ẩn menu). Ma trận vai trò ở `app/Support/Permissions.php`.
- CV lưu ở disk `private` (`storage/app/private`), chỉ tải qua `/admin/job-applications/{id}/cv` khi có quyền; mỗi lần tải được ghi log.
- Form public: validate server-side, honeypot + time-trap, giới hạn 5 lần/phút/IP, lưu thời điểm đồng ý xử lý dữ liệu.
- Rich text được làm sạch (HTMLPurifier) khi lưu và khi hiển thị. CSRF mặc định của Laravel; header bảo mật + HSTS.
- `robots.txt` chặn toàn bộ ở môi trường khác production.
