<?php
// Customer logout: forget the customer, keep any admin login in the same browser
require 'config.php';

unset($_SESSION['customer_id'], $_SESSION['customer_name']);
flash('You have logged out.');
redirect('index.php');
