# Pace Shoes

Custom source for a WordPress + WooCommerce athletic shoe store.

## Chạy bằng Docker trên Ubuntu

### 1. Cài Docker

Trên Ubuntu 22.04/24.04, cài Docker Engine và Docker Compose plugin:

```bash
sudo apt update
sudo apt install -y docker.io docker-compose-plugin
sudo systemctl enable --now docker
sudo usermod -aG docker "$USER"
```

Đăng xuất rồi đăng nhập lại để lệnh `docker` chạy không cần `sudo`.

### 2. Khởi động project

Chạy các lệnh sau trong thư mục project:

```bash
cp .env.example .env
docker compose up -d
docker compose ps
```

Mặc định, website chạy tại <http://localhost:8080>. Có thể đổi cổng trong `.env` bằng cách sửa `WORDPRESS_PORT`.

Lần đầu chạy, mở website và hoàn tất màn hình cài đặt WordPress. Sau đó trong WordPress Admin:

1. Cài và kích hoạt **WooCommerce**.
2. Kích hoạt theme **Pace Shoes**.
3. Kích hoạt plugin **Shoe Personalization**.

Plugin sẽ tự tạo các bảng tracking/recommendation khi được kích hoạt. Trong Admin, mở **Cá nhân hoá giày** để kiểm tra hành vi và điều chỉnh điểm.

### 3. Lệnh thường dùng

```bash
# Xem log
docker compose logs -f wordpress

# Xem trạng thái
docker compose ps

# Dừng container, giữ nguyên dữ liệu
docker compose stop

# Chạy lại container
docker compose restart

# Xóa container và network, giữ nguyên volume dữ liệu
docker compose down
```

Nếu muốn xóa cả database và toàn bộ dữ liệu WordPress:

```bash
docker compose down -v
```

> Cảnh báo: `docker compose down -v` xóa vĩnh viễn dữ liệu trong các Docker volume.

### Thanh toán SePay sandbox

Luồng checkout dùng WooCommerce native. Để thử chuyển khoản QR, cài plugin **SePay Gateway** chính thức, bật Test Mode và cấu hình theo [`docs/production/sepay-sandbox-setup.md`](docs/production/sepay-sandbox-setup.md). Không đặt API key hoặc webhook secret vào `.env.example`; chỉ dùng secret manager của WordPress/staging.

## Chạy bằng WordPress local có sẵn

Nếu không dùng Docker, copy hai thư mục sau vào `wp-content` của WordPress local (ví dụ XAMPP):

```text
wp-content/plugins/shoe-personalization
wp-content/themes/pace-shoes
```

Sau đó kích hoạt WooCommerce, theme **Pace Shoes**, rồi plugin **Shoe Personalization**.
