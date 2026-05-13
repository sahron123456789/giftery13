<?php
session_start();
require_once dirname(__DIR__) . '/includes/config.php';
header("Location: ../login.php");
exit;
