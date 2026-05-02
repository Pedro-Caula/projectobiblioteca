<?php
$_GET['acao'] = "listarCategoria";
include_once "../Controller/categoriaController.php";
?>
<link rel="stylesheet" href="../../assets/css/estiloLinks.css">
<table>

    <thead>
        <div class="flexbox">
            <h4>Livros do sistema</h4>
            <a href="dashboardAdmin.php?acao=cadastrarCategoria">Adicionar categoria</a>
        </div>
        <tr>
            <th>Id</th>
            <th>Nome</th>
            <th>Ação</th>
        </tr>
    </thead>
    <tbody>
        <?php
        $categorias = $categorias ?? []; 
        foreach ($categorias as $categoria) { ?>


            <tr>
                <td><?= $categoria->id ?></td>
                <td><?= $categoria->nome ?></td>
                <td class="acao">
                    <a href="#" onclick="editar(<?= $categoria->id ?>)">
                        editar</a>
                    <a href="#" onclick="remover(<?= $categoria->id ?>, '<?= $categoria->nome ?>')">
                        Remover
                    </a>
                </td>
            </tr>
        <?php } ?>
        <script>
            function remover(id, nome) {
                if (confirm(`Deseja remover ${nome}?`)) {
                    location.href = "../Controller/categoriaController.php?acao=removerCategoria&id=" + id;
                }
            }

            function editar(id) {
    location.href = "dashboardAdmin.php?acao=editarCategoria&id=" + id;
}
        </script>


    </tbody>
</table>