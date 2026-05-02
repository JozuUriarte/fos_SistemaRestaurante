<?php 
$conn = new mysqli('localhost', 'root', '', 'fos_db');
if ($conn->connect_error) {
    die("No se pudo conectar a MySQL: " . $conn->connect_error);
}
$conn->set_charset("utf8");
