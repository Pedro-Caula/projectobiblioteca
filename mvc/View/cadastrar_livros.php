<?php
include "../Controller/LivroController.php";
?>

<?php
$_GET['acao'] = "listarCategoria";
include_once "../Controller/categoriaController.php";
?>
<style>


.cadastrar>form{
  margin: 0 auto;
background:#f5f5f5;
padding:20px;
border-radius:6px;
width:400px;
}

.cadastrar>form>input{
width:100%;
padding:8px;
margin-top:10px;
}

.cadastrar>form>button{
margin-top:15px;
padding:10px;
background:#1565c0;
color:white;
border:none;
cursor:pointer;
}
</style>


<?php
include "../Controller/livroController.php";

$_GET['acao'] = "listarCategoria";
include_once "../Controller/categoriaController.php";
?>
<div class="cadastrar">
  
<form method="POST" action="../Controller/livroController.php" enctype="multipart/form-data">

<input type="hidden" name="acao" value="cadastrar">

<select name="categoria" required>
<option value="">Selecione a categoria</option>
<?php
  $categorias = $categorias ?? []; 
foreach ($categorias as $categoria) { ?>
<option value="<?= $categoria->id ?>"><?= $categoria->nome ?></option>
<?php } ?>
</select>

<input type="text" name="titulo" placeholder="Título" required>
<input type="text" name="autor" placeholder="Autor" required>
<input type="number" name="quantidade" placeholder="Quantidade" required>

<label>Imagem</label>
<input type="file" name="imagem">

<label>Arquivo PDF</label>
<input type="file" name="pdf">

<button type="submit">Cadastrar</button>

</form>
</div>