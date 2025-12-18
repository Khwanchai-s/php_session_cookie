<?php
session_start(); // เริ่มใช้งาน Session

$_SESSION['username'] = "student01";
$_SESSION['role'] = "admin";

echo "สร้าง Session เรียบร้อย";
?>