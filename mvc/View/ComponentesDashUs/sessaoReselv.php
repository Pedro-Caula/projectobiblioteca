<style>
    /* CONTAINER CENTRAL */
.reselva {
    display: flex;
    justify-content: center;
    margin-top: 20px;
}

/* BOTÃO */
.btn-agendar {
    background: linear-gradient(135deg, #3949ab, #1a237e);
    color: #fff;
    padding: 12px 25px;
    border-radius: 10px;
    text-decoration: none;
    font-weight: bold;
    font-size: 15px;
    box-shadow: 0 6px 15px rgba(0,0,0,0.2);
    transition: 0.3s;
}

/* HOVER */
.btn-agendar:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 25px rgba(0,0,0,0.3);
    background: linear-gradient(135deg, #1a237e, #0d133d);
}

/* CLICK */
.btn-agendar:active {
    transform: scale(0.96);
}
</style>
<!--reselvas-->
<div class="resel" id="Reselva"></div>
 <?php 
    $_GET['acao'] = "listarUsuario";
    require "../Controller/ReselvaController.php"; ?>
<div class="emprestimos-container">
    <h2 class="emprestimos-title">📚 Minhas Reselvas</h2>

    <?php 
     $reselvas = $reselvas ?? []; 
    foreach($reselvas as $e){
    ?>
        <div class="emprestimo-card">
            <div class="emprestimo-info">
                <?= $e->titulo ?>
            </div>
            <div class="emprestimo-info">
    <?= $e->titulo ?><br>
    <small>
        📅 <?= $e->data_reselva ?>
    </small>
</div>

            <div class="status <?= $e->status ?>">
                <?= $e->status ?>
            </div>
        </div>
    <?php } ?>
</div>
<div class="reselva">
    <a href="solicitarReselva.php" class="btn-agendar">📅 Agendar Leitura</a>
</div>

<script>
// animação ao aparecer
const reselvas = document.querySelectorAll('.emprestimo-card');

reselvas.forEach((card, index) => {
    card.style.opacity = 0;
    card.style.transform = "translateY(20px)";

    setTimeout(() => {
        card.style.transition = "0.5s";
        card.style.opacity = 1;
        card.style.transform = "translateY(0)";
    }, index * 120);
});
</script>
</section>

        </div>