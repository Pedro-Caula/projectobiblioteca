<!DOCTYPE html>
<html lang="pt">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Lista de Empréstimos</title>

    <style>
        .table-container {
            max-width: 1000px;
            margin: auto;
            background: #fff;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 5px 20px rgba(0, 0, 0, 0.1);
            overflow-x: auto;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
            color: #333;
        }

        table {
            width: 100%;
            border-collapse: collapse;
        }

        th,
        td {
            padding: 12px;
            text-align: left;
        }

        th {
            background: #4facfe;
            color: white;
        }

        tr:nth-child(even) {
            background: #f9f9f9;
        }

        tr:hover {
            background: #eef5ff;
            transition: 0.3s;
        }

        /* Botões */
        .btn {
            padding: 6px 12px;
            border-radius: 6px;
            text-decoration: none;
            color: white;
            font-size: 14px;
            margin-right: 5px;
            transition: 0.3s;
        }

        .btn-aprovar {
            background: #007bff;
        }

        .btn-aprovar:hover {
            background: #0056b3;
        }

        .btn-cancelar {
            background: #dc3545;
        }

        .btn-cancelar:hover {
            background: #a71d2a;
        }

        /* Status */
        .status {
            padding: 6px 10px;
            border-radius: 6px;
            font-weight: bold;
            color: white;
            font-size: 13px;
        }

        .aprovado {
            background: #007bff;
            /* Azul */
        }

        .cancelado {
            background: #dc3545;
            /* Vermelho */
        }

        .pendente {
            background: #ffc107;
            color: #000;
        }

        .devolvido {
            background: green;
        }

        /* Responsivo */
        @media (max-width: 600px) {

            th,
            td {
                font-size: 14px;
            }
        }
    </style>
</head>

<body>

    <div class="table-container">
        <h2>Lista de Empréstimos</h2>

        <table>
            <thead>
                <tr>
                    <th>Nome</th>
                    <th>Título</th>
                    <th>Data Empréstimo</th>
                    <th>Data Devolução</th>
                    <th>Status / Ações</th>
                </tr>
            </thead>

            <tbody>

                <?php
                $_GET['acao'] = "listarTodos";
                require "../Controller/EmprestimoController.php";
                $emprestimos = $emprestimos ?? []; 

                foreach ($emprestimos as $e) {
                ?>

                    <tr>
                        <td><?= $e->nome ?></td>
                        <td><?= $e->titulo ?></td>
                        <td><?= $e->data_emprestimo ?></td>
                        <td><?= $e->data_devolucao ?></td>
                        <td>

                            <?php
                            if ($e->status == "pendente") { ?>


                                <a class="btn btn-aprovar" href="../Controller/EmprestimoController.php?acao=aprovar&id=<?= $e->id ?>">Aprovar</a>
                                <a class="btn btn-cancelar" href="../Controller/EmprestimoController.php?acao=cancelar&id=<?= $e->id ?>">Cancelar</a>

                            <?php } elseif ($e->status == "aprovado") { ?>

                                <span class="status aprovado">Aprovado</span>

                            <?php } elseif ($e->status == "cancelado") { ?>

                                <span class="status cancelado">Cancelado</span>

                            <?php } ?>
                            <?php if ($e->status == "aprovado") { ?>

                                <a class="btn btn-aprovar" href="../Controller/EmprestimoController.php?acao=devolver&id=<?= $e->id ?>">
                                    Devolver
                                </a>

                            <?php } elseif ($e->status == "devolvido") { ?>
                                <span class="status devolvido">Devolvido</span>
                            <?php } ?>
                            <a href="#" onclick="remover(<?= $e->id ?>)">
                                Limpar
                            </a>




                        </td>
                    </tr>

                <?php } ?>

            </tbody>
        </table>

    </div>

</body>

</html>
<script>
function remover(id){
    if(confirm("Deseja limpar este emprestimo?")){
        location.href="../Controller/EmprestimoController.php?acao=removerEmprestimo&id="+id;
    }
}
</script>