<?php
$conn = mysqli_connect("localhost", "root", "", "meldata");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}
?>