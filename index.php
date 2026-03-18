<?php
require_once 'includes/auth.php';
if (isLoggedIn()) {
    header('Location: pages/index.php');
} else {
    header('Location: login.php');
}
exit;
