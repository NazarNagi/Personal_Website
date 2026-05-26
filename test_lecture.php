<?php
session_start();
$_SERVER['REQUEST_METHOD'] = 'GET';
$_GET['action'] = 'create';
$_GET['entity'] = 'lecture';
$_SESSION['user_id'] = 1;
$_SESSION['username'] = 'admin';
require 'public/index.php';
