<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../db/database.php';

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT * FROM trips WHERE id = ?");
$stmt->execute([$id]);
$trip = $stmt->fetch();

if (!$trip) {
    echo "Путешествие не найдено.";
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title><?php echo htmlspecialchars($trip['title']); ?></title>
    <link rel="stylesheet" href="../css/style.css">
</head>
<body>
    <h1><?php echo htmlspecialchars($trip['title']); ?></h1>
    <p><?php echo nl2br(htmlspecialchars($trip['description'])); ?></p>
    <p>Местоположение: <?php echo htmlspecialchars($trip['location']); ?></p>
    <p>Стоимость: <?php echo htmlspecialchars($trip['cost']); ?></p>
    <p>Места культурного наследия: <?php echo nl2br(htmlspecialchars($trip['heritage_sites'])); ?></p>
    <p>Места для посещения: <?php echo nl2br(htmlspecialchars($trip['places_to_visit'])); ?></p>
    <p>Оценка: <?php echo nl2br(htmlspecialchars($trip['rating'])); ?></p>
    <?php if ($trip['image_path']): ?>
        <img src="<?php echo htmlspecialchars($trip['image_path']); ?>" alt="Изображение места">
    <?php endif; ?>
    <a href="view_all_trips.php">Назад</a>
</body>
</html>