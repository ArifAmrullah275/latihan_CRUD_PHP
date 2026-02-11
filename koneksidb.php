<?php
    $servername = "localhost";
    $username = "root";
    $password = "";
    $dbname = "latihan_crud"; // nama database

    // membuat koneksi
    $conn = new mysqli($servername, $username, $password, $dbname);

    // memeriksa koneksi
    if ($conn->connect_error) {
        die("Koneksi gagal: " . $conn->connect_error);
    }

    // set karakter encodingg
    $conn->set_charset("utf8");
?>