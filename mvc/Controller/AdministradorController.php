<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

require_once '../bd/conexao.php';
require_once '../Model/Administrador.php';
require_once '../Model/AdministradorServico.php';

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';
$conexao = new Conexao();
$administrador = new Administrador();

$administradores = [];
if($acao == 'cadastrar'){

    $administrador->__set('nome', $_POST['nome']);
    $administrador->__set('email', $_POST['email']);
    $administrador->__set('senha', $_POST['senha']);

$imagem = $_POST['imagem_atual'];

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

        // apagar imagem antiga (se não for default)
        if($imagem != 'default.png' && file_exists($diretorio . $imagem)){
            unlink($diretorio . $imagem);
        }

        $imagem = $nomeImagem;

    } else {
        die("Erro ao fazer upload da imagem.");
    }
}

// seta imagem final
$administrador->__set("imagem", $imagem);

    $administradorServico = new AdministradorServico($conexao, $administrador);
    $administradorServico->cadastrar();

    header("Location: ../View/dashboardAdmin.php");

}


elseif ($acao == "listarAdministrador") {

    if(!isset($_SESSION['administrador'])){
        header("Location: ../View/loginAdmin.php");
        exit;
    }

    // permitir apenas admin com id = 1
    if($_SESSION['administrador']['id'] != 1){
        header("Location: ../View/dashboardAdmin.php?erro=sem_permissao");
        exit;
    }

    $conexao = new Conexao();
    $administrador = new Administrador();
    $administradorServico = new AdministradorServico($conexao, $administrador);
    $administradores = $administradorServico->listarAdmin();
}
 elseif ($acao == "removerAdmin" && isset($_GET['id'])) {
        $conexao = new Conexao();

        $administrador = new Administrador();
        $administrador->__set("id", $_GET['id']);
        $administradorServico = new AdministradorServico($conexao, $administrador);

        $administradorServico->remover();

        header("location:../View/dashboardAdmin.php?acao=listarAdministrador");
        exit;
    }
    //editar
     elseif ($acao == "editarAdministrador") {

    $administrador->__set("id", $_GET['id']);
    $administrador->__set("nome", $_POST['nome']);
    $administrador->__set("email", $_POST['email']);
    $administrador->__set("senha", $_POST['senha']);

   $imagem = $_POST['imagem_atual'];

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

        // apagar imagem antiga (se não for default)
        if($imagem != 'default.png' && file_exists($diretorio . $imagem)){
            unlink($diretorio . $imagem);
        }

        $imagem = $nomeImagem;

    } else {
        die("Erro ao fazer upload da imagem.");
    }
}

// seta imagem final
$administrador->__set("imagem", $imagem);

    $administradorServico = new AdministradorServico($conexao, $administrador);
    $administradorServico->editar();

    header("location:../View/dashboardAdmin.php?acao=listarAdministrador");
    exit;
}
 
    

elseif($acao == 'login'){

    $administrador->__set('email', $_POST['email']);
    $administrador->__set('senha', $_POST['senha']);

    $administrador = new AdministradorServico($conexao, $administrador);
    $user = $administrador->login();
  
    if($user){
        $_SESSION['administrador'] = $user;
        header("Location: ../View/dashboardAdmin.php");
    }else{
        header("Location: ../View/loginAdmin.php?erro=1");
    }
}

elseif($acao == 'logout'){
    session_destroy();
    header("Location: ../View/site.php ");
}