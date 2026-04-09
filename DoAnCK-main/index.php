<?php
session_start();
require_once 'Config/database.php';
require_once 'Config/config.php';
require_once 'App/Controllers/PNem06/HomeController.php';
$db = Database::getInstance()->getConnection();
$ctrl = new HomeController($db);


ob_start();
try {
if (isset($_GET['controller']) && $_GET['controller'] === 'home') {
$action = $_GET['action'] ?? 'index';
if ($action === 'search') {
$ctrl->search($_GET['keyword'] ?? '');
} elseif ($action === 'showNewsDetail') {
$ctrl->showNewsDetail($_GET['id'] ?? 0);
} else {
$page = $_GET['page'] ?? 1;
$ctrl->index($page);
}
} else {
$ctrl->index(1);
}
} catch (Exception $e) {
echo "<div class='alert alert-danger'>Lỗi: " . $e->getMessage() . "</div>";
}
$content = ob_get_clean();


include 'App/Views/member/layouts/main.php';
?>

