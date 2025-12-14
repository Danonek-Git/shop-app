<?php
require 'auth.php';
require_login();

unset($_SESSION['cart']);

header('Location: cart.php');
exit;
