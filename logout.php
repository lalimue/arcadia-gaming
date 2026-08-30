<?php

session_start();

// حذف جميع بيانات الجلسة
$_SESSION = [];

// تدمير الجلسة
session_destroy();

// تحويل المستخدم إلى صفحة تسجيل الدخول
header('Location: login.php');
exit;

?>