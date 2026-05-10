<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng ký tài khoản</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #eef3f7;
        }

        .box {
            width: 430px;
            margin: 60px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #20364f;
        }

        label {
            display: block;
            margin-top: 14px;
            font-weight: bold;
        }

        input {
            width: 100%;
            padding: 10px;
            margin-top: 6px;
            box-sizing: border-box;
        }

        button {
            width: 100%;
            margin-top: 22px;
            padding: 11px;
            background: #198754;
            color: white;
            border: none;
            border-radius: 5px;
        }

        .link {
            margin-top: 16px;
            text-align: center;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Đăng ký tài khoản</h2>

    <form action="process_register.php" method="post">
        <label>Họ tên</label>
        <input type="text" name="full_name" required>

        <label>Tên đăng nhập</label>
        <input type="text" name="username" required>

        <label>Email</label>
        <input type="email" name="email" required>

        <label>Mật khẩu</label>
        <input type="password" name="password" required>

        <label>Nhập lại mật khẩu</label>
        <input type="password" name="confirm_password" required>

        <button type="submit">Đăng ký</button>
    </form>

    <div class="link">
        Đã có tài khoản? <a href="login.php">Đăng nhập</a>
    </div>
</div>

</body>
</html>