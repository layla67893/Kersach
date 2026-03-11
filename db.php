<?php
$servername = "localhost";
$username   = "root";
$password   = "root"; // или пусто ""
$dbname     = "praktik";

$conn = new mysqli("localhost", "root", "root", "praktik");

if ($conn->connect_error) {
    die("Ошибка подключения: " . $conn->connect_error);
}

session_start();
