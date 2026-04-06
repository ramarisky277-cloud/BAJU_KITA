<?php

$host = 'localhost';
$users = 'root';
$password = '';
$databse = 'db_bajukita';

$conn = new mysqli($host, $users, $password, $databse);

if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}


