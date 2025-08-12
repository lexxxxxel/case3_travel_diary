<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../db/database.php';

$user_id = $_SESSION['user_id'];

// Получение путешествий текущего пользователя
$stmt = $pdo->prepare("SELECT * FROM trips WHERE user_id = ?");
$stmt->execute([$user_id]);
$my_trips = $stmt->fetchAll();

// Получение путешествий других пользователей
$stmt = $pdo->prepare("SELECT * FROM trips WHERE user_id != ?");
$stmt->execute([$user_id]);
$other_trips = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Все путешествия</title>
    <link rel="stylesheet" href="../css/style.css">
    <style>
        .container {
            max-width: 800px;
            margin: 20px auto;
            padding: 20px;
            background-color: #fff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        }
        h1, h2 {
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }
        table, th, td {
            border: 1px solid #ccc;
        }
        th, td {
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f4f4f4;
        }
        a.button {
            display: inline-block;
            padding: 10px 20px;
            margin-top: 10px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 5px;
        }
        a.button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h1>Все путешествия</h1>

        <h2>Мои путешествия</h2>
        <table>
            <tr>
                <th>Название</th>
                <th>Описание</th>
                <th>Местоположение</th>
                <th>Стоимость</th>
                <th>Действия</th>
            </tr>
            <?php foreach ($my_trips as $trip): ?>
            <tr>
                <td><?php echo htmlspecialchars($trip['title']); ?></td>
                <td><?php echo htmlspecialchars($trip['description']); ?></td>
                <td><?php echo htmlspecialchars($trip['location']); ?></td>
                <td><?php echo htmlspecialchars($trip['cost']); ?></td>
                <td>
                    <a href="view_trip.php?id=<?php echo $trip['id']; ?>">Просмотр</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <h2>Путешествия других пользователей</h2>
        <table>
            <tr>
                <th>Название</th>
                <th>Описание</th>
                <th>Местоположение</th>
                <th>Стоимость</th>
                <th>Действия</th>
            </tr>
            <?php foreach ($other_trips as $trip): ?>
            <tr>
                <td><?php echo htmlspecialchars($trip['title']); ?></td>
                <td><?php echo htmlspecialchars($trip['description']); ?></td>
                <td><?php echo htmlspecialchars($trip['location']); ?></td>
                <td><?php echo htmlspecialchars($trip['cost']); ?></td>
                <td>
                    <a href="view_trip.php?id=<?php echo $trip['id']; ?>">Просмотр</a>
                </td>
            </tr>
            <?php endforeach; ?>
        </table>

        <a href="index.php" class="button">Назад</a>
    </div>
</body>
</html>