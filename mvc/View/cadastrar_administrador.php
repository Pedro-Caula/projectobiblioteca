<style>

/* CONTAINER */
.formAdmin {
    max-width: 500px;
    margin: auto;
    background: white;
    padding: 25px;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.1);
}

/* TÍTULO */
.formAdmin h2 {
    text-align: center;
    color: #1565c0;
    margin-bottom: 20px;
}

/* LABEL */
.formAdmin form label {
    display: block;
    margin-top: 10px;
    font-weight: bold;
    color: #333;
}

/* INPUTS */
.formAdmin form input {
    width: 100%;
    padding: 8px;
    margin-top: 5px;
    border: 1px solid #ccc;
    border-radius: 6px;
    outline: none;
    transition: 0.3s;
}

/* FOCUS */
.formAdmin form input:focus {
    border-color: #1565c0;
    box-shadow: 0 0 5px rgba(21, 101, 192, 0.3);
}

/* BOTÃO */
.formAdmin form button {
    width: 100%;
    margin-top: 20px;
    padding: 12px;
    background: #1565c0;
    color: white;
    border: none;
    border-radius: 6px;
    font-size: 16px;
    cursor: pointer;
    font-weight: bold;
    transition: 0.3s;
}

.formAdmin form button:hover {
    background: #0d47a1;
    transform: scale(1.02);
}

</style>

<div class="formAdmin">
    <h2>Cadastrar Administrador</h2>

    <form method="POST" action="../Controller/AdministradorController.php" enctype="multipart/form-data">
        
        <input type="hidden" name="acao" value="cadastrar">

        <label>Nome:</label>
        <input type="text" name="nome" required>

        <label>Email:</label>
        <input type="email" name="email" required>

        <label>Senha:</label>
        <input type="password" name="senha" required>

        <label>Imagem:</label>
        <input type="file" name="imagem" required>

        <button type="submit">Cadastrar</button>
    </form>
</div>