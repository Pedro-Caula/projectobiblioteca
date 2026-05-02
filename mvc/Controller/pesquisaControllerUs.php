<?php
require_once "../bd/conexao.php";
require_once "../Model/livro.php";
require_once "../Model/livroServico.php";

require_once "../Model/usuario.php";
require_once "../Model/usuarioServico.php";

require_once "../Model/categoria.php";
require_once "../Model/categoriaServico.php";

require_once "../Model/emprestimo.php";
require_once "../Model/EmprestimoServico.php";

require_once "../Model/reselva.php";
require_once "../Model/reselvaServico.php";

$conexao = new Conexao();

$busca = $_GET['busca'] ?? '';
$tipo = $_GET['tipo'] ?? 'todos';

$resultados = [];

if (!empty($busca)) {

    // ================= LIVROS =================
    if ($tipo == 'livro' || $tipo == 'todos') {

        $livro = new Livro();
        $livro->__set("titulo", $busca);

        $livroServico = new LivroServico($conexao, $livro);
        $livros = $livroServico->pesquisarLivro();

        $resultados['livros'] = $livros;
    }

    // ================= USUÁRIOS =================
    if ($tipo == 'usuario' || $tipo == 'todos') {

        $usuario = new Usuario();
        $usuario->__set("nome", $busca);

        $usuarioServico = new UsuarioServico($conexao, $usuario);
        $usuarios = $usuarioServico->pesquisarUsuario();

        $resultados['usuarios'] = $usuarios;
    }

    // ================= CATEGORIAS =================
if ($tipo == 'categoria' || $tipo == 'todos') {

    $categoria = new Categoria();
    $categoria->__set("nome", $busca);

    $categoriaServico = new CategoriaServico($conexao, $categoria);
    $categorias = $categoriaServico->pesquisarCategoria();

    $resultados['categorias'] = $categorias;
}

// ================= EMPRÉSTIMOS =================
if ($tipo == 'emprestimo' || $tipo == 'todos') {

    $emprestimo = new Emprestimo();
    $emprestimo->__set("busca", $busca);

    $emprestimoServico = new EmprestimoServico($conexao, $emprestimo);
    $emprestimos = $emprestimoServico->pesquisarEmprestimo();

    $resultados['emprestimos'] = $emprestimos;
}

// ================= RESERVAS =================
if ($tipo == 'reselva' || $tipo == 'todos') {

    $reselva = new Reselva();
    $reselva->__set("busca", $busca);

    $reselvaServico = new ReselvaServico($conexao, $reselva);
    $reselvas = $reselvaServico->pesquisarReselva();

    $resultados['reselvas'] = $reselvas;
}
}

// redireciona para página de resultado
require "../View/resultadoPesquisaUs.php";
