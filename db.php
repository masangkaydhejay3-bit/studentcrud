<?php

$conn = mysqli_connect("localhost", "root", "", "studentcrud");

if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

?>