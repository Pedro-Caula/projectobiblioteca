<?php

class Conexao
{
    private $host = 'localhost';
    private $dbname = 'emprestimo_pro';
    private $username = 'root';
    private $senha = '';

    public function conectar()
    {
        try {
            $conexao = new PDO("mysql:host=$this->host;dbname=$this->dbname", $this->username, $this->senha);
            return $conexao;
        } catch (\PDOException $erro) {
            echo "Erro na conexão " . $erro->getMessage();
        }
    }
}

?>
