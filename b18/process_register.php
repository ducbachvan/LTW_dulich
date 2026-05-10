<?php
require_once "db.php";

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    header("Location: register.php");
    exit;
}
/*Nếu $_POST["value"] tồn tại,cắt khoảng trắng 2 đầu và
lấy giá trị đó. Nếu không tồn tại -> dùng chuỗi rỗng ""*/
$fullName = trim($_POST["full_name"] ?? "");
$username = trim($_POST["username"] ?? "");
$email = trim($_POST["email"] ?? "");
$password = $_POST["password"] ?? "";
$confirmPassword = $_POST["confirm_password"] ?? "";

$errors = [];

if ($fullName === "") {
    $errors[] = "Họ tên không được để trống.";
}

if (strlen($username) < 4 || strlen($username) > 30) {
    $errors[] = "Tên đăng nhập phải từ 4 đến 30 ký tự.";
}

if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Email không đúng định dạng.";
}

if (strlen($password) < 8) {
    $errors[] = "Mật khẩu phải có ít nhất 8 ký tự.";
}

if ($password !== $confirmPassword) {
    $errors[] = "Mật khẩu nhập lại không khớp.";
}

if (!empty($errors)) {
    echo "<h3>Đăng ký không hợp lệ</h3>";
    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error) . "</p>";
    }
    echo "<a href='register.php'>Quay lại đăng ký</a>";
    echo "<meta http-equiv='refresh' content='3;url=registry.php'>";
    exit;
}

$sqlCheck = "SELECT id 
             FROM users 
             WHERE username = :username OR email = :email 
             LIMIT 1";

$stmtCheck = $conn->prepare($sqlCheck);
$stmtCheck->execute([
    ":username" => $username,
    ":email" => $email
]);

if ($stmtCheck->fetch()) {
    echo "<h3>Tài khoản đã tồn tại</h3>";
    echo "<p>Username hoặc email đã được sử dụng.</p>";
    echo "<a href='register.php'>Quay lại</a>";
    echo "<meta http-equiv='refresh' content='3;url=register.php'>";
    exit;
}

$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

$sqlInsert = "INSERT INTO users(username, email, password, full_name)
              VALUES(:username, :email, :password, :full_name)";

$stmtInsert = $conn->prepare($sqlInsert);

$stmtInsert->execute([
    ":username" => $username,
    ":email" => $email,
    ":password" => $hashedPassword,
    ":full_name" => $fullName
]);

echo "<h3>Đăng ký thành công</h3>";
echo "<p>Bạn có thể đăng nhập bằng tài khoản vừa tạo.</p>";
echo "<a href='login.php'>Đăng nhập</a>";
echo "<meta http-equiv='refresh' content='3;url=login.php'>";
?>