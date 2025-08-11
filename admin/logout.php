<?php
require __DIR__ . '/../inc/config.php';
session_unset(); session_destroy();
header('Location: ' . BASE_URL . '/admin/login.php'); exit;
