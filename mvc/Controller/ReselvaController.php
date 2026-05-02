<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../bd/conexao.php";
require_once "../Model/reselva.php";
require_once "../Model/reselvaServico.php";

$reselvas = [];
$acao = $_GET['acao'] ?? $_POST['acao'] ?? null;

$conexao = (new Conexao())->conectar();
$reselva = new Reselva();

if($acao == "solicitar"){

    $reselva->__set("usuario_id", $_SESSION['usuario']['id']);
    $reselva->__set("livro_id", $_POST['livro']);
    $reselva->__set("data_reselva", $_POST['data_r']);

    $reselva = new ReselvaServico($conexao, $reselva);
    $msg = $reselva->solicitar();

    header("Location: ../View/dashboard.php?msg=$msg");
}

elseif($acao == "listarUsuario"){

    $reselva->__set("usuario_id", $_SESSION['usuario']['id']);
    $servico = new ReselvaServico($conexao, $reselva);
    $reselvas = $servico->listarUsuario();
}
  elseif ($acao == "removerReselva" && isset($_GET['id'])) {

    $reselva = new Reselva();
    $reselva->__set("id", $_GET['id']);

    $reselvaServico = new ReselvaServico($conexao, $reselva);

    $reselvaServico->remover();

     header("Location: ../View/dashboardAdmin.php?acao=listarReselva");
    exit;
}

elseif($acao == "listarReselva"){

    $servico = new ReselvaServico($conexao, $reselva);
    $reselvas = $servico->listarReselva();
}

elseif($acao == "aprovar"){
    $reselva->__set("id", $_GET['id']);
    (new ReselvaServico($conexao, $reselva))->aprovar();
    header("Location: ../View/dashboardAdmin.php?acao=listarReselva");

}

elseif($acao == "cancelar"){
    $reselva->__set("id", $_GET['id']);
    (new ReselvaServico($conexao, $reselva))->cancelar();
    header("Location: ../View/dashboardAdmin.php?acao=listarReselva");
}
elseif($acao == "totalReselvas"){
    
    $servico = new ReselvaServico($conexao,$reselva);
    $totalReselvas = $servico->totalReselvas();

}
