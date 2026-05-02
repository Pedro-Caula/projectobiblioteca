<?php

class CategoriaServico
{
    private $conexao;
    private $categoria;

        public function __construct($conexao, $categoria)
{
    // Se for objeto Conexao, conecta
    if ($conexao instanceof Conexao) {
        $this->conexao = $conexao->conectar();
    } else {
        // Se já for PDO, usa direto
        $this->conexao = $conexao;
    }

      $this->categoria = $categoria;
}

    public function cadastrar()
    {
        $insercao = "INSERT INTO tbcategoria(nome)
        VALUES(:nome)";
        $stmt = $this->conexao->prepare($insercao);
        $stmt->bindValue(":nome", $this->categoria->__get("nome"));
        $stmt->execute();
    }
    public function listarCategoria()
    {
        $selecionar = "SELECT * FROM tbcategoria
        ORDER BY id desc";
        $stmt = $this->conexao->prepare($selecionar);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public function remover()
    {
        $remover = "DELETE FROM tbcategoria
                    WHERE id = :id";
        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->categoria->__get('id'));
        $stmt->execute();
    }
    public function buscarId()
    {
        $query = "SELECT * FROM tbcategoria
                WHERE id = :id";
        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->categoria->__get("id"));
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
    // pesquisa
    public function pesquisarCategoria() {

    $query = "SELECT * FROM tbcategoria
              WHERE nome LIKE :busca";

    $stmt = $this->conexao->prepare($query);
    $stmt->bindValue(":busca", "%" . $this->categoria->__get("nome") . "%");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_OBJ);
}

    public function editar()
    {
        $query = "UPDATE tbcategoria
        SET nome =:nome
        WHERE id = :id";
        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":nome", $this->categoria->__get("nome"));
        $stmt->bindValue(":id", $this->categoria->__get("id"));
        return $stmt->execute();
    }

}

?>