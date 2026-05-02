<?php

class ReselvaServico
{

    private $conexao;
    private $reselva;

   public function __construct($conexao, $reselva)
{
    // Se for objeto Conexao, conecta
    if ($conexao instanceof Conexao) {
        $this->conexao = $conexao->conectar();
    } else {
        // Se já for PDO, usa direto
        $this->conexao = $conexao;
    }

    $this->reselva = $reselva;
}

    // 📌 SOLICITAR EMPRÉSTIMO
    public function solicitar()
    {

        $query = "INSERT INTO reselva
        (usuario_id, livro_id, data_reselva, status)
        VALUES (:u, :l, :dr, 'pendente')";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":u", $this->reselva->__get("usuario_id"));
        $stmt->bindValue(":l", $this->reselva->__get("livro_id"));
        $stmt->bindValue(":dr", $this->reselva->__get("data_reselva"));


        $stmt->execute();

        return "Solicitado com sucesso!";
    }

    // LISTAR POR USUÁRIO
    public function listarUsuario()
    {
        $query = "SELECT e.*, l.titulo 
                  FROM reselva e
                  JOIN livros l ON l.id = e.livro_id
                  WHERE usuario_id = :u";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":u", $this->reselva->__get("usuario_id"));
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public function buscarId()
    {
        $query = "SELECT * FROM reselva
                WHERE id = :id";
        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->reselva->__get("id"));
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
 public function remover()
    {
        $remover = "DELETE FROM reselva
                    WHERE id = :id";
        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->reselva->__get('id'));
        $stmt->execute();
    }


    // 📌 LISTAR TODOS (ADMIN)
    public function listarReselva()
    {
        $query = "SELECT e.*, u.nome, l.titulo
                  FROM reselva e
                  JOIN usuarios u ON u.id = e.usuario_id
                  JOIN livros l ON l.id = e.livro_id";

        $stmt = $this->conexao->query($query);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // ✅ APROVAR
    public function aprovar()
    {
        $query = "UPDATE reselva 
                SET status = 'aprovado' 
                WHERE id = :id";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->reselva->__get("id"));
        $stmt->execute();
    }

    // CANCELAR
    public function cancelar()
    {
        $query = "UPDATE reselva
                  SET status = 'cancelado' 
                  WHERE id = :id";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->reselva->__get("id"));
        $stmt->execute();
    }
    //pesquisa
        public function pesquisarReserva() {

    $query = "SELECT r.*, u.nome as usuario, l.titulo as livro
              FROM reselva r
              JOIN usuarios u ON r.usuario_id = u.id
              JOIN livros l ON r.livro_id = l.id
              WHERE u.nome LIKE :busca
                 OR l.titulo LIKE :busca";

    $stmt = $this->conexao->prepare($query);
    $stmt->bindValue(":busca", "%" . $this->reselva->__get("busca") . "%");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_OBJ);
}    public function pesquisarReselva() {

    $query = "SELECT r.*, u.nome as usuario, l.titulo as livro
              FROM reselva r
              JOIN usuarios u ON r.usuario_id = u.id
              JOIN livros l ON r.livro_id = l.id
              WHERE u.nome LIKE :busca
                 OR l.titulo LIKE :busca";

    $stmt = $this->conexao->prepare($query);
    $stmt->bindValue(":busca", "%" . $this->reselva->__get("busca") . "%");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_OBJ);
}

    public function totalReselvas()
{
    $query = "SELECT COUNT(*) as total FROM reselva";

    $stmt = $this->conexao->prepare($query);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_OBJ)->total;
}
   
  
}
