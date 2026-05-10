<?php
//khởi động session
session_start();
//kiểm tra người dùng có gửi form bằng POST hay không
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.html");
    exit;
}
$validUsername = "admin";
$validPassword = "Admin@123";

if ($username === "" || $password === "") {
    echo "<h3>Dữ liệu không hợp lệ</h3>";
    echo "<p>Vui lòng nhập đầy đủ tên đăng nhập và mật khẩu.</p>";
    echo "<a href='login.html'>Quay lại đăng nhập</a>";
    exit;
}

if ($username === $validUsername && $password === $validPassword) {
    $_SESSION["is_login"] = true;
    $_SESSION["username"] = $username;

    header("Location: success.php");
    exit;
} else {
    echo "<h3>Đăng nhập không thành công</h3>";
    echo "<p>Tên đăng nhập hoặc mật khẩu không đúng.</p>";
    echo "<a href='login.html'>Thử lại</a>";
}
?>