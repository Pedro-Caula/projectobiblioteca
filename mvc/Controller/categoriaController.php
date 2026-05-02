<?php
include_once "../bd/conexao.php";
include_once "../Model/categoriaServico.php";
include_once "../Model/categoria.php";

$categorias = [];

if (isset($_GET['acao'])) {

    $acao = $_GET['acao'];

    if ($acao == "cadastrar") {

        $conexao = new Conexao();

        $categoria = new Categoria();
        $categoria->__set("nome", $_POST['nome']);

        $categoriaServico = new CategoriaServico($conexao, $categoria);
        $categoriaServico->cadastrar();

         header("location:../View/dashboardAdmin.php?acao=listarCategoria");
        exit;

    } elseif ($acao == "listarCategoria") {

        $conexao = new Conexao();

        $categoria = new Categoria();

        $categoriaServico = new CategoriaServico($conexao, $categoria);
        $categorias = $categoriaServico->listarCategoria();

    }   
    
     elseif ($acao == "editarCategoria") {
        $conexao = new Conexao();
        $categoria = new Categoria();
        $categoria->__set("id", $_GET['id']);
        $categoria->__set("nome", $_POST['nome']);

        $categoriaServico = new CategoriaServico($conexao, $categoria);
       $categoriaServico->editar();
       
      header("location:../View/dashboardAdmin.php?acao=listarCategoria");
        exit;
    }
    elseif ($acao == "removerCategoria") {

        $conexao = new Conexao();

        $categoria = new Categoria();
        $categoria->__set("id", $_GET['id']);

        $categoriaServico = new CategoriaServico($conexao, $categoria);
        $categoriaServico->remover();

        header("location:../View/dashboardAdmin.php?acao=listarCategoria");
         
        exit;
    }
}
?>


