<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách tour và đặt tour</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f6f8;
        }

        h1, h2 {
            color: #023e8a;
        }

        .container {
            width: 90%;
            margin: auto;
        }

        .tour-card {
            background-color: white;
            border: 1px solid #ccc;
            padding: 15px;
            margin: 10px;
            display: inline-block;
            width: 260px;
            vertical-align: top;
        }

        .price {
            color: red;
            font-weight: bold;
        }

        .form-box {
            background-color: white;
            border: 1px solid #ccc;
            padding: 20px;
            margin-top: 25px;
            width: 420px;
        }

        input, select {
            width: 100%;
            padding: 8px;
            margin-top: 6px;
            margin-bottom: 12px;
        }

        button {
            padding: 10px 18px;
            background-color: #023e8a;
            color: white;
            border: none;
        }

        .success {
            background-color: #e8f8e8;
            border: 1px solid green;
            padding: 15px;
            margin-top: 20px;
        }

        .error {
            background-color: #ffe8e8;
            border: 1px solid red;
            padding: 15px;
            margin-top: 20px;
        }
    </style>
</head>
<body>

<div class="container">

    <h1>Danh sách tour du lịch</h1>

    <?php
        $tours = array(
            array(
                "ma" => "DL01",
                "ten" => "Tour Đà Lạt 3 ngày 2 đêm",
                "diemDen" => "Đà Lạt",
                "gia" => 3200000,
                "soNgay" => 3
            ),
            array(
                "ma" => "PQ01",
                "ten" => "Tour Phú Quốc nghỉ dưỡng",
                "diemDen" => "Phú Quốc",
                "gia" => 4500000,
                "soNgay" => 4
            ),
            array(
                "ma" => "HN01",
                "ten" => "Tour Hà Nội city tour",
                "diemDen" => "Hà Nội",
                "gia" => 1500000,
                "soNgay" => 1
            ),
            array(
                "ma" => "DN01",
                "ten" => "Tour Đà Nẵng 3 ngày 2 đêm",
                "diemDen" => "Đà Nẵng",
                "gia" => 3800000,
                "soNgay" => 3
            )
        );
    ?>

    <?php
        foreach ($tours as $tour) {
            echo "<div class='tour-card'>";
            echo "<h2>" . $tour["ten"] . "</h2>";
            echo "<p>Mã tour: " . $tour["ma"] . "</p>";
            echo "<p>Điểm đến: " . $tour["diemDen"] . "</p>";
            echo "<p>Số ngày: " . $tour["soNgay"] . "</p>";
            echo "<p class='price'>Giá: " . $tour["gia"] . " VNĐ</p>";
            echo "</div>";
        }
    ?>

    <div class="form-box">
        <h2>Form đặt tour</h2>

        <form method="post">
            <label>Họ tên:</label>
            <input type="text" name="hoTen">

            <label>Chọn tour:</label>
            <select name="maTour">
                <option value="">-- Chọn tour --</option>

                <?php
                    foreach ($tours as $tour) {
                        echo "<option value='" . $tour["ma"] . "'>";
                        echo $tour["ma"] . " - " . $tour["ten"];
                        echo "</option>";
                    }
                ?>

            </select>

            <label>Số người:</label>
            <input type="text" name="soNguoi">

            <button type="submit">Đặt tour</button>
        </form>
    </div>

    <?php
        if (isset($_POST["hoTen"])) {
            $hoTen = trim($_POST["hoTen"]);
            $maTour = $_POST["maTour"];
            $soNguoi = $_POST["soNguoi"];

            if (empty($hoTen)) {
                echo "<div class='error'>Vui lòng nhập họ tên.</div>";
            } elseif (empty($maTour)) {
                echo "<div class='error'>Vui lòng chọn tour.</div>";
            } elseif (!is_numeric($soNguoi) || $soNguoi <= 0) {
                echo "<div class='error'>Số người phải là số và lớn hơn 0.</div>";
            } else {
                $tourDaChon = null;

                foreach ($tours as $tour) {
                    if ($tour["ma"] == $maTour) {
                        $tourDaChon = $tour;
                        break;
                    }
                }

                if ($tourDaChon == null) {
                    echo "<div class='error'>Mã tour không hợp lệ.</div>";
                } else {
                    $tongTien = $tourDaChon["gia"] * $soNguoi;

                    echo "<div class='success'>";
                    echo "<h2>Đặt tour thành công</h2>";
                    echo "<p>Khách hàng: " . $hoTen . "</p>";
                    echo "<p>Tour đã chọn: " . $tourDaChon["ten"] . "</p>";
                    echo "<p>Điểm đến: " . $tourDaChon["diemDen"] . "</p>";
                    echo "<p>Số người: " . $soNguoi . "</p>";
                    echo "<p>Tổng tiền: " . $tongTien . " VNĐ</p>";
                    echo "</div>";
                }
            }
        }
    ?>

</div>

</body>
</html>