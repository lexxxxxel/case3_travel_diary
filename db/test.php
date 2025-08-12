<?php
require_once 'database.php';

try {
    // Добавление столбцов latitude и longitude в таблицу trips
    $pdo->exec("ALTER TABLE trips ADD COLUMN latitude DECIMAL(10, 8) NOT NULL AFTER location");
    $pdo->exec("ALTER TABLE trips ADD COLUMN longitude DECIMAL(11, 8) NOT NULL AFTER latitude");

    // Добавление столбцов для оценок в таблицу trips
    $pdo->exec("ALTER TABLE trips ADD COLUMN rating_mobility TINYINT NOT NULL AFTER places_to_visit");
    $pdo->exec("ALTER TABLE trips ADD COLUMN rating_safety TINYINT NOT NULL AFTER rating_mobility");
    $pdo->exec("ALTER TABLE trips ADD COLUMN rating_population TINYINT NOT NULL AFTER rating_safety");
    $pdo->exec("ALTER TABLE trips ADD COLUMN rating_vegetation TINYINT NOT NULL AFTER rating_population");

    echo "Столбцы latitude, longitude, rating_mobility, rating_safety, rating_population и rating_vegetation успешно добавлены в таблицу trips.";
} catch (PDOException $e) {
    echo "Ошибка при добавлении столбцов: " . $e->getMessage();
}
?>