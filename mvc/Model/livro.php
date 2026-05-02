<?php

class Livro {

    private $id;
    private $categoria;
    private $titulo;
    private $autor;
    private $quantidade;
    private $imagem;
    private $pdf;

    public function __get($atributo) {
        return $this->$atributo;
    }

    public function __set($atributo, $valor) {
        $this->$atributo = $valor;
    }
}

