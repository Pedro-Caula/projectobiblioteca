<?php
$_GET['acao'] = 'listarUsuario';
require_once "../Controller/usuarioController.php";
?>

<link rel="stylesheet" href="../../assets/css/estiloLinks.css">

<table>
    <thead>
        <div class="flexbox">
            <h4>Usuários do sistema</h4>
            <a href="dashboardAdmin.php?acao=cadastrarUsuario">Adicionar Usuário</a>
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
         <?php $usuarios = $usuarios ?? [];  ?>
        <?php foreach ($usuarios as $usuario) { ?>
            <tr>
                <td><?= $usuario->id ?></td>
                <td><?= $usuario->nome ?></td>
                <td><?= $usuario->email ?></td>
                <td>********</td>
                <td class="acao">
                    <a href="#" onclick="remover(<?= $usuario->id ?>, '<?= $usuario->nome ?>')">
                        Remover
                    </a>
                </td>
            </tr>
        <?php } ?>

        <script>
            function remover(id, nome) {
                if (confirm(`Deseja remover ${nome}?`)) {
                    location.href = "../Controller/usuarioController.php?acao=removerUsuario&id=" + id;
                }
            }
        </script>

    </tbody>