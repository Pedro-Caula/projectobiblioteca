<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html lang="pt">
<head>

<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1">

<title>Dashboard | Malamba Tech</title>

<link rel="stylesheet" href="dashboard.css">

<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">

  <?php
  

include_once __DIR__ . "/../bd/conexao.php";
#SIDEBAR
include_once __DIR__ . "/componentes/lateral.php";
# MAIN 
include_once __DIR__ . "/componentes/topo.php";


if (isset($_GET['acao'])) {
    $acao = $_GET['acao'];
    if ($acao == "bemvindo") {
       # CARDS 
include_once __DIR__ . "/componentes/cartoes.php";

# GRÁFICOS 
/*include_once __DIR__ . "/componentes/estatistica.php";*/
    }

        #Users
    elseif ($acao == "listarLivros") {
       require_once __DIR__ . '/livroconteudo.php';
    }
    elseif ($acao == "cadastrarLivros") {
       require_once __DIR__ . '/cadastrar_livros.php';
    }

elseif ($acao == "editarLivro") {

        require_once __DIR__ . '/editarLivro.php';
    }
    elseif ($acao == "editarCategoria") {
    require_once __DIR__ . '/editarCategoria.php';
}

}


?>