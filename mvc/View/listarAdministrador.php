<?php if($_SESSION['administrador']['id'] == 1): ?>
    <!-- tabela -->
<?php else: ?>
    <p>Sem permissão para acessar esta página.</p>
<?php endif; ?>
<?php
$_GET['acao'] = 'listarAdministrador';
require_once "../Controller/AdministradorController.php";
?>

<link rel="stylesheet" href="../../assets/css/estiloLinks.css">

<table>
    <thead>
        <div class="flexbox">
            <h4>Bibliotecarios do sistema</h4>
            <a href="dashboardAdmin.php?acao=cadastrarBibliotecario">Adicionar Bibliotecário</a>
        </div>
        <tr>
            <th>Id</th>
            <th>Nome</th>
            <th>Email</th>
            <th>Senha</th>
            <th>Ação</th>
        </tr>
    </thead>
    <tbody>
        <?php $administradores = $administradores ?? [];  ?>
           <?php foreach ($administradores as $administrador) { ?>
            <tr>
                <td><?= $administrador->id ?></td>
                <td><?= $administrador->nome ?></td>
                <td><?= $administrador->email ?></td>
                <td>********</td>
                <td class="acao">
                    <a href="#" onclick="editar(<?= $administrador->id ?>)">
                        editar</a>
                    <a href="#" onclick="remover(<?= $administrador->id ?>, '<?= $administrador->nome ?>')">
                        Remover
                    </a>
                </td>
            </tr>
        <?php } ?>
        <script>
            function remover(id, nome) {
                if (confirm(`Deseja remover ${nome}?`)) {
                  location.href = "../Controller/AdministradorController.php?acao=removerAdmin&id=" + id;
                }
            }

           function editar(id) {
    location.href = "dashboardAdmin.php?acao=editarAdministrador&id=" + id;
}
        </script>

    </tbody>