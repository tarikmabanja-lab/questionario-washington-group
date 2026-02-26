<?php

class Pessoa {

    private $arquivo;

    public function __construct() {
        $this->arquivo = __DIR__ . "/../../dados.json";
    }

    public function salvar($dados) {

        if (!file_exists($this->arquivo)) {
            file_put_contents($this->arquivo, json_encode([]));
        }

        $conteudo = file_get_contents($this->arquivo);
        $registros = json_decode($conteudo, true);

        if (!$registros) {
            $registros = [];
        }

        $registros[] = $dados;

        file_put_contents($this->arquivo, json_encode($registros, JSON_PRETTY_PRINT));
    }

    public function listar() {

        if (!file_exists($this->arquivo)) {
            return [];
        }

        $conteudo = file_get_contents($this->arquivo);
        $registros = json_decode($conteudo, true);

        return $registros ?: [];
    }
}