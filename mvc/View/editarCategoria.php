<style>
    /* Centralização dentro do dashboard */


/* container principal */
.sessao>h2 {
    text-align: center;
    margin-top: 40px;
    color: #333;
}

/* formulário */
.sessao>form {
    width: 350px;
    margin: 30px auto;
    padding: 30px 25px;
    background: #ffffff;
    border-radius: 12px;
    box-shadow: 0 8px 20px rgba(0,0,0,0.08);
    animation: fadeIn 0.3s ease-in-out;
}

/* label */
.sessao>form>label {
    display: block;
    font-weight: 600;
    margin-bottom: 6px;
    color: #555;
}

/* input */
.sessao>form>input[type="text"] {
    width: 100%;
    padding: 10px 12px;
    border-radius: 8px;
    border: 1px solid #ddd;
    margin-bottom: 15px;
    transition: 0.2s;
}

/* foco no input */
.sessao>form>input[type="text"]:focus {
    border-color: #4c90af;
    box-shadow: 0 0 5px rgba(76, 122, 175, 0.3);
    outline: none;
}

/* botão */
.sessao>form>button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: linear-gradient(135deg, #4c82af, #436ba0);
    color: white;
    font-weight: bold;
    cursor: pointer;
    transition: 0.3s;
}

/* hover botão */
.sessao>form>button:hover {
    transform: translateY(-2px);
    box-shadow: 0 5px 12px rgba(0,0,0,0.15);
}

/* animação */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(10px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}
</style>

    <?php
require_once "../bd/conexao.php";
require_once "../Model/categoriaServico.php";
require_once "../Model/categoria.php";

$conexao = new Conexao();

$categoria = new Categoria();
$categoria->__set("id", $_GET['id']);

$categoriaServico = new CategoriaServico($conexao, $categoria);
$dados = $categoriaServico->buscarId();
?>
<div class="sessao">
<h2>Editar Categoria</h2>

<form method="POST" action="../Controller/categoriaController.php?acao=editarCategoria&id=<?= $dados->id ?>">
    
    <label>Nome:</label>
    <input type="text" name="nome" value="<?= $dados->nome ?>" required>

    <br><br>

    <button type="submit">Atualizar</button>

</form>
</div>