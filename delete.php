<?php
require_once 'config/db.php';

if (isset($_GET["id"])) {
    $id = $_GET["id"];
    $sql = "DELETE FROM clients WHERE id=$id";
    $connection->query($sql);
}

header("location: index.php");
exit;
?>
