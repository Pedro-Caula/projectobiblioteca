
<!--emprestimos-->

<div class="emprestimos-container" id="Emprestimo">
    <h2 class="emprestimos-title">📚 Meus Empréstimos</h2>

   
<?php $emprestimos = $emprestimos ?? [];  
    foreach($emprestimos as $e){
    ?>
        <div class="emprestimo-card">
            <div class="emprestimo-info">
                <?= $e->titulo ?>
            </div>
            <div class="emprestimo-info">
    <?= $e->titulo ?><br>
    <small>
        📅 <?= $e->data_emprestimo ?> → <?= $e->data_devolucao ?>
    </small>
</div>

            <div class="status <?= $e->status ?>">
                <?= $e->status ?>
            </div>
        </div>
    <?php } ?>
</div>

<script>
// animação ao aparecer
const emprestimos = document.querySelectorAll('.emprestimo-card');

emprestimos.forEach((card, index) => {
    card.style.opacity = 0;
    card.style.transform = "translateY(20px)";

    setTimeout(() => {
        card.style.transition = "0.5s";
        card.style.opacity = 1;
        card.style.transform = "translateY(0)";
    }, index * 120);
});
</script>