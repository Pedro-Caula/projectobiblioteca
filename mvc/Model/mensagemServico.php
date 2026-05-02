<?php

class mensagemServico
{
    private $conexao;
    private $mensagem;

    public function __construct(Conexao $conexao, Mensagem $mensagem)
    {
        $this->conexao = $conexao->conectar();
        $this->mensagem = $mensagem;
    }

    public function cadastrar()
    {
        $sql = "INSERT INTO mensagem (mensagem, usuario_id, tipo)
            VALUES (:m, :u, :t)";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(":m", $this->mensagem->__get("mensagem"));
        $stmt->bindValue(":u", $this->mensagem->__get("usuario_id"));
        $stmt->bindValue(":t", $this->mensagem->__get("tipo"));
        $stmt->execute();
    }
    #LISTAR
  public function listarMensagem($usuario_id)
{
    $sql = "SELECT m.*, u.nome, u.imagem
            FROM mensagem m
            JOIN usuarios u ON m.usuario_id = u.id
            WHERE m.usuario_id = :id
            ORDER BY m.id ASC";

    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':id', $usuario_id);
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_OBJ);
}
public function buscarId()
    {
        $query = "SELECT * FROM mensagem
                WHERE id = :id";
        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->mensagem->__get("id"));
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
 public function remover()
    {
        $remover = "DELETE FROM mensagem
                    WHERE id = :id";
        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->mensagem->__get('id'));
        $stmt->execute();
    }

    public function listarUsuariosComMensagem()
    {
        $sql = "SELECT DISTINCT u.id, u.nome, u.imagem
            FROM usuarios u
            JOIN mensagem m ON m.usuario_id = u.id
            ORDER BY u.nome ASC";

        $stmt = $this->conexao->prepare($sql);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
    public function listarMensagemPorUsuario($usuario_id)
    {
        $sql = "SELECT m.*, u.nome, u.imagem
            FROM mensagem m
            JOIN usuarios u ON m.usuario_id = u.id
            WHERE m.usuario_id = :id
            ORDER BY m.id ASC";

        $stmt = $this->conexao->prepare($sql);
        $stmt->bindValue(":id", $usuario_id);
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }
}
