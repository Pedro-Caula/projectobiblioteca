<?php
class UsuarioServico {

    private $conexao;
    private $usuario;

    public function __construct($conexao, $usuario){
        $this->conexao = $conexao->conectar();
        $this->usuario = $usuario;
    }

    public function cadastrar(){

    $insercao = "INSERT INTO usuarios (nome, email, senha, imagem) 
                 VALUES (:n, :e, :s, :img)";

    $stmt = $this->conexao->prepare($insercao);

    $stmt->bindValue(':n', $this->usuario->__get('nome'));
    $stmt->bindValue(':e', $this->usuario->__get('email'));
    $stmt->bindValue(':s', password_hash($this->usuario->__get('senha'), PASSWORD_DEFAULT));
    $stmt->bindValue(':img', $this->usuario->__get('imagem'));

    return $stmt->execute();
}
     public function listarUsuario()
    {
        $selecionar = "SELECT * FROM usuarios
                            ORDER BY id desc";
        $stmt = $this->conexao->prepare($selecionar);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }


    #FUNCAO EDITAR
    public function buscarId()
    {
        $query = "SELECT * FROM usuarios
                WHERE id = :id";
        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":id", $this->usuario->__get("id"));
        $stmt->execute();
        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    public function editar()
    {
        $query = "UPDATE usuarios
        SET nome =:nome, email = :email, senha=:s
        WHERE id = :id";
        $stmt = $this->conexao->prepare($query);
        $stmt->bindValue(":n", $this->usuario->__get("nome"));
        $stmt->bindValue(":e", $this->usuario->__get("email"));
        $stmt->bindValue(":s", $this->usuario->__get("senha"));
        $stmt->bindValue(':img', $this->usuario->__get('imagem'));
        $stmt->bindValue(":id", $this->usuario->__get("id"));
        return $stmt->execute();
    }

    #FUNCAO EXCLUIR
    public function remover()
    {
        $remover = "DELETE FROM usuarios
                    WHERE id = :id";
        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->usuario->__get('id'));
        $stmt->execute();
    }
     #FUNCAO EXCLUIR usuario
    public function removerUs()
    {
        $remover = "DELETE FROM usuarios
                    WHERE id = :id";
        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->usuario->__get('id'));
        $stmt->execute();
    }

   public function login(){
    $sql = "SELECT * FROM usuarios WHERE email = :e";
    
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':e', $this->usuario->__get('email'));
    
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user){
        if(password_verify($this->usuario->__get('senha'), $user['senha'])){
            return $user;
        } else {
            return false;
        }
    }

    return false;
}
public function pesquisarUsuario() {

    $query = "SELECT * FROM usuarios
              WHERE nome LIKE :busca
              OR email LIKE :busca
              ORDER BY id DESC";

    $stmt = $this->conexao->prepare($query);
    $stmt->bindValue(":busca", "%" . $this->usuario->__get("nome") . "%");
    $stmt->execute();

    return $stmt->fetchAll(PDO::FETCH_OBJ);
}
 public function totalUsuarios()
{
    $query = "SELECT COUNT(*) as total FROM usuarios";

    $stmt = $this->conexao->prepare($query);
    $stmt->execute();

    return $stmt->fetch(PDO::FETCH_OBJ)->total;
}

}