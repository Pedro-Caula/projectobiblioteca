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
            <li><a href="dashboard.php">Home</a></li>
            <li class="dropdown">
                <a href="#">Explorar ▾</a>
                <div class="dropdown-content">
                    <a href="#Emprestimo">Serviço Empréstimo</a>
                    <a href="solicitarReselva.php">Solicitar Reselvas</a>
                </div>
            </li>
            <li><a href="#categorias">Livros</a></li>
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
        <option value="livro">Livros</option>
        <option value="usuario">Usuários</option>
        <option value="categoria">Categorias</option>
        <option value="emprestimo">Empréstimos</option>
        <option value="reserva">Reservas</option>
    </select>

    <input type="submit" value="Pesquisar">

</form>
         <nav class="navbar" id="navbar">
        <ul>
            <li class="dropdown">
    <a href="#">Configurações ▾</a>
    <div class="dropdown-content">
        
        <a href="#" onclick="abrirModal()">Editar conta</a>

        <a href="#" onclick="removerUsuario(<?= $_SESSION['usuario']['id'] ?>, '<?= $_SESSION['usuario']['nome'] ?>')">
            Remover Conta
        </a>

    </div>
</li>
        </ul>
    </nav>
        <img src="<?= $img ?>" alt="Foto do usuário" width="50" height="50" style="border-radius:50%;">
        <span><?= $_SESSION['usuario']['nome'] ?></span>
        <a href="../Controller/UsuarioController.php?acao=logout"><button class="btn-register">Terminar sessão</button></a>
    </div>
</header>
<style>
.modal {
    display: none;
    position: fixed;
    z-index: 9999;
    left: 0; top: 0;
    width: 100%; height: 100%;
    background: rgba(0,0,0,0.65);
    backdrop-filter: blur(4px);
}

.modal-content {
    background: #fff;
    margin: 5% auto;
    padding: 25px;
    width: 380px;
    border-radius: 14px;
    animation: fadeIn 0.3s ease;
    box-shadow: 0 10px 30px rgba(0,0,0,0.2);
    text-align: center;
}

.modal-content h2 {
    margin-bottom: 15px;
    color: #1a237e;
}

.fechar {
    float: right;
    font-size: 24px;
    cursor: pointer;
    color: #999;
}

.fechar:hover {
    color: red;
}

/* IMAGEM PERFIL */
.preview-img {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin: 10px auto;
    display: block;
    border: 3px solid #1a237e;
}

/* FORM */
#formEditar {
    display: flex;
    flex-direction: column;
    gap: 10px;
}

#formEditar label {
    text-align: left;
    font-weight: bold;
    font-size: 14px;
    color: #333;
}

#formEditar input {
    padding: 10px;
    border-radius: 8px;
    border: 1px solid #ccc;
    outline: none;
    transition: 0.2s;
}

#formEditar input:focus {
    border-color: #1a237e;
}

/* INPUT FILE ESCONDIDO */
#formEditar input[type="file"] {
    display: none;
}

/* BOTÃO PERSONALIZADO */
.upload-btn {
    background: #3949ab;
    color: #fff;
    padding: 10px;
    border-radius: 8px;
    cursor: pointer;
    text-align: center;
    transition: 0.3s;
    font-size: 14px;
}

.upload-btn:hover {
    background: #1a237e;
}

/* BOTÃO SALVAR */
#formEditar button {
    margin-top: 10px;
    background: #1a237e;
    color: #fff;
    padding: 12px;
    border: none;
    border-radius: 8px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

#formEditar button:hover {
    background: #0d133d;
}
.msg-sucesso {
    display: none;
    background: #4caf50;
    color: #fff;
    padding: 10px;
    border-radius: 8px;
    margin-bottom: 10px;
    font-size: 14px;
    animation: fadeIn 0.3s ease;
}
</style>

<!-- MODAL EDITAR PERFIL -->
<div id="modalEditar" class="modal">
    <div class="modal-content">
        <span class="fechar" onclick="fecharModal()">&times;</span>

        <h2>Editar Perfil</h2>

<form id="formEditar" enctype="multipart/form-data">
    <input type="hidden" name="id" value="<?= $_SESSION['usuario']['id'] ?>">

    <!-- IMAGEM CENTRAL -->
    <img id="preview" src="<?= $img ?>" class="preview-img">

    <!-- BOTÃO FILE BONITO -->
    <label class="upload-btn">
        📷 Carregar perfil
        <input type="file" name="imagem" id="imagemInput">
    </label>

    <label>Nome</label>
    <input type="text" name="nome" value="<?= $_SESSION['usuario']['nome'] ?>">

    <label>Email</label>
    <input type="email" name="email" value="<?= $_SESSION['usuario']['email'] ?>">

    <label>Nova Senha</label>
    <input type="password" name="senha" placeholder="Deixe vazio para não alterar">

    <button type="submit">💾 Salvar alterações</button>
    <div id="msgSucesso" class="msg-sucesso">
    ✔ Alterações feitas com sucesso!
</div>
</form>
    </div>
</div>
  <script>
            function removerUsuario(id, nome) {
                if (confirm(`Deseja eliminar a sua conta ${nome}?`)) {
                location.href = "../Controller/UsuarioController.php?acao=removerUsuarioUs&id=" + id;
                }
            }

           function editar(id) {
    location.href = "dashboard.php?acao=editarUsuario&id=" + id;
}
function abrirModal() {
    document.getElementById("modalEditar").style.display = "block";
}

function fecharModal() {
    document.getElementById("modalEditar").style.display = "none";
}

document.getElementById("imagemInput").addEventListener("change", function(e){
    const file = e.target.files[0];

    if(file){
        const reader = new FileReader();

        reader.onload = function(e){
            document.getElementById("preview").src = e.target.result;
        }

        reader.readAsDataURL(file);
    }
});
        </script>