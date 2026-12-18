<?php
$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($id != '') {
    $db->query("DELETE FROM unit WHERE id_unit=$id");
}

header("Location: index.php?p=unit");
exit;
?>