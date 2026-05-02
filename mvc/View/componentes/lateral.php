
<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
    <link rel="stylesheet" href="../../assets/css/dashboard.css">
    <link rel="stylesheet" href="../../assets/css/cartoes.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<?php $img = !empty($_SESSION['administrador']['imagem']) 
    ? "../uploads/" . $_SESSION['administrador']['imagem'] 
    : "../uploads/default.png"; ?>

<body>
    <div class="sidebar">
         <div class="logo"><img src="<?= $img ?>" alt="Foto do usuário" style="border-radius:50%;"><br> 
         <span>Administrador</span>
        <span><?= $_SESSION['administrador']['nome'] ?> 
    </span></div>
       <ul class="menu">

    <li class="active">
        <a href="dashboardAdmin.php?acao=bemvindo">
            <i class="fas fa-home"></i>
            <span>Início</span>
        </a>
    </li>

    <li>
        <a href="dashboardAdmin.php?acao=listarUsuario">
            <i class="fas fa-users"></i>
            <span>Usuários</span>
        </a>
    </li>

    <li>
        <a href="dashboardAdmin.php?acao=listarMensagem">
            <i class="fas fa-comments"></i>
            <span>Mensagens</span>
        </a>
    </li>

    <li>
        <a href="dashboardAdmin.php?acao=listarAdministrador">
            <i class="fas fa-user-tie"></i>
            <span>Bibliotecários</span>
        </a>
    </li>

    <li>
        <a href="dashboardAdmin.php?acao=listarCategoria">
            <i class="fas fa-tags"></i>
            <span>Categorias</span>
        </a>
    </li>

    <li>
        <a href="dashboardAdmin.php?acao=listarLivros">
            <i class="fas fa-book-open"></i>
            <span>Livros</span>
        </a>
    </li>

    <li>
        <a href="dashboardAdmin.php?acao=listarTodos">
            <i class="fas fa-handshake"></i>
            <span>Empréstimos</span>
        </a>
    </li>
     <li>
        <a href="dashboardAdmin.php?acao=listarReselva">
            <i class="fas fa-handshake"></i>
            <span>Reselvas</span>
        </a>
    </li>

    <li>
        <a href="../Controller/AdministradorController.php?acao=logout">
            <i class="fas fa-sign-out-alt"></i>
            <span>Terminar sessão</span>
        </a>
    </li>

</ul>
    </div>