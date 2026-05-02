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
require_once "../Model/administrador.php";
require_once "../Model/AdministradorServico.php";

$conexao = new Conexao();

// ================= LIVRO =================
$administrador = new Administrador();
$administrador->__set("id", $_GET['id']);

$administradorServico = new AdministradorServico($conexao, $administrador);
$dados = $administradorServico->buscarPorId();

?>
<div class="editarLivro">
<h2>Editar Administrador</h2>

<form method="POST" enctype="multipart/form-data"
action="../Controller/AdministradorController.php?acao=editarAdministrador&id=<?= $dados->id ?>">

<input type="hidden" name="imagem_atual" value="<?= $dados->imagem ?>">

<label>Nome:</label>
<input type="text" name="nome" value="<?= $dados->nome ?>">

<label>Email:</label>
<input type="text" name="email" value="<?= $dados->email ?>">

<label>Senha:</label>
<input type="password" name="senha" placeholder="Nova senha (opcional)">

<label>Imagem Atual:</label><br>
<img src="../uploads/<?= $dados->imagem ?>" width="100" style="margin-bottom:10px;">

<label>Imagem:</label>
<input type="file" name="imagem">

<button type="submit">Atualizar</button>
</form>

</div>