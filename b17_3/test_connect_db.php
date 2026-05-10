<?php

use FFI\Exception;

$host='localhost';
$db_name='ltweb_users';
$user_db='root';
$pass_db='';

try{
    echo "host:" . $host . ";dbname:" . $db_name . "; user_db:" . $user_db . "; pass_db:" . $pass_db;
    $conn=new PDO("mysql:host=$host;dbname=$db_name",$user_db,$pass_db);
    var_dump($conn);
    echo "Kết nối thành công";
    $conn ->setAttribute(PDO::ATTR_ERRMODE,PDO::ERRMODE_EXCEPTION);
    $sql_cm="SELECT * FROM users";
    $tmp_db=$conn->prepare($sql_cm);
    $tmp_db->execute();
    $all_users = $tmp_db->fetchAll(PDO::FETCH_ASSOC);
?>
    <!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Document</title>
    </head>
    <body>
        <table border="3px" style="border-color: red;">
            <tr>
                <th>ID</th>
                <th>Username</th>
                <th>Họ tên</th>
                <th>Email</th>
                <th>Ngày tạo</th>
            </tr>
                <?php foreach ($all_users as $user): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user["id"]); ?></td>
                        <td><?php echo htmlspecialchars($user["username"]); ?></td>
                        <td><?php echo htmlspecialchars($user["full_name"]); ?></td>
                        <td><?php echo htmlspecialchars($user["email"]); ?></td>
                        <td><?php echo htmlspecialchars($user["created_at"]); ?></td>
                    </tr>
                <?php endforeach; ?>
        </table>
    </body>
    </html>
<?php
}
catch(PDOException $ex){
    echo 'Không thể kết nối cơ sở dữ liệu - ' . $ex->getMessage();
}
?>