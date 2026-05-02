
<?php
session_start();

if(!isset($_SESSION['usuario'])){
    header("Location: login.php");
    exit;
}
?>
<?php
// Se quiser, inclua a conexão para uso futuro
include __DIR__ . '/../bd/conexao.php';
?>

<!DOCTYPE html>
<html lang="pt-br">
<head>
    <meta charset="UTF-8">
    <title>Empréstimos</title>
    <style>
        body { font-family: Arial, sans-serif; background-color: #f5f5f5; }
        .container { max-width: 600px; margin: 50px auto; padding: 20px; background: #fff; border-radius: 10px; text-align: center; box-shadow: 0 0 10px rgba(0,0,0,0.1); }
        h2 { margin-bottom: 30px; }
        a button { display: block; width: 80%; margin: 10px auto; padding: 10px; font-size: 16px; cursor: pointer; border: none; border-radius: 5px; background-color: #3498db; color: white; transition: 0.3s; }
        a button:hover { background-color: #2980b9; }
    </style>
</head>
<body>

<div class="container">
    <h2>Painel de Empréstimos</h2>

    <a href="listarEmprestimo.php"><button>Listar Empréstimos</button></a>
    <a href="registroEmprestimo.php"><button>Registrar Novo Empréstimo</button></a>
    <a href="emprestimos_atrasados.php"><button>Empréstimos Atrasados</button></a>
      <a href="dashboard.php"><button>Voltar</button></a>
</div>

</body>
</html>
