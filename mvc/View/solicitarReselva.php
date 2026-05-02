<?php
session_start();
$_GET['acao'] = "listarLivro";
include_once "../Controller/livroController.php";
?>

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Solicitar Empréstimo</title>

<style>

body {
    height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center;
}

.container {
    background: #fff;
    padding: 30px;
    border-radius: 15px;
    width: 100%;
    max-width: 420px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    animation: fadeIn 0.6s ease-in-out;
}

h2 {
    text-align: center;
    margin-bottom: 20px;
    color: #1a237e;
}

label {
    font-weight: bold;
    color: #444;
}

select, input {
    width: 100%;
    padding: 10px;
    margin-top: 6px;
    margin-bottom: 15px;
    border-radius: 8px;
    border: 1px solid #ccc;
    transition: 0.3s;
}

select:focus, input:focus {
    border-color: #3949ab;
    outline: none;
    box-shadow: 0 0 5px rgba(57,73,171,0.5);
}

button {
    width: 100%;
    padding: 12px;
    border: none;
    border-radius: 8px;
    background: #3949ab;
    color: white;
    font-size: 16px;
    cursor: pointer;
    transition: 0.3s;
}

button:hover {
    background: #1a237e;
    transform: scale(1.03);
}

/* mensagem */
.mensagem {
    margin-top: 15px;
    text-align: center;
    font-weight: bold;
    display: none;
}

.sucesso {
    color: #2196f3; /* azul */
}

.erro {
    color: #f44336; /* vermelho */
}
.container{
    
   display: flex;
   flex-direction: column;
  
}

.container>a{
    
    text-decoration: none;
    padding: 12px;
    border: none;
    margin: 0 auto;
  
}

/* animação */
@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px);}
    to { opacity: 1; transform: translateY(0);}
}

/* responsivo */
@media(max-width:500px){
    .container {
        padding: 20px;
    }
}
</style>
</head>

<body>

<div class="container">
    <h2>📚 Solicitar Reselvas</h2>

    <form method="POST" action="../Controller/ReselvaController.php" id="formEmprestimo">

        <input type="hidden" name="acao" value="solicitar">

        <label>Livro:</label>
        <select name="livro" required>
            <option value="">Selecione um livro</option>
             <?php $livros = $livros ?? [];  ?>
            <?php foreach($livros as $l){ ?>
                <option value="<?= $l->id ?>"><?= $l->titulo ?></option>
            <?php } ?>
        </select>

        <label>Data de Reselva:</label>
        <input type="date" name="data_r" id="data_r" required>

        <button type="submit">Solicitar</button>

        <div class="mensagem" id="mensagem"></div>

    </form>
    <a href="../View/dashboard.php">Voltar</a>
</div>


</body>
</html>