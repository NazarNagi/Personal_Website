<?php
session_start();
$_GET['action'] = 'dashboard';
$_GET['page'] = 'courses';
$_SERVER['REQUEST_METHOD'] = 'GET';
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
require 'public/index.php';
