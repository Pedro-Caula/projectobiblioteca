<?php
include __DIR__ . '/../../config/conexao.php';
include __DIR__ . '/../../controller/EmprestimoController.php';

$controller = new EmprestimoController($pdo);

if(!isset($_GET['id'])) { header("Location: listadmin.php"); exit; }
$id = intval($_GET['id']);
$controller->remover($id);

header("Location: listadmin.php");
exit;

?>