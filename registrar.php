<?php
date_default_timezone_set('America/El_Salvador');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $usuario = trim($_POST['nuevo_usuario']);
    $clave   = trim($_POST['nueva_clave']);
    $ts      = date('Y-m-d H:i:s');

    file_put_contents(__DIR__ . '/usuarios.txt', "$ts\t$usuario\t$clave\n", FILE_APPEND | LOCK_EX);

    header('Location: huellitas.html');
    exit;
}
header('Location: index.html');
exit;
?>
