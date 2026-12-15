<?php

class Libro
{
    public $titulo;
    public $autor;
    public $isbn;


    //constructor
    public function __construct($titulo, $autor, $isbn){
        $this ->titulo = $titulo;
        $this ->autor = $autor;
        $this ->isbn = $isbn;
    }

    //destructor
    public function __destruct(){
        echo "Libro cerrado: {$this->titulo}<br>";
        echo "Libro cerrado: {$this->autor}<br>";
        echo "Libro cerrado: {$this->isbn}<br>";
    }

    //getters
    public function getTitulo() {
        return $this->titulo;
    }
    public function getAutor() {
        return $this->autor;
    }
    public function getIsbn() {
        return $this->isbn;
    }


    //setters
    public function setTitulo($titulo){
        $this->titulo = $titulo;
    }
    public function setAutor($autor){
        $this->autor = $autor;
    }
    public function setIsbn($isbn){
        $this->isbn = $isbn;
    }
}

?>