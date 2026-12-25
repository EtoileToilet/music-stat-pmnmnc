# Music Stats

Website quản lý dữ liệu bài hát, nghệ sĩ và thống kê chỉ số âm nhạc, xây dựng bằng Laravel. Đồ án môn Phần mềm nguồn mở nâng cao.

## Chức năng

- Xem danh sách bài hát, tìm theo tên, lọc theo thể loại, album.
- Sắp xếp theo tên, năm, BPM, energy; phân trang.
- Dashboard: số bài và BPM trung bình theo thể loại, energy theo năm, phân bố BPM, 10 bài phổ biến nhất.
- Quản trị viên thêm, sửa, xóa bài hát, nghệ sĩ và album.
- Nhập dữ liệu từ tệp CSV bằng lệnh Artisan.
- Đăng ký tài khoản; phân quyền quản trị viên và người dùng thường.
- Quản lý album; lưu thêm độ phổ biến, danceability, valence.
- Trang chi tiết bài hát với biểu đồ radar và gợi ý bài tương tự.
- So sánh chỉ số của hai bài hát trên biểu đồ radar.
- Playlist cá nhân: tạo, đổi tên, xóa, thêm và bỏ bài hát.

## Công nghệ

- PHP 8.4.1 trở lên, Laravel
- SQLite
- Blade, Bootstrap 5, Chart.js (tải từ CDN, cần kết nối mạng)

## Cài đặt

Yêu cầu đã cài PHP và Composer.

```bash
git clone https://github.com/EtoileToilet/music-stat-pmnmnc
cd music-stats
composer install
cp .env.example .env
php artisan key:generate
php artisan migrate --seed
php artisan serve
```

Trên Windows (Command Prompt), dùng `copy` thay cho `cp`. Nếu được hỏi có tạo tệp SQLite không, chọn đồng ý.

Mở http://127.0.0.1:8000.

Tài khoản demo:

| Email | Mật khẩu |
| --- | --- |
| admin@example.com | password |

Chỉ dùng tài khoản này khi chạy thử.

## Dữ liệu

Lệnh `migrate --seed` tạo tài khoản quản trị và dữ liệu giả để chạy thử.

Để dùng dữ liệu thật, tải [spotify_songs.csv](https://github.com/rfordatascience/tidytuesday/blob/master/data/2020/2020-01-21/spotify_songs.csv), đặt vào thư mục gốc của dự án rồi chạy:

```bash
php artisan songs:import spotify_songs.csv
```

Mặc định đọc tối đa 500 dòng (đổi bằng `--limit`). Lệnh này xóa toàn bộ nghệ sĩ và bài hát hiện có trước khi nhập.

Nguồn: Spotify API (thu thập bằng gói spotifyr), phát hành qua TidyTuesday ngày 21/01/2020.

## Cấu trúc chính

| Đường dẫn | Nội dung |
| --- | --- |
| `routes/web.php` | Định tuyến |
| `app/Http/Controllers` | Xử lý yêu cầu |
| `app/Models` | Model và quan hệ |
| `app/Console/Commands` | Lệnh nhập CSV |
| `database` | Migration và seeder |
| `resources/views` | Giao diện Blade |

## Tác giả

Vũ Quốc Hùng, 0013068, 68PM1

## Giấy phép

Phát hành theo giấy phép MIT, xem tệp LICENSE.