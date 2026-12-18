<?php
$id = isset($_GET['id']) ? $_GET['id'] : '';

if ($id != '') {
    $db->query("DELETE FROM blokir_jadwal WHERE id_blokir=$id");
}

header("Location: index.php?p=blokir");
exit;
?>