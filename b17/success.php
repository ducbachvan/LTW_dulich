<?php
session_start();

if (!isset($_SESSION["is_login"]) || $_SESSION["is_login"] !== true) {
    header("Location: login.html");
    exit;
}
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập thành công</title>
</head>
<body>

<h2>Đăng nhập thành công</h2>

<p>
    Xin chào:
    <strong>
        <?php echo htmlspecialchars($_SESSION["username"]); ?>
    </strong>
</p>

<p>Bạn đã truy cập vào khu vực chỉ dành cho người dùng đã đăng nhập.</p>

<a href="logout.php">Đăng xuất</a>

</body>
</html>