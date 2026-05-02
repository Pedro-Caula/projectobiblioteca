

<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<title>Biblioteca Moderna</title>
<link rel="stylesheet" href="../../assets/Css/service.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
<style>
    /*pesquisa */
    

.mensagem-fixa{
position:fixed;
bottom:25px;
right:25px;
z-index:999;
}

.icone-mensagem{
display:flex;
align-items:center;
justify-content:center;
width:60px;
height:60px;
background:#1e88e5;
color:white;
font-size:30px;
border-radius:50%;
box-shadow:0 6px 20px rgba(0,0,0,0.3);
cursor:pointer;
transition:0.3s;
}

.icone-mensagem:hover{
background:#1565c0;
transform:scale(1.1);
}




/* Reset */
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

/* ---------------- HERO ---------------- */
.hero { background: url('../../assets/imagens/images\ \(3\).jpeg') no-repeat center center/cover; color:#fff; text-align:center; padding:100px 20px; }
.hero h1 { font-size:48px; margin-bottom:10px; }
.hero h2 { font-size:28px; margin-bottom:20px; }
.hero p { font-size:18px; margin-bottom:20px; }
.btn-hero { background:#3949ab; padding:12px 25px; border-radius:8px; text-decoration:none; color:#fff; }

/* ---------------- CATEGORIAS ---------------- */
.categorias { padding:50px 20px; background:#e8eaf6; }
.section-title { text-align:center; font-size:32px; color:#1a237e; margin-bottom:40px; }
.categoria-grid { display:grid; grid-template-columns:repeat(4,1fr); gap:20px; }
.categoria-card { background:#fff; border-radius:12px; overflow:hidden; box-shadow:0 4px 12px rgba(0,0,0,0.1); text-align:center; transition:transform 0.3s; }
.categoria-card:hover { transform:translateY(-5px); }
.categoria-card img { width:100%; height:200px; object-fit:cover; }
.card-info h3 { margin:10px 0; color:#1a237e; }
.card-info .price { color:#3949ab; font-weight:bold; }
.card-info button { background:#3949ab; color:#fff; padding:10px 20px; border:none; border-radius:8px; margin-top:10px; cursor:pointer; transition:background 0.3s; }
.card-info button:hover { background:#1a237e; }

/* ---------------- SERVIÇOS ---------------- */
.servicos { padding:50px 20px; background:#1a237e; color:#fff; }
.servicos .cards { display:grid; grid-template-columns:repeat(3,1fr); gap:30px; }
.servicos .card { background:#3949ab; padding:30px; border-radius:12px; text-align:center; transition:transform 0.3s; }
.servicos .card:hover { transform:translateY(-5px); background:#283593; }
.servicos .card h3 { margin-bottom:15px; font-size:24px; }
.servicos .card p { font-size:16px; line-height:1.6; }

/* ---------------- BLOG ---------------- */
.blog { padding:50px 20px; background:#e8eaf6; }
.blog .cards { display:grid; grid-template-columns:repeat(3,1fr); gap:20px; }
.blog .card { background:#fff; padding:20px; border-radius:12px; box-shadow:0 4px 12px rgba(0,0,0,0.1); }
.blog .card h3 { color:#1a237e; margin-bottom:10px; }
.blog .card p { margin-bottom:10px; color:#333; }
.blog .card a { color:#3949ab; text-decoration:none; font-weight:bold; }

/* ---------------- RODAPÉ ---------------- */
footer { background:#1a237e; color:#fff; text-align:center; padding:30px 20px; }
footer a { color:#fff; text-decoration:none; margin:0 10px; transition:color 0.3s; }
footer a:hover { color:#3949ab; }

/* ---------------- RESPONSIVIDADE ---------------- */
@media(max-width:1200px){.categoria-grid{grid-template-columns:repeat(3,1fr);}.servicos .cards,.blog .cards{grid-template-columns:repeat(2,1fr);}}
@media(max-width:768px){
    .navbar{display:none;width:100%;background:#1a237e;flex-direction:column;}
    .navbar ul{flex-direction:column;}
    .navbar .dropdown-content{position:relative;top:0;left:0;}
    .hamburger{display:block;color:#fff;}
    .right-area{width:100%; flex-direction:column; gap:5px;}
    .categoria-grid,.servicos .cards,.blog .cards{grid-template-columns:1fr;}
    .hero h1{font-size:36px;}.hero h2{font-size:22px;}.hero p{font-size:14px;}
}
@media(max-width:480px){
    .right-area input,.right-area select,.right-area button{width:100%; margin-bottom:5px;}
    .hero{padding:60px 10px;}.hero h1{font-size:28px;}.hero h2{font-size:18px;}.hero p{font-size:12px;}
}
</style>
</head>
<body>

<header class="header">
    <div class="logo">LIBRARY</div>
    <div class="hamburger" id="hamburger">&#9776;</div>
    <nav class="navbar" id="navbar">
        <ul>
            <li><a href="site.php">Home</a></li>
            <li class="dropdown">
                <a href="#">Explorar ▾</a>
                <div class="dropdown-content">
                    <a href="cadastrar_usuario.php">Serviço Empréstimo</a>
                    <a href="cadastrar_usuario.php">Listar Livros</a>
                    <a href="">Em curso</a>
                </div>
            </li>
            <li><a href="cadastrar_usuario.php">Livros</a></li>
        </ul>
    </nav>

    <div class="right-area">
       <form method="GET" action="cadastrar_usuario.php" class="barra-pesquisa">
           <input type="search" placeholder="Pesquisar livros, usuários ou imagens..." required>
            <select name="tipo">
               <option value="todos">Todos</option>
            <option value="livro">Livros</option>
            <option value="usuario">Usuários</option>
            <option value="imagem">Imagens</option>
            </select>
            <button type="submit">🔍</button>
        </form>
        <a href="login.php"><button class="btn-login">Entrar</button></a>
        <a href="cadastrar_usuario.php"><button class="btn-register">Criar Conta</button></a>
        <a href="loginAdmin.php"><button class="btn-register">Admin</button></a>
    </div>
</header>

<section class="hero">
    <div class="hero-content">
        <h1>BIBLIOTECA LIBRARY</h1>
        <h2>SUA ESCOLA COMBINA COM O FUTURO</h2>
        <p>Conheça o ecossistema integrado que transforma a gestão de bilioteca em todos os níveis.</p>
        <a href="cadastrar_usuario.php" class="btn-hero">Ler mais</a>
    </div>
</section>

<section class="categorias">
    <h2 class="section-title">Categorias de Livros</h2>
    <div class="categoria-grid">
        <div class="categoria-card">
            <img src="../Css/image/10-maneiras-para-ganhar-dinheiro-na-internet-estrategias-e-pdf-B0DC11VT2F.webp" alt="Romance">
            <div class="card-info"><h3>Romance</h3><button>Ver livros</button></div>
        </div>
        <div class="categoria-card">
            <img src="../Css/image/-35-kg-42-km-fabiano-bianchi-pdf-B01M0OULL1.webp" alt="Tecnologia">
            <div class="card-info"><h3>Tecnologia</h3><button>Ver livros</button></div>
        </div>
        <div class="categoria-card">
            <img src="../Css/image/a-merce-do-destino-pdf-B0DMWPMRB6.webp" alt="Educação">
            <div class="card-info"><h3>Educação</h3><button>Ver livros</button></div>
        </div>
        <div class="categoria-card">
            <img src="../Css/image/gsb-read-books.png" alt="História">
            <div class="card-info"><h3>História</h3><button>Ver livros</button></div>
        </div>
    </div>
</section>
<section>
    <h1 style="text-align: center; color:#283593 ">Outros livros</h1>
                <div class="section-corpo" id="section">
                    <div class="box">
                        <div class="content content-default" id="content-default">  
                            <img src="imagem/desemvolvimento.jpg" alt="">
                            <div class="info">
                                <h3>Desemvolvimento <br> de páginas <br>web</h3><br>
                                <a href="cadastrar_usuario.php"> <strong>Ver mais <i class="fa-solid fa-arrow-right"></i></strong></a>  
                            </div>
                        </div>
                        <div class="content content-hover">Verifica <br>agora as informações reais <br>
                            sobre O Livro <br> 
                            <a href="cadastrar_usuario.php"> <strong>Ver mais <i class="fa-solid fa-arrow-right"></i></strong></a>    
                        </div>
                   
                 
                </div>
            </section>
         
        </div><br><br><br>

<section class="servicos">
    <h2 class="section-title">Nossos Serviços</h2>
    <div class="cards">
        <div class="card"><h3>Empréstimo</h3><p>Controle total de empréstimos e devoluções, com alertas e histórico completo.</p></div>
        <div class="card"><h3>Reserva Online</h3><p>Reserve livros diretamente pelo sistema, sem filas e com confirmação imediata.</p></div>
        <div class="card"><h3>Gestão Escolar</h3><p>Administração completa da biblioteca, cadastro de alunos, professores e categorias de livros.</p></div>
    </div>
</section>

<section class="blog">
    <h2 class="section-title">Últimos Artigos</h2>
    <div class="cards">
        <div class="card"><h3>Como criar hábito de leitura</h3><p>Dicas práticas para melhorar seu desempenho.</p><a href="#">Ler artigo</a></div>
        <div class="card"><h3>Livros mais recomendados 2026</h3><p>Veja a lista dos livros mais lidos do ano.</p><a href="#">Ler artigo</a></div>
        <div class="card"><h3>Importância da biblioteca escolar</h3><p>Como a leitura impacta o futuro dos alunos.</p><a href="#">Ler artigo</a></div>
    </div>
</section>
     <div class="mensagem-fixa">
    <a href="cadastrar_usuario.php" title="Enviar Mensagem">
       <span class="icone-mensagem" >💬</span>
   </a>
</div>
<div id="Mensagem"></div>

<footer>
    <p>&copy; 2026 Biblioteca Library | <a href="#">Home</a> | <a href="#">Serviços</a> | <a href="#">Blog</a> | <a href="#">Contato</a></p>
</footer>

<script>
const hamburger = document.getElementById('hamburger');
const navbar = document.getElementById('navbar');
hamburger.addEventListener('click', ()=>{navbar.classList.toggle('active');});
</script>
</body>
</html>
