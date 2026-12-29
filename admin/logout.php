<?php
// Admin logout
require '../config.php';

unset($_SESSION['admin_id'], $_SESSION['admin_name']);
redirect('login.php');
