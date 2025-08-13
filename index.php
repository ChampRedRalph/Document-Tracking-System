
<?php
require_once "db.php";
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
} else {
    header("Location: documents.php");
    exit;
}
?>
