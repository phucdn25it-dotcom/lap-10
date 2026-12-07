<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://raw.githubusercontent.com/laravel/art/master/logo-lockup/5%20SVG/2%20CMYK/1%20Full%20Color/laravel-logolockup-cmyk-red.svg" width="400" alt="Laravel Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## About Laravel

Laravel is a web application framework with expressive, elegant syntax. We believe development must be an enjoyable and creative experience to be truly fulfilling. Laravel takes the pain out of development by easing common tasks used in many web projects, such as:

- [Simple, fast routing engine](https://laravel.com/docs/routing).
- [Powerful dependency injection container](https://laravel.com/docs/container).
- Multiple back-ends for [session](https://laravel.com/docs/session) and [cache](https://laravel.com/docs/cache) storage.
- Expressive, intuitive [database ORM](https://laravel.com/docs/eloquent).
- Database agnostic [schema migrations](https://laravel.com/docs/migrations).
- [Robust background job processing](https://laravel.com/docs/queues).
- [Real-time event broadcasting](https://laravel.com/docs/broadcasting).

Laravel is accessible, powerful, and provides tools required for large, robust applications.

## Learning Laravel

Laravel has the most extensive and thorough [documentation](https://laravel.com/docs) and video tutorial library of all modern web application frameworks, making it a breeze to get started with the framework. You can also check out [Laravel Learn](https://laravel.com/learn), where you will be guided through building a modern Laravel application.

If you don't feel like reading, [Laracasts](https://laracasts.com) can help. Laracasts contains thousands of video tutorials on a range of topics including Laravel, modern PHP, unit testing, and JavaScript. Boost your skills by digging into our comprehensive video library.

## Laravel Sponsors

We would like to extend our thanks to the following sponsors for funding Laravel development. If you are interested in becoming a sponsor, please visit the [Laravel Partners program](https://partners.laravel.com).

### Premium Partners

- **[Vehikl](https://vehikl.com)**
- **[Tighten Co.](https://tighten.co)**
- **[Kirschbaum Development Group](https://kirschbaumdevelopment.com)**
- **[64 Robots](https://64robots.com)**
- **[Curotec](https://www.curotec.com/services/technologies/laravel)**
- **[DevSquad](https://devsquad.com/hire-laravel-developers)**
- **[Redberry](https://redberry.international/laravel-development)**
- **[Active Logic](https://activelogic.com)**

## Contributing

Thank you for considering contributing to the Laravel framework! The contribution guide can be found in the [Laravel documentation](https://laravel.com/docs/contributions).

## Code of Conduct

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
## Lap 10

Dự án dùng Laravel 12 và cần PHP 8.2 trở lên. Trên máy này dùng PHP 8.4 từ thư mục `C:\php84`.

```powershell
cd C:\xampp\htdocs\ex_starts\lap-10
& C:\php84\php.exe artisan migrate --seed
& C:\php84\php.exe artisan serve
```

Mở `http://127.0.0.1:8000` để xem trang chủ hoặc `http://127.0.0.1:8000/admin` để vào trang quản trị.

Đường dẫn XAMPP `http://localhost/ex_starts/lap-10/` tự chuyển sang máy chủ PHP 8.4 ở cổng 8000. Giữ cửa sổ chạy `artisan serve` mở trong lúc làm bài. Sau khi khởi động lại máy, chạy lại lệnh `artisan serve`.

- Email mẫu `admin@example.test`
- Mật khẩu mẫu `Lab10Demo!2026`

Seeder tạo tài khoản mẫu khi `APP_ENV` là `local` hoặc `testing`. Cấu hình chạy thử dùng SQLite. Để thực hành với MySQL theo đề, tạo cơ sở dữ liệu `laravel`, đặt `DB_CONNECTION=mysql` và `DB_DATABASE=laravel` trong `.env`, rồi chạy lại migration và seeder.

### Thực hành bài 4 đến câu 32

- Ở trang quản trị, dùng các mục **Danh mục**, **Thương hiệu** và **Sản phẩm và tồn kho** để quản lý danh sách, trạng thái hiển thị và số lượng. Mô tả và nội dung sản phẩm dùng CKEditor 5 tự lưu trữ. [Hướng dẫn CKEditor 5](https://ckeditor.com/docs/ckeditor5/latest/getting-started/installation/self-hosted/quick-start.html)
- Ở trang khách, tìm hoặc lọc sản phẩm, thêm vào giỏ, đăng ký hoặc đăng nhập, nhập địa chỉ và đặt đơn. Đơn đã tạo nằm trong **Đơn hàng**. Bấm tên tài khoản để sửa hồ sơ. Thanh toán hỗ trợ COD, chuyển khoản xác nhận thủ công và lựa chọn thẻ mô phỏng.
- Mục **Đơn hàng và thống kê** cho phép xem chi tiết, đổi trạng thái và lọc theo ngày, tuần, tháng hoặc năm. Hủy đơn hoàn lại tồn kho một lần.
- Email xác nhận đơn, email đặt lại mật khẩu và email gửi nhiều người mặc định đi qua `MAIL_MAILER=log`. Xem nội dung thử trong `storage/logs/laravel.log`. Để gửi thật, cấu hình `MAIL_MAILER=smtp`, máy chủ, cổng, thông tin đăng nhập và địa chỉ gửi trong `.env`.

