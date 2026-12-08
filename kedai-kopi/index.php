<?php
require 'config/auth.php';

if (empty($_SESSION['user'])) {
    header('Location: login.php');
} else {
    header('Location: ' . halaman_awal($_SESSION['user']['role']));
}
