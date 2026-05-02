<style>


/* CONTAINER */
.editarLivro {
    max-width: 500px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* TÍTULO */
.editarLivro>h2 {
    text-align: center;
    color: #1565c0;
    margin-bottom: 20px;
}

/* LABEL */
.editarLivro>form>label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
    color: #333;
}

/* INPUTS */
.editarLivro>form>input {
    width: 100%;
    padding: 5px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
    outline: none;
    transition: 0.3s;
}
.editarLivro>form>select {
    width: 100%;
    padding: 5px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
    outline: none;
    transition: 0.3s;
}

/* FOCUS */
.editarLivro>form>input:focus, select:focus {
    border-color: #1565c0;
    box-shadow: 0 0 5px rgba(21, 101, 192, 0.3);
}

/* BOTÃO */
.editarLivro>form>button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background: #1565c0;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.editarLivro>form>button:hover {
    background: #0d47a1;
    transform: scale(1.02);
}
</style>
<?php
require_once "../bd/conexao.php";
require_once "../Model/livro.php";
require_once "../Model/livroServico.php";
require_once "../Model/categoria.php";
require_once "../Model/categoriaServico.php";

$conexao = new Conexao();

// ================= LIVRO =================
$livro = new Livro();
$livro->__set("id", $_GET['id']);

$livroServico = new LivroServico($conexao, $livro);
$dados = $livroServico->buscarPorId();

// ================= CATEGORIA =================
$categoria = new Categoria();
$categoriaServico = new CategoriaServico($conexao, $categoria);
$categorias = $categoriaServico->listarCategoria();
?>
<div class="editarLivro">
<h2>Editar Livro</h2>

<form method="POST" enctype="multipart/form-data"
action="../Controller/livroController.php?acao=editarLivro&id=<?= $dados->id ?>">

<label>Categoria:</label>
<select name="categoria" required>
    <?php foreach($categorias as $cat) { ?>
        <option value="<?= $cat->id ?>"
            <?= ($cat->id == $dados->categoria) ? 'selected' : '' ?>>
            <?= $cat->nome ?>
        </option>
    <?php } ?>
</select>

<input type="hidden" name="imagem_atual" value="<?= $dados->imagem ?>">
<input type="hidden" name="pdf_atual" value="<?= $dados->pdf ?>">

<label>Título:</label>
<input type="text" name="titulo" value="<?= $dados->titulo ?>">

<label>Autor:</label>
<input type="text" name="autor" value="<?= $dados->autor ?>">

<label>Quantidade:</label>
<input type="number" name="quantidade" value="<?= $dados->quantidade ?>">

<label>Imagem:</label>
<input type="file" name="imagem">

<label>PDF:</label>
<input type="file" name="pdf">

<button type="submit">Atualizar</button>
</form>

</div>