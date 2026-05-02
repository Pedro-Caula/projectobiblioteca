<?php
class Categoria
{
    private $id;
    private $nome;

    public function __set($atributo, $valor)
    {
        $this->$atributo = $valor;
    }
    public function __get($valor)
    {
        return $this->$valor;
    }
}
?>