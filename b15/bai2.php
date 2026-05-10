<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Kiểm tra form đặt tour</title>
</head>
<body>

    <h1>Kiểm tra form đặt tour</h1>

    <form method="post">
        <label>Họ tên:</label><br>
        <input type="text" name="hoTen"><br><br>

        <label>Số điện thoại:</label><br>
        <input type="text" name="soDienThoai"><br><br>

        <label>Email:</label><br>
        <input type="email" name="email"><br><br>

        <label>Điểm đến:</label><br>
        <select name="diemDen">
            <option value="">-- Chọn điểm đến --</option>
            <option value="Đà Lạt">Đà Lạt</option>
            <option value="Phú Quốc">Phú Quốc</option>
            <option value="Hà Nội">Hà Nội</option>
            <option value="Đà Nẵng">Đà Nẵng</option>
        </select><br><br>

        <label>Số người:</label><br>
        <input type="text" name="soNguoi"><br><br>

        <button type="submit">Đặt tour</button>
    </form>

    <?php
        if (isset($_POST["hoTen"])) {
            $hoTen = trim($_POST["hoTen"]);
            $soDienThoai = trim($_POST["soDienThoai"]);
            $email = trim($_POST["email"]);
            $diemDen = $_POST["diemDen"];
            $soNguoi = $_POST["soNguoi"];

            if (empty($hoTen)) {
                echo "<p>Vui lòng nhập họ tên.</p>";
            } elseif (empty($soDienThoai)) {
                echo "<p>Vui lòng nhập số điện thoại.</p>";
            } elseif (empty($email)) {
                echo "<p>Vui lòng nhập email.</p>";
            } elseif (empty($diemDen)) {
                echo "<p>Vui lòng chọn điểm đến.</p>";
            } elseif (!is_numeric($soNguoi) || $soNguoi <= 0) {
                echo "<p>Số người phải là số và lớn hơn 0.</p>";
            } else {
                echo "<h2>Đặt tour thành công</h2>";
                echo "<p>Họ tên: " . $hoTen . "</p>";
                echo "<p>Số điện thoại: " . $soDienThoai . "</p>";
                echo "<p>Email: " . $email . "</p>";
                echo "<p>Điểm đến: " . $diemDen . "</p>";
                echo "<p>Số người: " . $soNguoi . "</p>";
            }
        }
    ?>

</body>
</html>