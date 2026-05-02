
<div class="main--content">
        <div class="header--wrapper">
            <div class="header--title">
                <span>Primary</span>
                <h2>Dashboard</h2>
            </div>
            <div class="user--info">
                <div class="search--box">
                   <form action="dashboardAdmin.php" method="GET">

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
                </div>
                <img src="../../imagens/capa-mulher.png" alt="">
            </div>
            <!-- <img src="../imagens/economize.png" alt=""> -->
        </div>