<?php
$conn = new PDO("mysql:host=localhost;dbname=lms_db","root","");
$conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
?>