<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Form đặt tour cơ bản</title>
</head>
<body>
    <h1>Form đặt tour cơ bản</h1>
    <form method="post">
        <label>Họ tên:</label><br>
        <input type="text" name="hoTen"><br><br>
        <label>Điểm đến:</label><br>
        <select name="diemDen">
            <option value="Đà Lạt">Đà Lạt</option>
            <option value="Phú Quốc">Phú Quốc</option>
            <option value="Hà Nội">Hà Nội</option>
        </select><br><br>
        <label>Số người:</label><br>
        <input type="number" name="soNguoi"><br><br>
        <button type="submit">Đặt tour</button>
    </form>
    <?php
        if (isset($_POST["hoTen"])) {
            $hoTen = $_POST["hoTen"];
            $diemDen = $_POST["diemDen"];
            $soNguoi = $_POST["soNguoi"];
            echo "<h2>Thông tin đặt tour</h2>";
            echo "<p>Họ tên: " . $hoTen . "</p>";
            echo "<p>Điểm đến: " . $diemDen . "</p>";
            echo "<p>Số người: " . $soNguoi . "</p>";
        }
    ?>

</body>
</html>