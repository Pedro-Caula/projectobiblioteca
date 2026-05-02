<!DOCTYPE html>
<html lang="pt-br">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../assets/css/loginEstilo.css">
    <link rel="stylesheet" href="../../assets/css/cadastrar_usuario.css">
    <title>Tela de login</title>

    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: Arial, sans-serif;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 15px 30px;
            background: #1a237e;
            color: #fff;
            flex-wrap: wrap;
            position: relative;
        }

        .logo {
            font-size: 28px;
            font-weight: bold;
        }

        .navbar ul {
            display: flex;
            list-style: none;
            gap: 20px;
            flex-wrap: wrap;
        }

        .navbar ul li {
            position: relative;
        }

        .navbar a {
            color: #fff;
            text-decoration: none;
            padding: 8px 12px;
            display: block;
        }

        .navbar .dropdown-content {
            display: none;
            position: absolute;
            top: 35px;
            left: 0;
            background: #283593;
            min-width: 150px;
            border-radius: 6px;
        }

        .navbar .dropdown:hover .dropdown-content {
            display: block;
        }

        .navbar .dropdown-content a {
            padding: 10px;
            color: #fff;
        }

        .right-area {
            display: flex;
            gap: 10px;
            align-items: center;
            flex-wrap: wrap;
        }

        .right-area input,
        .right-area select,
        .right-area button {
            padding: 8px;
            border-radius: 6px;
            border: none;
        }

        /* Hamburger */
        .hamburger {
            display: none;
            font-size: 28px;
            cursor: pointer;
        }

        /* ---------------- HERO ---------------- */
        .hero {
            background: url('image/hero-bg.jpg') no-repeat center center/cover;
            color: #fff;
            text-align: center;
            padding: 100px 20px;
        }

        .hero h1 {
            font-size: 48px;
            margin-bottom: 10px;
        }

        .hero h2 {
            font-size: 28px;
            margin-bottom: 20px;
        }

        .hero p {
            font-size: 18px;
            margin-bottom: 20px;
        }

        .btn-hero {
            background: #3949ab;
            padding: 12px 25px;
            border-radius: 8px;
            text-decoration: none;
            color: #fff;
        }

        /* ---------------- CATEGORIAS ---------------- */
        .categorias {
            padding: 50px 20px;
            background: #e8eaf6;
        }

        .section-title {
            text-align: center;
            font-size: 32px;
            color: #1a237e;
            margin-bottom: 40px;
        }

        .categoria-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }

        .categoria-card {
            background: #fff;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            text-align: center;
            transition: transform 0.3s;
        }

        .categoria-card:hover {
            transform: translateY(-5px);
        }

        .categoria-card img {
            width: 100%;
            height: 200px;
            object-fit: cover;
        }

        .card-info h3 {
            margin: 10px 0;
            color: #1a237e;
        }

        .card-info .price {
            color: #3949ab;
            font-weight: bold;
        }

        .card-info button {
            background: #3949ab;
            color: #fff;
            padding: 10px 20px;
            border: none;
            border-radius: 8px;
            margin-top: 10px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .card-info button:hover {
            background: #1a237e;
        }

        /* ---------------- SERVIÇOS ---------------- */
        .servicos {
            padding: 50px 20px;
            background: #1a237e;
            color: #fff;
        }

        .servicos .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
        }

        .servicos .card {
            background: #3949ab;
            padding: 30px;
            border-radius: 12px;
            text-align: center;
            transition: transform 0.3s;
        }

        .servicos .card:hover {
            transform: translateY(-5px);
            background: #283593;
        }

        .servicos .card h3 {
            margin-bottom: 15px;
            font-size: 24px;
        }

        .servicos .card p {
            font-size: 16px;
            line-height: 1.6;
        }

        /* ---------------- BLOG ---------------- */
        .blog {
            padding: 50px 20px;
            background: #e8eaf6;
        }

        .blog .cards {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
        }

        .blog .card {
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }

        .blog .card h3 {
            color: #1a237e;
            margin-bottom: 10px;
        }

        .blog .card p {
            margin-bottom: 10px;
            color: #333;
        }

        .blog .card a {
            color: #3949ab;
            text-decoration: none;
            font-weight: bold;
        }

        /* ---------------- RODAPÉ ---------------- */
        footer {
            background: #1a237e;
            color: #fff;
            text-align: center;
            padding: 30px 20px;
        }

        footer a {
            color: #fff;
            text-decoration: none;
            margin: 0 10px;
            transition: color 0.3s;
        }

        footer a:hover {
            color: #3949ab;
        }

        /* ---------------- RESPONSIVIDADE ---------------- */
        @media(max-width:1200px) {
            .categoria-grid {
                grid-template-columns: repeat(3, 1fr);
            }

            .servicos .cards,
            .blog .cards {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media(max-width:768px) {
            .navbar {
                display: none;
                width: 100%;
                background: #1a237e;
                flex-direction: column;
            }

            .navbar ul {
                flex-direction: column;
            }

            .navbar .dropdown-content {
                position: relative;
                top: 0;
                left: 0;
            }

            .hamburger {
                display: block;
                color: #fff;
            }

            .right-area {
                width: 100%;
                flex-direction: column;
                gap: 5px;
            }

            .categoria-grid,
            .servicos .cards,
            .blog .cards {
                grid-template-columns: 1fr;
            }

            .hero h1 {
                font-size: 36px;
            }

            .hero h2 {
                font-size: 22px;
            }

            .hero p {
                font-size: 14px;
            }
        }

        @media(max-width:480px) {

            .right-area input,
            .right-area select,
            .right-area button {
                width: 100%;
                margin-bottom: 5px;
            }

            .hero {
                padding: 60px 10px;
            }

            .hero h1 {
                font-size: 28px;
            }

            .hero h2 {
                font-size: 18px;
            }

            .hero p {
                font-size: 12px;
            }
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


            </ul>
        </nav>

        <div class="right-area">
            <form method="GET" action="pesquisa.php" class="search-form">

            </form>

        </div>
    </header>
    <div id="container">
        <div class="conteudo borda">
            <div class="itensEsq borda">
                <h2>Welcome</h2>
               <form method="POST" action="../Controller/UsuarioController.php" enctype="multipart/form-data">
                    <input type="hidden" name="acao" value="cadastrar">

                    <div class="input">

                        <input type="text" name="nome" placeholder="Nome" required>
                    </div>

                    <div class="input">

                        <input type="email" name="email" placeholder="Email" required>
                    </div>
                  
                    <div class="input">

                        <input type="password" name="senha" placeholder="Senha" required>
                    </div>
                    <div class="input">

                        <input type="file" name="imagem"  required>
                    </div>

                    <input type="submit" value="Cadastrar">

                    <div class="bot">
                        <a href="login.php" id="ab">Entrar</a>
                    </div>
                </form>
                <div class="links">
                    <div class="caixaTexto">
                        <input type="checkbox" name="" id="">
                        <a href="#" class="">Aceitar termos</a>
                    </div>

                </div>
            </div>
            <div class="itensDir borda">
                <img src="../../assets/imagens/transferir (5).jpeg" alt="">
            </div>
        </div>
    </div>
</body>

</html>