<?php
class Transacao {
    private $id;
    private $usuario_id;
    private $categoria_id;
    private $tipo;
    private $descricao;
    private $valor;
    private $data;

    public function __construct(
        $id = null,
        $usuario_id = 1,
        $categoria_id = null,
        $tipo = "D",
        $descricao = "",
        $valor = 0.0,
        $data = ""
    ) {
        $this->id = $id;
        $this->usuario_id = $usuario_id;
        $this->categoria_id = $categoria_id;
        $this->tipo = $tipo;
        $this->descricao = $descricao;
        $this->valor = $valor;
        $this->data = $data;
    }

    public function getId() { return $this->id; }
    public function getUsuarioId() { return $this->usuario_id; }
    public function getCategoriaId() { return $this->categoria_id; }
    public function getTipo() { return $this->tipo; }
    public function getDescricao() { return $this->descricao; }
    public function getValor() { return $this->valor; }
    public function getData() { return $this->data; }

    public function setCategoriaId($categoria_id) { $this->categoria_id = $categoria_id; }
    public function setTipo($tipo) { $this->tipo = $tipo; }
    public function setDescricao($descricao) { $this->descricao = $descricao; }
    public function setValor($valor) { $this->valor = $valor; }
    public function setData($data) { $this->data = $data; }
}
