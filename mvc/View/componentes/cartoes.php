<?php

if(!isset($_SESSION['administrador'])){
    header("Location: loginAdmin.php");
    exit;
}

$totalEmprestimos = 0; 

$_GET['acao'] = "totalEmprestimos";
require "../Controller/EmprestimoController.php";

$totalUsuarios = 0; 

$_GET['acao'] = "totalUsuarios";
require "../Controller/UsuarioController.php";

$totalLivros = 0; 

$_GET['acao'] = "totalLivros";
require "../Controller/LivroController.php";

$totalReselvas = 0; 

$_GET['acao'] = "totalReselvas";
require "../Controller/ReselvaController.php";
?>

<div class="card--container">
    <h3 class="main--title">Today's data</h3>
    <div class="card--wrapper">
        <div class="payment--card cartoes">
              <div class="itens-topo">
                    <div class="estatistica">
                        <span class="numero contador"><?= $totalEmprestimos ?? 0 ?>
</span>
                        <p>Empréstimos</p>
                    </div>
                    <img src="" alt="erro!">
              </div>
              <div class="itens-rodape">
                    <div class="rodape">
                    <span class="ver">Ver todos</span>
                    <img src="" alt="erro!">
                    </div>
              </div>
        </div>
        <div class="payment--card cartoes">
              <div class="itens-topo">
                    <div class="estatistica">
                       <span class="numero contador"><?= $totalUsuarios ?? 0 ?>
                       </span>
                        <p>Usuários cadastrados</p>
                    </div>
                    <img src="" alt="erro!">
              </div>
              <div class="itens-rodape">
                    <div class="rodape">
                    <span class="ver">Ver todos</span>
                    <img src="" alt="erro!">
                    </div>
              </div>
        </div>
        <div class="payment--card cartoes">
              <div class="itens-topo">
                    <div class="estatistica">
                        <span class="numero contador"><?= $totalLivros ?? 0 ?>
                       </span>
                        <p>Livros</p>
                    </div>
                    <img src="" alt="erro!">
              </div>
              <div class="itens-rodape">
                    <div class="rodape">
                    <span class="ver">Ver todos</span>
                    <img src="" alt="erro!">
                    </div>
              </div>
        </div>
        <div class="payment--card cartoes">
              <div class="itens-topo">
                    <div class="estatistica">
                        <span class="numero contador"><?= $totalReselvas ?? 0 ?>
                       </span>
                        <p>Reservas</p>
                    </div>
                    <img src="" alt="erro!">
              </div>
              <div class="itens-rodape">
                    <div class="rodape">
                    <span class="ver">Ver todos</span>
                    <img src="" alt="erro!">
                    </div>
              </div>
        </div>
    </div>
</div>