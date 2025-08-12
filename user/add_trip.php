<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: ../auth/login.php');
    exit;
}

require_once '../db/database.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $user_id = $_SESSION['user_id'];
    $title = $_POST['title'];
    $description = $_POST['description'];
    $location = $_POST['location'];
    $latitude = $_POST['latitude'];
    $longitude = $_POST['longitude'];
    $cost = $_POST['cost'];
    $heritage_sites = $_POST['heritage_sites'];
    $places_to_visit = $_POST['places_to_visit'];
    $rating_mobility = $_POST['rating_mobility'];
    $rating_safety = $_POST['rating_safety'];
    $rating_population = $_POST['rating_population'];
    $rating_vegetation = $_POST['rating_vegetation'];
    $image_path = '';

    if (isset($_FILES['image']) && $_FILES['image']['error'] === UPLOAD_ERR_OK) {
        $file_tmp_path = $_FILES['image']['tmp_name'];
        $file_name = $_FILES['image']['name'];
        $image_path = '../uploads/' . $file_name;
        move_uploaded_file($file_tmp_path, $image_path);
    }

    $stmt = $pdo->prepare("INSERT INTO trips (user_id, title, description, location, latitude, longitude, image_path, cost, heritage_sites, places_to_visit, rating_mobility, rating_safety, rating_population, rating_vegetation) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$user_id, $title, $description, $location, $latitude, $longitude, $image_path, $cost, $heritage_sites, $places_to_visit, $rating_mobility, $rating_safety, $rating_population, $rating_vegetation]);

    header('Location: index.php');
    exit;
}
?>

<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <title>Добавить путешествие</title>
    <link rel="stylesheet" href="../css/style.css">
    <link rel="stylesheet" href="https://unpkg.com/leaflet/dist/leaflet.css" />
    <link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />
</head>
<body>
    <div class="container">
        <h1>Добавить путешествие</h1>
        <form method="POST" action="" enctype="multipart/form-data">
            <label for="title">Название:</label>
            <input type="text" id="title" name="title" required>
            
            <label for="description">Описание:</label>
            <textarea id="description" name="description" required></textarea>
            
            <label for="location">Местоположение:</label>
            <input type="text" id="location" name="location" required>
            
            <label for="latitude">Широта:</label>
            <input type="text" id="latitude" name="latitude" readonly>
            
            <label for="longitude">Долгота:</label>
            <input type="text" id="longitude" name="longitude" readonly>
            
            <div id="map"></div>
            
            <label for="cost">Стоимость:</label>
            <input type="number" step="0.01" id="cost" name="cost">
            
            <label for="heritage_sites">Места культурного наследия:</label>
            <textarea id="heritage_sites" name="heritage_sites"></textarea>
            
            <label for="places_to_visit">Места для посещения:</label>
            <textarea id="places_to_visit" name="places_to_visit"></textarea>
            
            <h3>Оценка:</h3>
            
            <label for="rating_mobility">Удобство передвижения:</label>
            <select id="rating_mobility" name="rating_mobility" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            
            <label for="rating_safety">Безопасность:</label>
            <select id="rating_safety" name="rating_safety" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            
            <label for="rating_population">Населенность:</label>
            <select id="rating_population" name="rating_population" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            
            <label for="rating_vegetation">Растительность:</label>
            <select id="rating_vegetation" name="rating_vegetation" required>
                <option value="1">1</option>
                <option value="2">2</option>
                <option value="3">3</option>
                <option value="4">4</option>
                <option value="5">5</option>
            </select>
            
            <label for="image">Изображение:</label>
            <input type="file" id="image" name="image">
            
            <button type="submit">Добавить</button>
        </form>
        <a href="index.php">Назад</a>
    </div>

    <script src="https://unpkg.com/leaflet/dist/leaflet.js"></script>
    <script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
    <script>
        var map = L.map('map').setView([51.505, -0.09], 13);

        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(map);

        var geocoder = L.Control.Geocoder.nominatim();
        var control = L.Control.geocoder({
            query: '',
            placeholder: 'Введите адрес для поиска...',
            geocoder: geocoder
        }).addTo(map);

        var marker;

        control.on('markgeocode', function(e) {
            var latlng = e.geocode.center;
            if (marker) {
                marker.setLatLng(latlng);
            } else {
                marker = L.marker(latlng).addTo(map);
            }
            map.setView(latlng, 13);
            document.getElementById('latitude').value = latlng.lat;
            document.getElementById('longitude').value = latlng.lng;
            document.getElementById('location').value = e.geocode.name;
        });

        map.on('click', function(e) {
            var lat = e.latlng.lat;
            var lng = e.latlng.lng;

            if (marker) {
                marker.setLatLng(e.latlng);
            } else {
                marker = L.marker(e.latlng).addTo(map);
            }

            document.getElementById('latitude').value = lat;
            document.getElementById('longitude').value = lng;
        });
    </script>
</body>
</html>