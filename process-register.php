<?php
require_once './db/pdo.php';

if (isset($_POST['email']) && isset($_POST['password'])) {
    $email = $_POST['email'];
    $password = $_POST['password'];
    try {
        $pdo = getPdo();
        $sql = "SELECT * FROM users WHERE email = :email";
        $stmt = $pdo->prepare($sql);
        $stmt->bindParam(':email', $email);
        $stmt->execute();
        $user = $stmt->fetch();

        if ($user) {//kiểm tra có tk đã nhập chưa,nếu tồn tại thì....
            header("Location: login.php");
            exit();
        } else {
            $sql = "INSERT INTO USERS(email, password, role) VALUES(:email, :password, :role)";
            $stmt = $pdo->prepare($sql);

            $role = 'manager';
            $stmt->bindParam(':email', $email);
            $stmt->bindParam(':password', $password);
            $stmt->bindParam(':role', $role);

            $stmt->execute();

            header("Location: login.php");
            exit();
        }
    } catch (Exception $e) {
        die("Lỗi xử lý đăng nhập: " . $e->getMessage());
    }
}
