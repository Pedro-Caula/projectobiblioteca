<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
require_once "../bd/conexao.php";
require_once "../Model/emprestimo.php";
require_once "../Model/EmprestimoServico.php";

$emprestimos = [];
$acao = $_GET['acao'] ?? $_POST['acao'] ?? null;

$conexao = (new Conexao())->conectar();
$emprestimo = new Emprestimo();

if($acao == "solicitar"){

    $emprestimo->__set("usuario_id", $_SESSION['usuario']['id']);
    $emprestimo->__set("livro_id", $_POST['livro']);
    $emprestimo->__set("data_emprestimo", $_POST['data_e']);
    $emprestimo->__set("data_devolucao", $_POST['data_d']);

    $servico = new EmprestimoServico($conexao, $emprestimo);
    $msg = $servico->solicitar();

    header("Location: ../View/dashboard.php?msg=$msg");
}

elseif($acao == "listarUsuario"){

    $emprestimo->__set("usuario_id", $_SESSION['usuario']['id']);
    $servico = new EmprestimoServico($conexao, $emprestimo);
    $emprestimos = $servico->listarUsuario();
}

elseif($acao == "listarTodos"){

    $servico = new EmprestimoServico($conexao, $emprestimo);
    $emprestimos = $servico->listarTodos();
}

elseif($acao == "aprovar"){
    $emprestimo->__set("id", $_GET['id']);
    (new EmprestimoServico($conexao, $emprestimo))->aprovar();
    header("Location: ../View/dashboardAdmin.php?acao=listarTodos");

}

elseif($acao == "cancelar"){
    $emprestimo->__set("id", $_GET['id']);
    (new EmprestimoServico($conexao, $emprestimo))->cancelar();
    header("Location: ../View/dashboardAdmin.php?acao=listarTodos");
}
elseif($acao == "devolver"){
    $emprestimo->__set("id", $_GET['id']);
    (new EmprestimoServico($conexao, $emprestimo))->devolver();

    header("Location: ../View/dashboardAdmin.php?acao=listarTodos");
}
  elseif ($acao == "removerEmprestimo" && isset($_GET['id'])) {

    $emprestimo = new Emprestimo();
    $emprestimo->__set("id", $_GET['id']);

    $emprestimoServico = new EmprestimoServico($conexao, $emprestimo);

    $emprestimoServico->remover();

    header("Location: ../View/dashboardAdmin.php?acao=listarTodos");
    exit;
}
elseif($acao == "totalEmprestimos"){
    
    $servico = new EmprestimoServico($conexao,$emprestimo);
    $totalEmprestimos = $servico->totalEmprestimos();

}