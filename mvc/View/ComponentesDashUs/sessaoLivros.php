<style>

    /* GRID */
.categoria-grid{
    overflow-y: auto;
    height: 55vh;
    padding-top: 10px;
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
    gap: 20px;
}

/* CARD */
.card{
    background: #fff;
    border-radius: 12px;
    padding: 15px;
    text-align: center;
    box-shadow: 0 6px 15px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover{
    transform: translateY(-5px);
}

/* TITULOS */
.card-info h3{
    margin: 8px 0;
    font-size: 15px;
    color: #1a237e;
}

/* BOTÕES BASE */
.btn{
    display: inline-block;
    padding: 8px 14px;
    border-radius: 8px;
    text-decoration: none;
    font-size: 13px;
    border: none;
    cursor: pointer;
    transition: 0.3s;
    color: #fff;
}

/* PDF */
.btn-pdf{
    background: #3949ab;
}

.btn-pdf:hover{
    background: #1a237e;
}

/* EMPRESTAR */
.btn-emprestar{
    background: #2e7d32;
}

.btn-emprestar:hover{
    background: #1b5e20;
}

/* EMPRESTADO */
.btn-emprestado{
    background: #e53935;
    cursor: not-allowed;
}

/* JÁ TEM */
.btn-alerta{
    background: #fb8c00;
    cursor: not-allowed;
}

/* TEXTO SEM PDF */
.sem-pdf{
    display: inline-block;
    padding: 8px;
    background: #9e9e9e;
    color: #fff;
    border-radius: 8px;
    font-size: 12px;
}
</style>

 <section class='categorias' id="categorias">
     <h2 class='section-title'>Categorias de Livros</h2>
      <div class='categoria-grid'>
        
<?php $livros = $livros ?? [];  ?>
      <?php foreach($livros as $row) { 

$img = !empty($row->imagem) ? "uploads/".$row->imagem : "uploads/placeholder.png";
$pdf = !empty($row->pdf) ? "uploads/".$row->pdf : "";

?>

  
           <div class='card'>
              <div class='card-info'><h3><?= $row->nome_categoria ?></h3></div>
              <img src="<?= $img ?>"  width='100' height="100vh" alt='Não encontrado'>
              <div class='card-info'><h3><?= $row->titulo ?></h3></div>
               <div class='card-info'><h3><?= $row->autor ?></h3>
               <?php if(!empty($row->pdf)) { ?>
    <a href="<?= $pdf ?>" target="_blank" class="btn btn-pdf">📖 Ler livro</a>
<?php } else { ?>
    <span class="sem-pdf">Livro Físico</span>
<?php } ?>
            </div><br>
     
               <?php
require_once "../bd/conexao.php";
require_once "../Model/emprestimo.php";
require_once "../Model/EmprestimoServico.php";

$conexao = (new Conexao())->conectar();
$servico = new EmprestimoServico($conexao, new Emprestimo());
$emprestado = $servico->livroEmprestado($row->id);
?>

<?php
$usuario_id = $_SESSION['usuario']['id'];
$temEmprestimo = $servico->usuarioTemEmprestimoAtivo($usuario_id);
$emprestado = $servico->livroEmprestado($row->id);
?>

<?php if($emprestado){ ?>

    <button class="btn btn-emprestado" disabled>Emprestado</button>

<?php } elseif($temEmprestimo){ ?>

    <button class="btn btn-alerta" disabled>Já tem empréstimo</button>

<?php } else { ?>

    <form method="POST" action="../Controller/EmprestimoController.php">
        <input type="hidden" name="acao" value="solicitar">
        <input type="hidden" name="livro" value="<?= $row->id ?>">
        <input type="hidden" name="data_e" value="<?= date('Y-m-d') ?>">
        <input type="hidden" name="data_d" value="<?= date('Y-m-d', strtotime('+5 days')) ?>">

        <button type="submit" class="btn btn-emprestar">📚 Emprestar</button>
    </form>

<?php } ?>  </div>

<?php } ?>

  </div>
</div>