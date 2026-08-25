<?php
require_once "../config/db.php";

unset($_SESSION["admin_id"], $_SESSION["admin_nom"]);

header("Location: login.php");
exit;
?>