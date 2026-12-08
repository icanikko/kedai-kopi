<?php
mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);

$conn = new mysqli('localhost', 'root', '', 'db_kedai_kopi');
$conn->set_charset('utf8mb4');

function rupiah($n) {
    return 'Rp ' . number_format($n, 0, ',', '.');
}

function e($s) {
    return htmlspecialchars($s, ENT_QUOTES, 'UTF-8');
}
