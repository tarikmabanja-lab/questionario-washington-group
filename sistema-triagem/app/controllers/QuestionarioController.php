<?php
require_once __DIR__ . "/../models/Pessoa.php";

class QuestionarioController {

    public function index() {
          require __DIR__ . "/../views/questionario.php";
    }

    public function processar() {

        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            header("Location: " . BASE_URL . "questionario");
            exit;
        }

        $nome = $_POST['nome'] ?? '';

        if (empty($nome)) {
            echo "Nome é obrigatório!";
            exit;
        }

        $respostas = [
            $_POST['p1'],
            $_POST['p2'],
            $_POST['p3'],
            $_POST['p4'],
            $_POST['p5']
        ];

        // Critério Washington Group
        $temDeficiencia = false;

        foreach ($respostas as $r) {
            if ($r >= 3) {
                $temDeficiencia = true;
                break;
            }
        }

        $resultado = $temDeficiencia ? "Com deficiência" : "Sem deficiência";

        $dados = [
            "nome" => $nome,
            "data" => date("Y-m-d H:i:s"),
            "respostas" => $respostas,
            "resultado" => $resultado
        ];

        $model = new Pessoa();
        $model->salvar($dados);

        session_start();
        $_SESSION['resultado'] = $dados;

        header("Location: " . BASE_URL . "resultado");
    }

    public function resultado() {
        session_start();
        $dados = $_SESSION['resultado'] ?? null;
       require __DIR__ . "/../views/resultado.php";
    }

    public function listar() {
        $model = new Pessoa();
        $pessoas = $model->listar();
       require __DIR__ . "/../views/pessoas.php";
    }
}