<?php
if(isset($_POST["hoten"]))
{
    setcookie("hoten", $_POST["hoten"], time() + 10);
    $hoten = $_POST["hoten"];
}
else
{
    if(isset($_COOKIE["hoten"]))
    {
        $hoten = $_COOKIE["hoten"];
    }
    else
    {
        $hoten = "";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nhớ tên bằng Cookie</title>
</head>
<body>

<h1>Demo Cookie nhớ tên</h1>

<?php
if($hoten != "")
{
    echo "<p>Xin chào, <b>$hoten</b>!</p>";
}
else
{
    echo "<p>Website chưa biết tên bạn.</p>";
}
?>

<form method="post">
    <input type="text" name="hoten" placeholder="Nhập họ tên">
    <button type="submit">Lưu tên</button>
</form>

</body>
</html>