<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>

<body>
    <form action="../Controller/usuarioController.php?acao=editarUsuario&id=&id=<?= $usuarios->id ?>" method="post">
        <label for="">Nome</label>
        <br>
        <input type="text" name="nome" value="<?= $usuarios->nome ?>">
        <br>
        <label for="">Email</label>
        <br>
        <input type="text" name="email" value="<?= $usuarios->email ?>">
        <br>
        <label for="">Telefone</label>
        <br>
        <input type="text" name="telefone" value="<?= $usuarios->telefone ?>">
        <br>
        <label for="">Endereço</label>
        <br>
        <input type="text" name="endereco" value="<?= $usuarios->endereco ?>">
        <br>
        <input type="submit" value="Cadastrar">
    </form>
</body>

</html>