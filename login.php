<!doctype html>
<html lang="vi">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Giao Diện Đăng Nhập</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <style>
        /* CSS để căn giữa và giới hạn chiều rộng của form */
        .login-container {
            min-height: 100vh;
            /* Đảm bảo chiều cao tối thiểu là 100% viewport height */
            display: flex;
            /* Sử dụng Flexbox */
            align-items: center;
            /* Căn giữa theo chiều dọc */
            justify-content: center;
            /* Căn giữa theo chiều ngang */
            background-color: #f8f9fa;
            /* Màu nền nhẹ nhàng */
        }

        .card {
            max-width: 400px;
            /* Giới hạn chiều rộng tối đa của form */
            width: 100%;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            /* Thêm đổ bóng nhẹ */
        }
    </style>
</head>

<body>

    <div class="login-container">
        <div class="card p-4">
            <div class="card-body">
                <h3 class="card-title text-center mb-4">Đăng Nhập</h3>
                <form action="process-login.php" method="POST">
                    <div class="mb-3">
                        <label for="inputEmail" class="form-label">Địa chỉ Email</label>
                        <input name="email" type="email" class="form-control" id="inputEmail" placeholder="Nhập email của bạn" required>
                    </div>

                    <div class="mb-3">
                        <label for="inputPassword" class="form-label">Mật khẩu</label>
                        <input name="password" type="password" class="form-control" id="inputPassword" placeholder="Nhập mật khẩu" required>
                    </div>

                    <div class="d-grid gap-2">
                        <button type="submit" class="btn btn-primary">Đăng Nhập</button>
                    </div>

                    <div class="text-center mt-3">
                        <a href="#" class="text-decoration-none">Quên mật khẩu?</a>
                        <span class="mx-2">|</span>
                        <a href="#" class="text-decoration-none">Đăng ký tài khoản mới</a>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
</body>

</html>