<?php
class Categoria {
    private $id;
    private $nome;
    private $tipo;

    public function __construct($id = null, $nome = "", $tipo = "D") {
        $this->id = $id;
        $this->nome = $nome;
        $this->tipo = $tipo;
    }

    public function getId() { return $this->id; }
    public function getNome() { return $this->nome; }
    public function getTipo() { return $this->tipo; }

    public function setNome($nome) { $this->nome = $nome; }
    public function setTipo($tipo) { $this->tipo = $tipo; }
}
