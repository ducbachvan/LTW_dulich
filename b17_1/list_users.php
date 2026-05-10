<?php
require_once "db.php";

$sql = "SELECT id, username, full_name, email, created_at
        FROM users
        ORDER BY id ASC";

$stmt = $conn->prepare($sql);
$stmt->execute();

$users = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <title>Danh sách người dùng</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #f4f6f8;
            padding: 30px;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            background: white;
        }

        th, td {
            border: 1px solid #ccc;
            padding: 10px;
        }

        th {
            background: #1f6feb;
            color: white;
        }

        h2 {
            color: #1f3b57;
        }
    </style>
</head>
<body>

<h2>Danh sách người dùng</h2>

<table>
    <tr>
        <th>ID</th>
        <th>Username</th>
        <th>Họ tên</th>
        <th>Email</th>
        <th>Ngày tạo</th>
    </tr>

    <?php foreach ($users as $user): ?>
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