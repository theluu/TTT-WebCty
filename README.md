# Website Thuan Thanh Tech (3T)

Website chính thức của Thuan Thanh Tech, có 4 ngôn ngữ: EN, VI, JA, KO.

Công nghệ: Laravel 13 (PHP 8.4), Vue 3 + Inertia SSR, trang quản trị Filament (`/admin`), MySQL 8.4, Redis, Docker.

## Cấu trúc repo

| Thư mục | Nội dung |
|---|---|
| [`website/`](website) | Mã nguồn ứng dụng Laravel. **Hướng dẫn đầy đủ: [website/README.md](website/README.md)** |
| [`website/database/dump/ttt.sql`](website/database/dump/ttt.sql) | Bản DB nội dung lúc bàn giao (MySQL 8.4, không chứa tài khoản hay dữ liệu khách) |
| [`website/docs/HUONG_DAN_QUAN_TRI.md`](website/docs/HUONG_DAN_QUAN_TRI.md) | Hướng dẫn quản trị nội dung cho Marketing, HR và Sales |
| [`Design_V2/`](Design_V2) | Thiết kế HTML đang dùng (theme sáng) |
| [`Design/`](Design) | Thiết kế bản đầu (tham khảo) |
| [`docs/superpowers/`](docs/superpowers) | Spec và kế hoạch triển khai |
| [`PROJECT.md`](PROJECT.md) | Yêu cầu dự án ban đầu |

## Cài đặt nhanh (Docker)

Yêu cầu: Git, Docker, Node 20+.

```bash
git clone https://github.com/theluu/TTT-WebCty.git
cd TTT-WebCty/website
cp .env.example .env
docker compose up -d --build
docker compose exec app composer install
docker compose exec app php artisan key:generate

# Nạp dữ liệu từ bản dump có sẵn
docker compose exec -T mysql sh -c 'mysql -uroot -p"$MYSQL_ROOT_PASSWORD" "$MYSQL_DATABASE"' < database/dump/ttt.sql
docker compose exec app sh -c 'mkdir -p storage/app/public/media/legacy && cp database/seeders/data/legacy/images/* storage/app/public/media/legacy/'
docker compose exec app php artisan migrate --force
docker compose exec app php artisan storage:link

# Tạo tài khoản quản trị (Super Admin)
docker compose exec app php artisan app:create-admin you@company.com --name="Tên bạn"

# Build giao diện
npm ci && npm run build
docker compose restart ssr
```

Mở website ở http://localhost:8080/en và trang quản trị ở http://localhost:8080/admin.

Các nội dung sau có trong [website/README.md](website/README.md):
- Cách dựng dữ liệu bằng seeder thay cho bản dump.
- Chạy local không cần Docker.
- Deploy production (HTTPS, backup, log).
- Kiểm thử, bảo mật.
- Bản dịch đa ngôn ngữ.
