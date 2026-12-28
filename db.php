<?php

$conn = mysqli_connect(
    "localhost",
    "root",
    "",
    "civicfix"
);

if (!$conn) {
    die("Database connection failed: " .
        mysqli_connect_error());
}



?>