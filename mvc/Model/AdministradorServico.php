<?php
class AdministradorServico {

    private $conexao;
    private $administrador;

    public function __construct($conexao, $administrador){
        $this->conexao = $conexao->conectar();
        $this->administrador = $administrador;
    }

     public function cadastrar(){
          $insercao = "INSERT INTO administrador (nome, email, senha, imagem)
                VALUES (:n, :e, :s, :img)";

        $stmt = $this->conexao->prepare($insercao);
        $stmt->bindValue(':n', $this->administrador->__get('nome'));
        $stmt->bindValue(':e', $this->administrador->__get('email'));

        // senha criptografada
        $stmt->bindValue(':s', password_hash($this->administrador->__get('senha'), PASSWORD_DEFAULT));
        $stmt->bindValue(':img', $this->administrador->__get('imagem'));
        return $stmt->execute();
    }
      public function listarAdmin()
    {
        $selecionar = "SELECT * FROM administrador
                            ORDER BY id desc";
        $stmt = $this->conexao->prepare($selecionar);
        $stmt->execute();
        return $stmt->fetchAll(PDO::FETCH_OBJ);
    }


    #FUNCAO EDITAR
    public function buscarPorId() {

        $remover = "SELECT * FROM administrador WHERE id = :id";

        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->administrador->__get("id"));
        $stmt->execute();

        return $stmt->fetch(PDO::FETCH_OBJ);
    }

    // EDITAR
   public function editar()
{
    $query = "UPDATE administrador SET 
        nome = :nome,
        email = :email,
        senha = :senha,
        imagem = :imagem
    WHERE id = :id";

    $stmt = $this->conexao->prepare($query);

    $stmt->bindValue(":nome", $this->administrador->__get("nome"));
    $stmt->bindValue(":email", $this->administrador->__get("email"));
   $senha = $this->administrador->__get("senha");

// só criptografa se for nova
if (!empty($senha)) {
    $senha = password_hash($senha, PASSWORD_DEFAULT);
}

$stmt->bindValue(":senha", $senha);
    $stmt->bindValue(":imagem", $this->administrador->__get("imagem"));
    $stmt->bindValue(":id", $this->administrador->__get("id"));

    return $stmt->execute();
}



    #FUNCAO EXCLUIR
    public function remover()
    {
        $remover = "DELETE FROM administrador
                    WHERE id = :id";
        $stmt = $this->conexao->prepare($remover);
        $stmt->bindValue(":id", $this->administrador->__get('id'));
        $stmt->execute();
    }

   public function login(){
    $sql = "SELECT * FROM administrador WHERE email = :e";
    
    $stmt = $this->conexao->prepare($sql);
    $stmt->bindValue(':e', $this->administrador->__get('email'));
    
    $stmt->execute();

    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    if($user){
        if(password_verify($this->administrador->__get('senha'), $user['senha'])){
            return $user;
        } else {
            return false;
        }
    }

    return false;
}
}