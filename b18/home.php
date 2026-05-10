<?php
//Khởi động session
session_start();

if (!isset($_SESSION["is_login"]) || $_SESSION["is_login"] !== true) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Trang chủ người dùng</title>
</head>
<body>

<h2>Chào mừng bạn đến với hệ thống</h2>

<p>
    Xin chào:
    <strong><?php echo htmlspecialchars($_SESSION["full_name"]); ?></strong>
</p>

<p>
    Tên đăng nhập:
    <?php echo htmlspecialchars($_SESSION["username"]); ?>
</p>

<p>
    Quyền tài khoản:
    <?php echo htmlspecialchars($_SESSION["role"]); ?>
</p>

<a href="logout.php">Đăng xuất</a>

</body>
</html>