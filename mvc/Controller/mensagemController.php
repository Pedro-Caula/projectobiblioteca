<?php
include_once "../bd/conexao.php";
include_once "../Model/mensagemServico.php";
include_once "../Model/mensagem.php";

$mensagens = [];
if (isset($_GET['acao'])) {

    $acao = $_GET['acao'];

    if ($acao=="cadastrar"){

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $conexao = new Conexao();

        $mensagem = new Mensagem();
        $mensagem->__set("mensagem", $_POST['mensagem']);
        $mensagem->__set("usuario_id", $_SESSION['usuario']['id']);
        $mensagem->__set("tipo", "usuario");

        $servico = new MensagemServico($conexao, $mensagem);
        $servico->cadastrar();

        header("location:../View/dashboard.php?acao=listarMensagem");
        exit;

    } elseif ($acao == "responder") {

        if (session_status() === PHP_SESSION_NONE) {
            session_start();
        }

        $conexao = new Conexao();

        $mensagem = new Mensagem();
        $mensagem->__set("mensagem", $_POST['mensagem']);
        $mensagem->__set("usuario_id", $_POST['usuario_id']);
        $mensagem->__set("tipo", "admin");

        $servico = new MensagemServico($conexao, $mensagem);
        $servico->cadastrar();

        header("location:../View/dashboardAdmin.php?acao=listarMensagem&usuario_id=".$_POST['usuario_id']);
        exit;

    } elseif ($acao == "listarUsuarios") {

        $conexao = new Conexao();
        $mensagem = new Mensagem();

        $servico = new MensagemServico($conexao, $mensagem);
        $usuarios = $servico->listarUsuariosComMensagem();

    }
   elseif ($acao == "removerMensagem" && isset($_GET['id'])) {

    $conexao = new Conexao();

    $mensagem = new Mensagem();
    $mensagem->__set("id", $_GET['id']);

    $mensagemServico = new MensagemServico($conexao,$mensagem);

    $mensagemObj = $mensagemServico->buscarId();

    $usuario_id = $mensagemObj->usuario_id;

    $mensagemServico->remover();

    header("location:../View/dashboardAdmin.php?acao=listarMensagem&usuario_id=".$usuario_id);
    exit;
}
elseif ($acao == "listarMensagem") {

    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $conexao = new Conexao();

    $mensagem = new Mensagem();
    $servico = new MensagemServico($conexao, $mensagem);

    $usuario_id = $_SESSION['usuario']['id'];

    $mensagens = $servico->listarMensagem($usuario_id);
}
    elseif ($acao == "listarMensagemAdmin") {

        $conexao = new Conexao();
        $mensagem = new Mensagem();

        $servico = new MensagemServico($conexao, $mensagem);

        $usuario_id = $_GET['usuario_id'] ?? null;

        if ($usuario_id) {
            $mensagens = $servico->listarMensagemPorUsuario($usuario_id);
        }
    }
}
