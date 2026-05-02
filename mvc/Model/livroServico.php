<?php

class LivroServico {

    private $conexao;
    private $livro;

    public function __construct($conexao, $livro) {
         $this->conexao = $conexao->conectar();
        $this->livro = $livro;
    }

    // CADASTRAR
    public function cadastrar() {

        $insercao = "INSERT INTO livros 
        (categoria, titulo, autor, quantidade, imagem, pdf)
        VALUES (:categoria, :titulo, :autor, :quantidade, :imagem, :pdf)";

        $stmt = $this->conexao->prepare($insercao);

        $stmt->bindValue(":categoria", $this->livro->__get("categoria"));
        $stmt->bindValue(":titulo", $this->livro->__get("titulo"));
        $stmt->bindValue(":autor", $this->livro->__get("autor"));
        $stmt->bindValue(":quantidade", $this->livro->__get("quantidade"));
        $stmt->bindValue(":imagem", $this->livro->__get("imagem"));
        $stmt->bindValue(":pdf", $this->livro->__get("pdf"));

        return $stmt->execute();
    }

   public function listarLivro() {

    $selecionar = "SELECT livros.*, tbcategoria.nome AS nome_categoria
                   FROM livros
                   INNER JOIN tbcategoria ON livros.categoria = tbcategoria.id
                   ORDER BY livros.titulo ASC";

    $stmt = $this->conexao->prepare($selecionar);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_OBJ);
}

    // BUSCAR POR ID
    public function buscarPorId() {

        $remover = "SELECT * FROM livros WHERE id = :id";

        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->livro->__get("id"));
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // EDITAR
   public function editar()
{
    $query = "UPDATE livros SET 
        categoria = :categoria,
        titulo = :titulo,
        autor = :autor,
        quantidade = :quantidade,
        imagem = :imagem,
        pdf = :pdf
    WHERE id = :id";

    $stmt = $this->conexao->prepare($query);

    $stmt->bindValue(":categoria", $this->livro->__get("categoria"));
    $stmt->bindValue(":titulo", $this->livro->__get("titulo"));
    $stmt->bindValue(":autor", $this->livro->__get("autor"));
    $stmt->bindValue(":quantidade", $this->livro->__get("quantidade"));
    $stmt->bindValue(":imagem", $this->livro->__get("imagem"));
    $stmt->bindValue(":pdf", $this->livro->__get("pdf"));
    $stmt->bindValue(":id", $this->livro->__get("id"));

    return $stmt->execute();
}

    // REMOVER
    public function removerLivro() {

        $remover = "DELETE FROM livros WHERE id = :id";

        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->livro->__get("id"));

        return $stmt->execute();
    }
    //pesquisa
    public function pesquisarLivro() {

    $query = "SELECT livros.*, tbcategoria.nome AS nome_categoria
              FROM livros
              INNER JOIN tbcategoria ON livros.categoria = tbcategoria.id
              WHERE livros.titulo LIKE :busca
                 OR livros.autor LIKE :busca
              ORDER BY livros.id DESC";

    $stmt = $this->conexao->prepare($query);
    $stmt->bindValue(":busca", "%" . $this->livro->__get("titulo") . "%");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_OBJ);
}
    public function totalLivros()
{
    $query = "SELECT COUNT(*) as total FROM livros";

    $stmt = $this->conexao->prepare($query);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_OBJ)->total;
} 

}