<?php

$id =$_GET['id'];

if (!empty($id)) {
    $db->del("panen_gabah", [
        'id_panen' => $id
    ]);
}

header("Location: ./?page=stok_gabah");
exit;

?>
