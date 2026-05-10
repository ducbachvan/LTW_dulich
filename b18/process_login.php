<?php
session_start();
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: login.php");
    exit;
}

$account = trim($_POST["account"] ?? "");
$password = $_POST["password"] ?? "";

if ($account === "" || $password === "") {
    echo "<h3>Dữ liệu không hợp lệ</h3>";
    echo "<p>Vui lòng nhập đầy đủ thông tin đăng nhập.</p>";
    echo "<a href='login.php'>Quay lại</a>";
    echo "<meta http-equiv='refresh' content='3;url=login.php'>";
    exit;
}

$sql = "SELECT id, username, email, password, full_name, role
        FROM users
        WHERE username = :account OR email = :account
        LIMIT 1";

$stmt = $conn->prepare($sql);
$stmt->execute([
    ":account" => $account
]);

$user = $stmt->fetch(PDO::FETCH_ASSOC);

if ($user && password_verify($password, $user["password"])) {
    $_SESSION["is_login"] = true;
    $_SESSION["user_id"] = $user["id"];
    $_SESSION["username"] = $user["username"];
    $_SESSION["full_name"] = $user["full_name"];
    $_SESSION["role"] = $user["role"];

    header("Location: home.php");
    exit;
}

echo "<h3>Đăng nhập thất bại</h3>";
echo "<p>Username/email hoặc mật khẩu không đúng.</p>";
echo "<a href='login.php'>Thử lại</a>";
echo "<meta http-equiv='refresh' content='3;url=login.php'>";
?>