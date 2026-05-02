<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../bd/conexao.php';
require_once '../Model/Usuario.php';
require_once '../Model/UsuarioServico.php';

$usuarios = [];
$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
$conexao = new Conexao();
$usuario = new Usuario();

if($acao == 'cadastrar'){


    $usuario->__set('nome', $_POST['nome']);
    $usuario->__set('email', $_POST['email']);
    $usuario->__set('senha', $_POST['senha']);

    // 📌 TRATAR IMAGEM
  // 📌 TRATAR IMAGEM MELHORADO
if(isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0){

    $extensoesPermitidas = ['jpg', 'jpeg', 'png', 'gif', 'webp', 'heic'];

    $extensao = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));

    // validar extensão
    if(!in_array($extensao, $extensoesPermitidas)){
        die("Formato de imagem não permitido!");
    }

    // gerar nome único
    $nomeImagem = uniqid("img_") . "." . $extensao;

    $diretorio = "../uploads/";

    // criar pasta se não existir
    if(!is_dir($diretorio)){
        mkdir($diretorio, 0755, true);
    }

    $caminho = $diretorio . $nomeImagem;

    if(move_uploaded_file($_FILES['imagem']['tmp_name'], $caminho)){
        $usuario->__set('imagem', $nomeImagem);
    } else {
        die("Erro ao fazer upload da imagem.");
    }

} else {
    $usuario->__set('imagem', 'default.png'); // imagem padrão
}

    $usuarioServico = new UsuarioServico($conexao, $usuario);
    $usuarioServico->cadastrar();

    header("Location: ../View/login.php");

}
  elseif ($acao == "listarUsuario") {
        $conexao = new Conexao();
        $usuario = new Usuario();
        $usuarioServico = new UsuarioServico($conexao, $usuario);
        $usuarios = $usuarioServico->listarUsuario();


    } elseif ($acao == "removerUsuario" && isset($_GET['id'])) {
        $conexao = new Conexao();

        $usuario = new Usuario();
        $usuario->__set("id", $_GET['id']);
        $usuarioServico = new UsuarioServico($conexao, $usuario);

        $usuarioServico->remover();

        header("location:../View/dashboardAdmin.php?acao=listarUsuario");
        exit;
    }
    //REMOVER O USUARIO NA SUA SESSÃO
    elseif ($acao == "removerUsuarioUs" && isset($_GET['id'])) {
        $conexao = new Conexao();

        $usuario = new Usuario();
        $usuario->__set("id", $_GET['id']);
        $usuarioServico = new UsuarioServico($conexao, $usuario);

        $usuarioServico->removerUs();

        header("location:../View/site.php");
        exit;
    } 
   elseif ($acao == "editarUsuario") {

    $usuario->__set("id", $_POST['id']);
    $usuario->__set("nome", $_POST['nome']);
    $usuario->__set("email", $_POST['email']);

    // 🔹 SENHA (opcional)
    if (!empty($_POST['senha'])) {
        $usuario->__set('senha', password_hash($_POST['senha'], PASSWORD_DEFAULT));
    } else {
        $usuario->__set("senha", null);
    }

    // 🔹 IMAGEM (opcional)
    $nomeImagem = null;

    if (isset($_FILES['imagem']) && $_FILES['imagem']['error'] == 0) {

        $ext = strtolower(pathinfo($_FILES['imagem']['name'], PATHINFO_EXTENSION));
        $nomeImagem = uniqid("img_") . "." . $ext;

        $dir = "../uploads/";
        if (!is_dir($dir)) mkdir($dir, 0755, true);

        move_uploaded_file($_FILES['imagem']['tmp_name'], $dir . $nomeImagem);

        $usuario->__set("imagem", $nomeImagem);

    } else {
        $usuario->__set("imagem", $_SESSION['usuario']['imagem']);
    }

    // 🔥 ATUALIZAR NO BANCO
   $usuarioServico = new UsuarioServico($conexao, $usuario);
$usuarioServico->editar();

    // 🔥 ATUALIZAR SESSÃO
    $_SESSION['usuario']['nome'] = $_POST['nome'];
    $_SESSION['usuario']['email'] = $_POST['email'];

    if ($nomeImagem != null) {
        $_SESSION['usuario']['imagem'] = $nomeImagem;
    }

    echo json_encode(["status" => "ok"]);
    exit;
}

elseif($acao == 'login'){

    $usuario->__set('email', $_POST['email']);
    $usuario->__set('senha', $_POST['senha']);

    $servico = new UsuarioServico($conexao, $usuario);
    $user = $servico->login();
  
    if($user){
        $_SESSION['usuario'] = $user;
        header("Location: ../View/dashboard.php");
    }else{
        header("Location: ../View/login.php?erro=1");
    }
}

elseif($acao == 'logout'){
    session_destroy();
    header("Location: ../View/site.php");
}
elseif($acao == "totalUsuarios"){
    
    $servico = new UsuarioServico($conexao,$usuario);
    $totalUsuarios = $servico->totalUsuarios();

}


