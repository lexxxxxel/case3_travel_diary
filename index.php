<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('Location: auth/login.php');
    exit;
} else {
    header('Location: user/index.php');
    exit;
}
?>