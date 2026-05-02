<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Biblioteca</title>
    <style>
      
        /* TABELA */

        .tabela-livros {
            width: 100%;
            border-collapse: collapse;
            background: white;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.1);
            border-radius: 10px;
            overflow: hidden;
        }

        /* CABEÇALHO */

        .tabela-livros thead {
            background: #1565c0;
            color: white;
        }

        .tabela-livros th {
            padding: 15px;
            text-align: left;
            font-size: 16px;
        }

        /* LINHAS */

        .tabela-livros td {
            padding: 14px;
            border-bottom: 1px solid #eee;
        }

        /* EFEITO HOVER */

        .tabela-livros tbody tr:hover {
            background: #f1f6ff;
            transition: 0.3s;
        }

        /* IMAGEM */

        .livro-img {
            width: 70px;
            height: 90px;
            object-fit: cover;
            border-radius: 6px;
            box-shadow: 0 4px 10px rgba(0, 0, 0, 0.2);
        }

        /* BOTÃO PDF */

        .btn-pdf {
            background: #2ecc71;
            color: white;
            padding: 7px 12px;
            border-radius: 6px;
            text-decoration: none;
            font-size: 14px;
        }

        .btn-pdf:hover {
            background: #27ae60;
        }

        /* TEXTO SEM PDF */

        .sem-pdf {
            color: #888;
            font-style: italic;
        }

        /* BOTÃO EMPRÉSTIMO */

        .emprestimo-btn {
            background: #ff9800;
            color: white;
            border: none;
            padding: 8px 14px;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
        }
        a>h5{
            text-align: end;

        }
        /* BOTÃO AÇÃO BASE */
.acao a {
    display: inline-block;
    padding: 7px 12px;
    margin: 3px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: bold;
    font-size: 13px;
    transition: 0.3s;
}

/* EDITAR (AZUL) */
.btn-editar {
    background: #1565c0;
    color: white;
}

.btn-editar:hover {
    background: #0d47a1;
    transform: scale(1.05);
}

/* REMOVER (VERMELHO) */
.btn-remover {
    background: #e53935;
    color: white;
}

.btn-remover:hover {
    background: #b71c1c;
    transform: scale(1.05);
}
        .emprestimo-btn:hover {
            background: #e68900;
            transform: scale(1.05);
            transition: 0.3s;
        }

        /* Responsivo */
        @media(max-width: 768px) {
            .books-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>
</head>

<body>
  
<?php
$_GET['acao'] = 'listarLivro';
require_once "../Controller/livroController.php";
?>

<table class="tabela-livros">
<a href="dashboardAdmin.php?acao=cadastrarLivros">

                    <h5>Cadastrar Livro</h5>
                </a>
<thead>
<tr>
<th>Categoria</th>
<th>Imagem</th>
<th>Título</th>
<th>Autor</th>
<th>Quantidade</th>
<th>PDF</th>
<th>Ação</th>
</tr>
</thead>

<tbody>
<?php $livros = $livros ?? [];  ?>
<?php foreach($livros as $row) { 

$img = !empty($row->imagem) ? "uploads/".$row->imagem : "uploads/placeholder.png";
$pdf = !empty($row->pdf) ? "uploads/".$row->pdf : "";

?>

<tr>

<td><?= $row->nome_categoria ?></td>

<td>
<img src="<?= $img ?>" class="livro-img">
</td>

<td><?= $row->titulo ?></td>
<td><?= $row->autor ?></td>
<td><?= $row->quantidade ?></td>

<td>
<?= !empty($row->pdf) 
? "<a href='$pdf' target='_blank' class='btn-pdf'>Ler livro</a>" 
: "<span class='sem-pdf'>Livro Físico</span>" ?>
</td>
<td class="acao">

    <a href="#" class="btn-editar"
       onclick="editar(<?= $row->id ?>)">
        Editar
    </a>

    <a href="#" class="btn-editar" onclick="remover(<?= $row->id ?>, '<?= $row->titulo ?>')">
                        Remover
                    </a>

</td>

</tr>

<?php } ?>



</tbody>
</table>


</body>

</html>     
   <script>
function editar(id) {
    location.href = "dashboardAdmin.php?acao=editarLivro&id=" + id;
}

function remover(id, titulo) {
    if (confirm(`Deseja remover o livro "${titulo}"?`)) {
        location.href = "../Controller/livroController.php?acao=removerLivro&id=" + id;
    }
}

</script>                