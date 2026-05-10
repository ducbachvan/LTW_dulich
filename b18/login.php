<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Đăng nhập</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f5f7fb;
        }

        .box {
            width: 390px;
            margin: 70px auto;
            background: white;
            padding: 25px;
            border-radius: 10px;
            box-shadow: 0 0 12px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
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
            background: #0d6efd;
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
    <h2>Đăng nhập</h2>

    <form action="process_login.php" method="post">
        <label>Username hoặc Email</label>
        <input type="text" name="account" required>

        <label>Mật khẩu</label>
        <input type="password" name="password" required>

        <button type="submit">Đăng nhập</button>
    </form>

    <div class="link">
        Chưa có tài khoản? <a href="register.php">Đăng ký</a>
    </div>
</div>

</body>
</html>