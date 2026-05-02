<?php

class EmprestimoServico
{

    private $conexao;
    private $emprestimo;

    public function __construct($conexao, $emprestimo)
{
    // Se for objeto Conexao, conecta
    if ($conexao instanceof Conexao) {
        $this->conexao = $conexao->conectar();
    } else {
        // Se já for PDO, usa direto
        $this->conexao = $conexao;
    }

    $this->emprestimo = $emprestimo;
}

   
    public function solicitar()
    {
        
        // verificar se livro já está emprestado
        $query = "SELECT * FROM emprestimos 
                  WHERE livro_id = :livro 
                  AND status = 'aprovado'";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":livro", $this->emprestimo->__get("livro_id"));
        $stmt->execute();

        if ($stmt->rowCount() > 0) {
            return "Livro já emprestado!";
        }
        //  Limite de 5 dias
        $dataE = strtotime($this->emprestimo->__get("data_emprestimo"));
        $dataD = strtotime($this->emprestimo->__get("data_devolucao"));

        $dias = ($dataD - $dataE) / (60 * 60 * 24);

        if ($dias > 5) {
            return "O empréstimo só pode ser no máximo 5 dias!";
        }
        // verificar se usuário já tem empréstimo ativo
if ($this->usuarioTemEmprestimoAtivo($this->emprestimo->__get("usuario_id"))) {
    return "Você já tem um empréstimo ativo!";
}

        $query = "INSERT INTO emprestimos
        (usuario_id, livro_id, data_emprestimo, data_devolucao, status)
        VALUES (:u, :l, :de, :dd, 'pendente')";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":u", $this->emprestimo->__get("usuario_id"));
        $stmt->bindValue(":l", $this->emprestimo->__get("livro_id"));
        $stmt->bindValue(":de", $this->emprestimo->__get("data_emprestimo"));
        $stmt->bindValue(":dd", $this->emprestimo->__get("data_devolucao"));


        $stmt->execute();


        return "Solicitado com sucesso!";
    }
    // verificar se usuário já tem empréstimo ativo
public function usuarioTemEmprestimoAtivo($usuario_id)
{
    $query = "SELECT * FROM emprestimos 
              WHERE usuario_id = :u 
              AND status = 'aprovado'";

    $stmt = $this->conexao->prepare($query);
    $stmt->bindValue(":u", $usuario_id);
    $stmt->execute();

    return $stmt->rowCount() > 0;
}

    // LISTAR POR USUÁRIO
    public function listarUsuario()
    {
        $query = "SELECT e.*, l.titulo 
                  FROM emprestimos e
                  JOIN livros l ON l.id = e.livro_id
                  WHERE usuario_id = :u";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":u", $this->emprestimo->__get("usuario_id"));
        $stmt->execute();

        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    // LISTAR TODOS (ADMIN)
    public function listarTodos()
    {
        $query = "SELECT e.*, u.nome, l.titulo
                  FROM emprestimos e
                  JOIN usuarios u ON u.id = e.usuario_id
                  JOIN livros l ON l.id = e.livro_id";

        $stmt = $this->conexao->query($query);
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }

    //  APROVAR
    public function aprovar()
    {
        $query = "UPDATE emprestimos 
                SET status = 'aprovado' 
                WHERE id = :id";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->emprestimo->__get("id"));
        $stmt->execute();
    }

    // CANCELAR
    public function cancelar()
    {
        $query = "UPDATE emprestimos 
                  SET status = 'cancelado' 
                  WHERE id = :id";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->emprestimo->__get("id"));
        $stmt->execute();
    }
    // verificar imprestimo
    public function livroEmprestado($livro_id)
    {
        $query = "SELECT * FROM emprestimos 
              WHERE livro_id = :livro 
              AND status = 'aprovado'
              AND (status = 'aprovado' OR status = 'pendente')";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":livro", $livro_id);
        $stmt->execute();

        return $stmt->rowCount() > 0;
    }
    // devolver imprestimo
    public function devolver()
    {
        $query = "UPDATE emprestimos 
              SET status = 'devolvido' 
              WHERE id = :id";

        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->emprestimo->__get("id"));
        $stmt->execute();
    }
    public function buscarId()
    {
        $query = "SELECT * FROM emprestimos
                WHERE id = :id";
        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->emprestimo->__get("id"));
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }
 public function remover()
    {
        $remover = "DELETE FROM emprestimos
                    WHERE id = :id";
        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->emprestimo->__get('id'));
        $stmt->execute();
    }
    // pesquisa
    public function pesquisarEmprestimo() {

    $query = "SELECT e.*, u.nome as usuario, l.titulo as livro
              FROM emprestimos e
              JOIN usuarios u ON e.usuario_id = u.id
              JOIN livros l ON e.livro_id = l.id
              WHERE u.nome LIKE :busca
                 OR l.titulo LIKE :busca";

    $stmt = $this->conexao->prepare($query);
    $stmt->bindValue(":busca", "%" . $this->emprestimo->__get("busca") . "%");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_OBJ);
}
    public function totalEmprestimos()
{
    $query = "SELECT COUNT(*) as total FROM emprestimos";

    $stmt = $this->conexao->prepare($query);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_OBJ)->total;
}

}
