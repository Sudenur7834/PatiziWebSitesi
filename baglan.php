<?php
session_start();
$host = "localhost";
$user = "root";
$pass = ""; //kullanıcı kendi şifresini girmeli
$db = "patizi_db";

mysqli_report(MYSQLI_REPORT_OFF);

$baglanti = mysqli_connect($host, $user, $pass, $db);

if (!$baglanti) {
    die("Bağlantı başarısız: " . mysqli_connect_error());
}

mysqli_set_charset($baglanti, "utf8");
