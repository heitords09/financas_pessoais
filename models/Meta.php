<?php
class Meta {
    private $id;
    private $usuario_id;
    private $nome;
    private $valor_objetivo;
    private $valor_atual;
    private $data_limite;

    public function __construct(
        $id = null,
        $usuario_id = 1,
        $nome = "",
        $valor_objetivo = 0.0,
        $valor_atual = 0.0,
        $data_limite = ""
    ) {
        $this->id = $id;
        $this->usuario_id = $usuario_id;
        $this->nome = $nome;
        $this->valor_objetivo = $valor_objetivo;
        $this->valor_atual = $valor_atual;
        $this->data_limite = $data_limite;
    }

    public function getId() { return $this->id; }
    public function getUsuarioId() { return $this->usuario_id; }
    public function getNome() { return $this->nome; }
    public function getValorObjetivo() { return $this->valor_objetivo; }
    public function getValorAtual() { return $this->valor_atual; }
    public function getDataLimite() { return $this->data_limite; }

    public function setNome($nome) { $this->nome = $nome; }
    public function setValorObjetivo($valor) { $this->valor_objetivo = $valor; }
    public function setValorAtual($valor) { $this->valor_atual = $valor; }
    public function setDataLimite($data) { $this->data_limite = $data; }
}
