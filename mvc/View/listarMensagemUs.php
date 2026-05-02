<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$_GET['acao'] = "listarMensagem";
require_once "../Controller/mensagemController.php";
?>

<style>
/* CONTAINER */
.chat-container{
    width:100%;
    max-width:900px;
    height:600px;
    margin:20px auto;
    background:#fff;
    border-radius:18px;
    box-shadow:0 15px 40px rgba(0,0,0,0.1);
    display:flex;
    flex-direction:column;
    overflow:hidden;
}

/* HEADER */
.chat-header{
    background: linear-gradient(135deg, #1565c0, #1e88e5);
    color:#fff;
    padding:18px;
    text-align:center;
    font-weight:bold;
    font-size:18px;
    letter-spacing:1px;
}

/* BODY */
.chat-body{
    flex:1;
    overflow-y:auto;
    padding:20px;
    background:#f1f5fb;
}

/* MENSAGEM */
.msg{
    display:flex;
    align-items:flex-end;
    margin-bottom:15px;
    gap:8px;
}

/* IMAGEM */
.msg img{
    width:38px;
    height:38px;
    border-radius:50%;
    object-fit:cover;
    box-shadow:0 4px 10px rgba(0,0,0,0.1);
}

/* BOLHA */
.bolha{
    padding:12px 16px;
    border-radius:18px;
    max-width:65%;
    font-size:14px;
    line-height:1.5;
    box-shadow:0 4px 12px rgba(0,0,0,0.08);
    word-wrap: break-word;
}

/* USUARIO (ESQUERDA) */
.usuario{
    justify-content:flex-start;
}

.usuario .bolha{
    background:#ffffff;
    color:#333;
}

/* ADMIN (DIREITA) */
.admin{
    justify-content:flex-end;
}

.admin .bolha{
    background: linear-gradient(135deg, #1565c0, #1976d2);
    color:#fff;
}
.admin .bolha>strong{
    color: #1973ccff;
    
}

/* INPUT */
.chat-footer{
    display:flex;
    padding:12px;
    background:#fff;
    gap:10px;
    border-top:1px solid #eee;
}

/* TEXTAREA */
.chat-footer textarea{
    flex:1;
    padding:12px 15px;
    border-radius:12px;
    border:none;
    background:#eef3fb;
    resize:none;
    outline:none;
    font-size:14px;
}

/* BOTÃO */
.chat-footer button{
    background: linear-gradient(135deg, #1565c0, #1976d2);
    color:#fff;
    border:none;
    padding:12px 22px;
    border-radius:12px;
    cursor:pointer;
    font-weight:bold;
    transition:0.3s;
}

/* HOVER */
.chat-footer button:hover{
    transform:scale(1.05);
    box-shadow:0 5px 15px rgba(0,0,0,0.15);
}

/* SCROLL */
.chat-body::-webkit-scrollbar{
    width:6px;
}
.chat-body::-webkit-scrollbar-thumb{
    background:#90caf9;
    border-radius:10px;
}

/* RESPONSIVO */
@media(max-width:600px){
    .chat-container{
        height:95vh;
        border-radius:0;
    }

    .bolha{
        max-width:80%;
    }
}
</style>
<section id="mensagens">

<div class="chat-container">

    <div class="chat-header">💬 Suporte</div>

    <div class="chat-body" id="chatBody">
    <?php $mensagens = $mensagens ?? [];  ?>
        <?php foreach ($mensagens as $m) { ?>

            <div class="msg <?= $m->tipo ?>">

                <?php if ($m->tipo == "admin") { ?>
                    <img src="../uploads/admin.png">
                <?php } ?>

                 <div class="bolha">
                    <strong><?= $m->nome ?></strong><br>
                    <?= $m->mensagem ?><br>
                     <small style="font-size:10px;opacity:0.6;">
        <?= $m->criado_em ?>
    </small>
                </div>

                <?php if ($m->tipo == "usuario") { ?>
                    <img src="../uploads/<?= $m->imagem ?>">
                <?php } ?>

            </div>

        <?php } ?>

    </div>

    <form class="chat-footer" action="../Controller/mensagemController.php?acao=cadastrar" method="post">
        <textarea name="mensagem" placeholder="Digite sua mensagem..."></textarea>
        <button type="submit">Enviar</button>
    </form>

</div>
</section>

<script>
let chat = document.getElementById("chatBody");
chat.scrollTop = chat.scrollHeight;
</script>