<?php
/*echo "<pre>";
print_r($_POST);
echo "</pre>";
exit;*/

require_once "../bd/conexao.php";
require_once "../Model/livro.php";
require_once "../Model/livroServico.php";

$acao = $_POST['acao'] ?? $_GET['acao'] ?? '';

$conexao = new Conexao();
$livro = new Livro();

// ================= CADASTRAR =================
if ($acao == 'cadastrar') {

    $livro->__set("categoria", $_POST['categoria']);
    $livro->__set("titulo", $_POST['titulo']);
    $livro->__set("autor", $_POST['autor']);
    $livro->__set("quantidade", $_POST['quantidade']);

    $pasta = "../View/uploads/";
    if (!is_dir($pasta)) {
        mkdir($pasta, 0777, true);
    }

    // IMAGEM
    $imagem = "";
    if (!empty($_FILES['imagem']['name'])) {
        $imagem = time() . "_" . $_FILES['imagem']['name'];
        move_uploaded_file($_FILES['imagem']['tmp_name'], $pasta . $imagem);
    }

    // PDF
    $pdf = "";
    if (!empty($_FILES['pdf']['name'])) {
        $pdf = time() . "_" . $_FILES['pdf']['name'];
        move_uploaded_file($_FILES['pdf']['tmp_name'], $pasta . $pdf);
    }

    $livro->__set("imagem", $imagem);
    $livro->__set("pdf", $pdf);

    $livroServico = new LivroServico($conexao, $livro);
    $livroServico->cadastrar();

  header("location:../View/dashboardAdmin.php?acao=listarLivros");
    exit;
}

// ================= LISTAR =================
elseif ($acao == "listarLivro") {

    $livroServico = new LivroServico($conexao, $livro);
    $livros = $livroServico->listarLivro();
}

// ================= REMOVER =================
 elseif ($acao == "removerLivro" && isset($_GET['id'])) {
        $conexao = new Conexao();

         $livro = new Livro();
        $livro->__set("id", $_GET['id']);
        $livroServico = new LivroServico($conexao, $livro);

        $livroServico->removerLivro();

         header("Location: ../View/dashboardAdmin.php?acao=listarLivros");
    exit;
        
}
  elseif ($acao == "editarLivro") {

    $livro->__set("id", $_GET['id']);
    $livro->__set("categoria", $_POST['categoria']);
    $livro->__set("titulo", $_POST['titulo']);
    $livro->__set("autor", $_POST['autor']);
    $livro->__set("quantidade", $_POST['quantidade']);

    $pasta = "../View/uploads/";

    // IMAGEM
    $imagem = $_POST['imagem_atual'];
    if (!empty($_FILES['imagem']['name'])) {
        $imagem = time() . "_" . $_FILES['imagem']['name'];
        move_uploaded_file($_FILES['imagem']['tmp_name'], $pasta . $imagem);
    }

    // PDF
    $pdf = $_POST['pdf_atual'];
    if (!empty($_FILES['pdf']['name'])) {
        $pdf = time() . "_" . $_FILES['pdf']['name'];
        move_uploaded_file($_FILES['pdf']['tmp_name'], $pasta . $pdf);
    }

    $livro->__set("imagem", $imagem);
    $livro->__set("pdf", $pdf);

    $livroServico = new LivroServico($conexao, $livro);
    $livroServico->editar();

    header("location:../View/dashboardAdmin.php?acao=listarLivros");
    exit;
}

elseif($acao == "totalLivros"){
    
    $servico = new LivroServico($conexao,$livro);
    $totalLivros = $servico->totalLivros();

}