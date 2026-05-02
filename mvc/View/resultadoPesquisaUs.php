<style>


h2 {
    margin-bottom: 15px;
}

.section {
    margin-bottom: 30px;
}

.section h3 {
    margin-bottom: 10px;
    border-left: 5px solid #4CAF50;
    padding-left: 10px;
}

/* GRID */
.grid {
    display: flex;
    flex-wrap: wrap;
    gap: 15px;
}

/* CARD */
.card {
    background: #fff;
    border-radius: 10px;
    padding: 10px;
    width: 200px;
    box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    transition: 0.3s;
}

.card:hover {
    transform: translateY(-5px);
}

/* IMAGEM */
.card img {
    width: 100%;
    height: 150px;
    object-fit: cover;
    border-radius: 8px;
}

/* TEXTO */
.card p {
    margin: 5px 0;
    font-size: 14px;
}

/* LISTA SIMPLES */
.list {
    background: #fff;
    padding: 10px;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
}

.list p {
    padding: 5px 0;
    border-bottom: 1px solid #eee;
}

.list p:last-child {
    border-bottom: none;
}
.centro{
    padding-top: 10px;
    width: 50%;
    margin: 0 auto;
}
* { margin:0; padding:0; box-sizing:border-box; font-family: Arial, sans-serif; }
/* ---------------- HEADER ---------------- */
.header {
    display:flex; justify-content:space-between; align-items:center;
    padding:15px 30px; background:#1a237e; color:#fff; flex-wrap:wrap; position:relative;
    background-image: calc();
}
.logo { font-size:28px; font-weight:bold; }
.navbar ul { display:flex; list-style:none; gap:20px; flex-wrap:wrap; }
.navbar ul li { position:relative; }
.navbar a { color:#fff; text-decoration:none; padding:8px 12px; display:block; }
.navbar .dropdown-content { display:none; position:absolute; top:35px; left:0; background:#283593; min-width:150px; border-radius:6px; }
.navbar .dropdown:hover .dropdown-content { display:block; }
.navbar .dropdown-content a { padding:10px; color:#fff; }
.right-area { display:flex; gap:10px; align-items:center; flex-wrap:wrap; }
.right-area input, .right-area select, .right-area button { padding:8px; border-radius:6px; border:none; }

/* Hamburger */
.hamburger { display:none; font-size:28px; cursor:pointer; }

</style>

<body>
   
     <?php
$img = !empty($_SESSION['usuario']['imagem']) 
    ? "../uploads/" . $_SESSION['usuario']['imagem'] 
    : "../uploads/default.png";
?>

<header class="header">
    <div class="logo">LIBRARY</div>
    <div class="hamburger" id="hamburger">&#9776;</div>
    <nav class="navbar" id="navbar">
        <ul>
            <li><a href="../View/dashboard.php">Home</a></li>
            <li class="dropdown">
                <a href="#">Explorar ▾</a>
                <div class="dropdown-content">
                    <a href="../View/dashboard.php">Serviço Empréstimo</a>
                    <a href="../View/solicitarReselva.php">Solicitar Reselvas</a>
                </div>
            </li>
            <li><a href="../View/dashboard.php">Livros</a></li>
        </ul>
    </nav>

    <div class="right-area">
          <form action="../Controller/PesquisaControllerUs.php" method="GET">

    <input type="hidden" name="acao" value="pesquisar">

    <input 
        type="text" 
        name="busca" 
        placeholder="Pesquisar livro, usuário..."
        value="<?php echo $_GET['busca'] ?? ''; ?>"
    >

    <select name="tipo">
        <option value="todos">Todos</option>
    </select>

    <input type="submit" value="Pesquisar">

</form>
         <nav class="navbar" id="navbar">
        <ul>
            <li class="dropdown">
                <a href="../View/dashboard.php">Configurações ▾</a>
                
            </li>
        </ul>
    </nav>
       
    </div>
</header>
<div class="centro">
<!-- LIVROS -->
<?php if (!empty($resultados['livros'])) { ?>
<div class="section">
    <h3>📚 Livros</h3>
    <div class="grid">

    <?php foreach ($resultados['livros'] as $livro) { ?>
        <div class="card">
            <img src="../View/uploads/<?php echo $livro->imagem; ?>">

            <p><strong><?php echo $livro->titulo; ?></strong></p>
            <p><?php echo $livro->autor; ?></p>
            <p style="color:gray;"><?php echo $livro->nome_categoria; ?></p>
        </div>
    <?php } ?>

    </div>
</div>
<?php } ?>


<!-- USUÁRIOS -->
<?php if (!empty($resultados['usuarios'])) { ?>
<div class="section">
    <h3>👤 Usuários</h3>
    <div class="list">
        <?php foreach ($resultados['usuarios'] as $user) { ?>
            <p><?php echo $user->nome; ?> - <?php echo $user->email; ?></p>
        <?php } ?>
    </div>
</div>
<?php } ?>


<!-- CATEGORIAS -->
<?php if (!empty($resultados['categorias'])) { ?>
<div class="section">
    <h3>🏷️ Categorias</h3>
    <div class="list">
        <?php foreach ($resultados['categorias'] as $c) { ?>
            <p><?php echo $c->nome; ?></p>
        <?php } ?>
    </div>
</div>
<?php } ?>


<!-- EMPRÉSTIMOS -->
<?php if (!empty($resultados['emprestimos'])) { ?>
<div class="section">
    <h3>📖 Empréstimos</h3>
    <div class="list">
        <?php foreach ($resultados['emprestimos'] as $e) { ?>
            <p>
                <strong><?php echo $e->usuario; ?></strong> pegou 
                "<?php echo $e->livro; ?>"
            </p>
        <?php } ?>
    </div>
</div>
<?php } ?>


<!-- RESERVAS -->
<?php if (!empty($resultados['reselvas'])) { ?>
<div class="section">
    <h3>📌 Reselvas</h3>
    <div class="list">
        <?php foreach ($resultados['reselvas'] as $r) { ?>
            <p>
                <strong><?php echo $r->usuario; ?></strong> reservou 
                "<?php echo $r->livro; ?>"
            </p>
        <?php } ?>
    </div>
</div>
<?php } ?>


<!-- SEM RESULTADO -->
<?php if (empty($resultados)) { ?>
    <p>Nenhum resultado encontrado.</p>
<?php } ?>
   </div>