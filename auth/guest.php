<?php
require_once '../includes/db.php';
require_once '../includes/auth.php';

set_guest_access();

$next = $_GET['next'] ?? '';
if (!empty($next) && str_starts_with($next, '/')) {
    header('Location: ' . $next);
} else {
    header('Location: ' . BASE_URL . '/');
}
exit;
