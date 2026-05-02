<!DOCTYPE html>
<html lang="pt">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>Meus Empréstimos</title>

<style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    body {
        background: linear-gradient(135deg, #667eea, #764ba2);
        padding: 20px;
    }

    h2 {
        text-align: center;
        color: white;
        margin-bottom: 20px;
    }

    .container {
        max-width: 800px;
        margin: auto;
    }

    .card {
        background: white;
        padding: 15px 20px;
        margin-bottom: 15px;
        border-radius: 10px;
        display: flex;
        justify-content: space-between;
        align-items: center;
        box-shadow: 0 5px 15px rgba(0,0,0,0.1);
        transition: 0.3s;
    }

    .card:hover {
        transform: translateY(-3px);
    }

    .titulo {
        font-size: 16px;
        font-weight: bold;
        color: #333;
    }

    .status {
        padding: 6px 12px;
        border-radius: 20px;
        font-size: 13px;
        color: white;
        font-weight: bold;
        text-transform: capitalize;
    }

    .aprovado {
        background: #007bff;
    }

    .cancelado {
        background: #dc3545;
    }

    .pendente {
        background: #ffc107;
        color: #000;
    }

    /* Responsivo */
    @media (max-width: 600px) {
        .card {
            flex-direction: column;
            align-items: flex-start;
            gap: 10px;
        }
    }
</style>
</head>

<body>

<h2>📚 Meus Empréstimos</h2>

<div class="container" id="lista">

<?php 
$_GET['acao'] = "listarUsuario";
require "../Controller/EmprestimoController.php";
 $emprestimos = $emprestimos ?? [];  
foreach($emprestimos as $e){
?>
    <div class="card">
        <div class="titulo"><?= $e->titulo ?></div>
        <div class="status <?= $e->status ?>">
            <?= $e->status ?>
        </div>
    </div>
<?php } ?>

</div>

<script>
    // Animação ao carregar (fade-in)
    const cards = document.querySelectorAll('.card');

    cards.forEach((card, index) => {
        card.style.opacity = 0;
        card.style.transform = "translateY(20px)";

        setTimeout(() => {
            card.style.transition = "0.5s";
            card.style.opacity = 1;
            card.style.transform = "translateY(0)";
        }, index * 150);
    });

    // Filtro dinâmico simples (opcional)
    function filtrar(status) {
        document.querySelectorAll('.card').forEach(card => {
            if (status === 'todos' || card.innerText.toLowerCase().includes(status)) {
                card.style.display = 'flex';
            } else {
                card.style.display = 'none';
            }
        });
    }
</script>

</body>
</html>