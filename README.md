# Slim Framework API Project

Đây là một dự án API mẫu được xây dựng để thực hành và tiêu chuẩn hóa kiến trúc sử dụng **PHP Slim Framework 4**. Dự án được tổ chức theo kiến trúc module hóa (Modular Design), kết hợp OOP (ActiveRecord Pattern) và thiết lập môi trường hoàn toàn bằng **Docker / Docker Compose**.

## 🚀 Tính năng và Kiến trúc nổi bật
* **Slim Framework 4**: Framework siêu nhẹ và mạnh mẽ cho PHP API.
* **Module-based Architecture**: Các chức năng được chia thành từng thư mục độc lập (ví dụ: module `user` chứa Controller và Model riêng biệt), dễ dàng cắm rút và mở rộng (VD: thêm module `salary`, `order`...).
* **Base Controller & Base Model**: Chuẩn hóa đầu vào, kết xuất định dạng `JSON`, hỗ trợ phân trang (Pagination), tìm kiếm, sắp xếp (Sort / Limit).
* **PDO MySQL**: Tương tác cơ sở dữ liệu an toàn kết hợp Prepared Statements, chống SQL Injection.
* **Middleware Auth**: Bảo vệ API Endpoint thông qua header `X-API-Key` với cơ chế cấu hình loại trừ (nonSecureList) linh hoạt.
* **Dockerized**: 100% chạy trên Container (PHP 8.2 CLI built-in webserver, MySQL 5.7, và Adminer).

---

## 🛠 Cấu trúc thư mục (Directory Structure)

```text
slim_project/
├── index.php             # Entry point gốc khởi chạy toàn bộ Application & Middleware
├── config.php            # Nơi lưu trữ thông số kết nối Database và Hằng số chung
├── docker-compose.yml    # File cấu hình biến môi trường Docker & Network
├── Dockerfile            # Config Docker build bản đồ PHP và các Extension PDO
├── src/
│   └── Core/             # Chứa mã nguồn nền tảng dùng chung
│       ├── AuthMiddleware.php 
│       ├── BaseController.php  # Cung cấp: init(), renderJson(), renderError(), getPaging()...
│       ├── BaseModel.php       # Cung cấp: getTable(), prepareData(), getDataByArray()...
│       ├── bootstrap.php       # Script tự động load Classmap và NonSecure cho từng module
│       ├── Database.php        # Core kết nối CSDL Singleton PDO
│       └── ResponseHelper.php
│
└── user/                 # MODULE: User Management
    ├── index.php         # Khai báo cấu trúc classmapList và nonSecureList của Module
    ├── Controller/
    │   └── UserController.php  # Xử lý Logic endpoints /users
    └── Model/
        └── UserModel.php       # Tương tác DB bảng `users`, Validate dư liệu
```

---

## ⚙️ Hướng dẫn Khởi chạy (Getting Started)

### 1. Yêu cầu hệ thống
Bạn cần cài đặt sẵn:
- **Docker** và **Docker Compose**
- Postman hoặc cURL (để test API)

### 2. Khởi chạy Ứng dụng
Mở Terminal / Command Prompt tại thư mục dự án và chạy:
```bash
docker-compose up -d --build
```
Lệnh này sẽ:
1. Tải image PHP, MySQL và Adminer.
2. Tự động chạy lệnh `composer install` và `composer dump-autoload` (load namespace `App\` và `User\`).
3. Khởi tạo Database mẫu.
4. Mở port cho API ở `:8000` và công cụ Database Adminer ở `:8080`.

### 3. Cấu hình Database
* **Database Host**: `mysql`
* **Port MySQL**: `3306`
* **Database Name**: `test`
* **User**: `root`
* **Password**: `root`

> 💡 **Mẹo:** Bạn có thể vào Web Browser gõ `http://localhost:8080/` để mở Adminer. Chọn System là `MySQL`, Server là `mysql`, Username là `root` và Password là `root` để vào xem CSDL trực quan.

---

## 📡 Danh sách API Endpoint (Ví dụ Module User)

Tất cả các API (ngoại trừ cấu hình trong biến `$globalNonSecureList`) đều yêu cầu Header:
`X-API-Key: secret-key`

**1. Lấy danh sách Users (GET)**
Hỗ trợ filter, sắp xếp và phân trang. (Route này đang được bypass bảo mật trong file `user/index.php`)
```http
GET http://localhost:8000/users?page=1&limit=5&sortby=id&sorttype=desc&keyword=
```

**2. Tạo User mới (POST)**
Chú ý Content-Type: `application/json`
```http
POST http://localhost:8000/users
Header: 
   X-API-Key: secret-key
Body:
{
    "name": "Jane Doe",
    "email": "jane123@example.com",
    "role": "admin"
}
```

**3. Xem chi tiết User theo ID (GET)**
```http
GET http://localhost:8000/users/1
Header: 
   X-API-Key: secret-key
```

**4. Sửa thông tin User (PUT)**
```http
PUT http://localhost:8000/users/1
Header: 
   X-API-Key: secret-key
Body:
{
    "name": "Jane Update",
    "role": "superadmin"
}
```

**5. Xóa User (DELETE)**
```http
DELETE http://localhost:8000/users/1
Header: 
   X-API-Key: secret-key
```

---

## 📝 Cách thêm mới một Module (Ví dụ: Salary)

1. Tạo thư mục `salary/` ngang hàng với `user/`.
2. Mở file `composer.json`, thêm `"Salary\\": "salary/"` vào block `"psr-4"`.
3. Tạo file `salary/index.php` copy nội dung từ `user/index.php` qua và đổi `User\Controller\...` thành tên mới.
4. Tạo `Controller` và `Model` kế thừa từ `BaseController` và `BaseModel`.
5. Mở file root `index.php` (ở ngoài cùng), thêm lệnh `require __DIR__ . '/salary/index.php';`.
6. Chạy lệnh: `docker-compose exec slim-app composer dump-autoload`.
