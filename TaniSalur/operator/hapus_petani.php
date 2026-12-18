<?php

$id =$_GET['id'];

if (!empty($id)) {
    $db->del("petani", [
        'id_petani' => $id
    ]);
}

header("Location: ./?page=petani");
exit;

?>
