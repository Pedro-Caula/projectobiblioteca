<?php
class Reselva {
    private $id;
    private $usuario_id;
    private $livro_id;
     private $livro;
    private $data_reselva;
    private $status;

    public function __get($atributo){
        return $this->$atributo;
    }

    public function __set($atributo, $valor){
        $this->$atributo = $valor;
    }
}
?>