<link rel="stylesheet" href="../../assets/css/MensagemAdmin.css">
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// carregar usuários
$_GET['acao'] = "listarUsuarios";
require "../Controller/mensagemController.php";

// carregar mensagens do usuário selecionado
if (isset($_GET['usuario_id'])) {
    $_GET['acao'] = "listarMensagemAdmin";
    require "../Controller/mensagemController.php";
}
?>
<div class="chat-layout">

    <!-- COLUNA ESQUERDA - USUÁRIOS -->
    <div class="usuarios-sidebar">
        <div class="usuarios-topo">
            <h3>👥 Usuários</h3>
        </div>
      
        <div class="usuarios-lista">
            <?php 
            $usuarios = $usuarios ?? []; 
            foreach ($usuarios as $u) { ?>
                <a class="usuario-item"
                    href="dashboardAdmin.php?acao=listarMensagem&usuario_id=<?= $u->id ?>">

                    <img src="../uploads/<?= $u->imagem ?>" alt="">

                    <div class="usuario-info">
                        <strong><?= $u->nome ?></strong>
                        <small>Clique para abrir conversa</small>
                    </div>

                </a>
            <?php } ?>
        </div>
    </div>



    <!-- COLUNA DIREITA - CHAT -->
    <div class="chat-container">

        <div class="chat-header">
            📊 Painel Admin
        </div>

        <div class="chat-body" id="chatBody">

            <?php if (isset($mensagens)) { ?>
                <?php foreach ($mensagens as $m) { ?>

                    <div class="msg <?= $m->tipo ?>">

                        <?php if ($m->tipo == "usuario") { ?>
                            <img src="../uploads/<?= $m->imagem ?>">
                        <?php } ?>

                        <div class="bolha">
                            <strong><?= $m->nome ?></strong><br>
                            <?= $m->mensagem ?><br>

                            <small class="hora">
                                <?= $m->criado_em ?>
                            </small>
                        </div>
                        <div class="">
                            <a href="#" onclick="remover(<?= $m->id ?>,'mensagem')">
                                Limpar
                            </a>
                        </div>


                        <?php if ($m->tipo == "admin") { ?>
                            <img src="../uploads/admin.png">
                        <?php } ?>

                    </div>

                <?php } ?>
            <?php } ?>

        </div>


        <form class="chat-footer"
            action="../Controller/mensagemController.php?acao=responder"
            method="post">

            <input type="hidden"
                name="usuario_id"
                value="<?= $_GET['usuario_id'] ?? '' ?>">

            <textarea name="mensagem"
                placeholder="Responder usuário..."></textarea>

            <button type="submit">
                Enviar
            </button>

        </form>

    </div>

</div>
<script>
    function remover(id, mensagem) {
        if (confirm(`Deseja remover ${mensagem}?`)) {
            location.href = "../Controller/mensagemController.php?acao=removerMensagem&id=" + id;
        }
    }
</script>