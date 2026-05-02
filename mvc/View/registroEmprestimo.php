<?php
require_once '../bd/conexao.php';

$usuarios = $pdo->query("SELECT * FROM usuarios ORDER BY nome ASC")->fetchAll();
$livros = $pdo->query("SELECT * FROM livros ORDER BY titulo ASC")->fetchAll();
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Novo Empréstimo</title>

<style>

body{
    font-family: Arial, Helvetica, sans-serif;
   background:#f4f6f9;
    display:flex;
    justify-content:center;
    align-items:center;
    height:100vh;
}

/* Card */
.container{
    background:white;
    padding:30px;
    border-radius:12px;
    width:420px;
    box-shadow:0 10px 25px rgba(0,0,0,0.2);
    animation:fadeIn 0.6s ease;
}

@keyframes fadeIn{
    from{opacity:0; transform:translateY(20px);}
    to{opacity:1; transform:translateY(0);}
}

/* Título */
h2{
    text-align:center;
    margin-bottom:20px;
}

/* Labels */
label{
    font-weight:bold;
    margin-top:12px;
    display:block;
}

/* Inputs */
select, input{
    width:100%;
    padding:10px;
    margin-top:5px;
    border:1px solid #ccc;
    border-radius:6px;
    transition:0.3s;
}

/* Focus */
select:focus, input:focus{
    border-color:#667eea;
    box-shadow:0 0 5px rgba(102,126,234,0.5);
}

/* Botão */
button{
    width:100%;
    margin-top:20px;
    padding:12px;
    background:#28a745;
    color:white;
    border:none;
    border-radius:6px;
    font-size:16px;
    cursor:pointer;
    transition:0.3s;
}

button:hover{
    background:#218838;
}

/* Voltar */
.voltar{
    display:block;
    text-align:center;
    margin-top:15px;
    text-decoration:none;
    color:#333;
}

/* Mensagem */
.msg{
    text-align:center;
    margin-top:10px;
    font-size:14px;
}

.erro{
    color:red;
}

.sucesso{
    color:green;
}

</style>

<script>

// Validação de datas
function validarFormulario() {
    let de = document.querySelector("[name='data_emprestimo']").value;
    let dd = document.querySelector("[name='data_devolucao']").value;

    if(dd < de){
        alert("A data de devolução não pode ser menor que a de empréstimo!");
        return false;
    }
    return true;
}

</script>

</head>

<body>

<div class="container">

<h2>📚 Novo Empréstimo</h2>

<form method="POST" action="../Controller/EmprestimoController.php" onsubmit="return validarFormulario()">

<input type="hidden" name="acao" value="registrar">

<label>Usuário</label>
<select name="id_usuario" required>
<option value="">Selecione um usuário</option>
<?php foreach($usuarios as $u): ?>
<option value="<?= $u['id'] ?>"><?= htmlspecialchars($u['nome']) ?></option>
<?php endforeach; ?>
</select>

<label>Livro</label>
<select name="id_livro" required>
<option value="">Selecione um livro</option>
<?php foreach($livros as $l): ?>
<option value="<?= $l['id'] ?>"><?= htmlspecialchars($l['titulo']) ?></option>
<?php endforeach; ?>
</select>

<label>Data de Empréstimo</label>
<input type="date" name="data_emprestimo" required>

<label>Data de Devolução</label>
<input type="date" name="data_devolucao" required>

<button type="submit">📥 Registrar Empréstimo</button>

</form>

<a href="emprestimos.php" class="voltar">⬅ Voltar</a>

</div>

</body>
</html>