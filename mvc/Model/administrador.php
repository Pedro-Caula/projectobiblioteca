<?php
class Administrador {

    private $id;
    private $nome;
    private $email;
    private $senha;
    private $imagem;

    public function __get($attr){
        return $this->$attr;
    }

    public function __set($attr, $value){
        $this->$attr = $value;
    }
}