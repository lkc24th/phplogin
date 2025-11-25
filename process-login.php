<?php
require_once './db/pdo.php';

if(isset($_POST['email']) && isset($_POST['password'])) {//kiểm tra ng dùng đã nhập và gửi email từ form chưa
    $email = $_POST['email'];
    $password = $_POST['password'];//lấy dữ liệu từ form đăng nhập từ go live ra
    echo $email.$password;
    try {
        $pdo = getPdo();
        $stmt = $pdo->prepare("SELECT * FROM users WHERE email = :email");
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user && $password == $user['password']) {// nếu email đã có thì hiển thị Location: dashboard.php
            header("Location: dashboard.php");
            exit();
        } else {   //nếu email khác th
            // Đăng nhập thất bại
            header("Location: login.php?error=invalid_credentials");
            echo "Đăng nhập thất bại";
            exit();
        }
    } catch (Exception $e) {
        die("Lỗi xử lý đăng nhập: " . $e->getMessage());
    }
}//phải lấy email ss vs database coi đúng ko nếu đúng thì ch về databoad..ko thì về login..lấy tham số 