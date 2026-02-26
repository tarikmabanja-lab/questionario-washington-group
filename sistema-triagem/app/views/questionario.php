<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Questionário Washington Group</title>
    <style>
        body { font-family: Arial, sans-serif; max-width: 800px; margin: 0 auto; padding: 20px; }
        h1 { color: #333; }
        .pergunta { margin-bottom: 20px; padding: 15px; background: #f5f5f5; border-radius: 5px; }
        .pergunta h3 { margin-top: 0; }
        .opcoes { margin-left: 20px; }
        .opcao { margin: 10px 0; }
        .campo-nome { margin-bottom: 20px; padding: 15px; background: #e8f4f8; border-radius: 5px; }
        .campo-nome label { display: block; margin-bottom: 5px; font-weight: bold; }
        .campo-nome input { width: 100%; padding: 8px; border: 1px solid #ddd; border-radius: 4px; }
        button { background: #4CAF50; color: white; padding: 10px 20px; border: none; border-radius: 4px; cursor: pointer; }
        button:hover { background: #45a049; }
        .erro { background: #ffebee; color: #c62828; padding: 10px; border-radius: 4px; margin-bottom: 20px; }
    </style>
<body>

<h2>Questionário Washington Group</h2>

<form method="POST" action="<?= BASE_URL ?>processar">

        <div class="campo-nome">
            <label for="nome">Nome completo da pessoa:</label>
            <input type="text" name="nome" required>
        </div>
 <div class="pergunta">
<?php
$perguntas = [
"Você tem dificuldade para enxergar, mesmo usando óculos?",
"Você tem dificuldade para ouvir, mesmo usando aparelho auditivo?",
"Você tem dificuldade para andar ou subir escadas?",
"Você tem dificuldade para lembrar-se das coisas ou concentrar-se?",
"Você tem dificuldade para cuidar da sua própria higiene pessoal?"
];

foreach($perguntas as $index => $p) {
    $num = $index + 1;
    echo "<p>$p</p>";
    for($i=1; $i<=4; $i++) {
        $opcoes = [
            1 => "Não, nenhuma dificuldade",
            2 => "Sim, alguma dificuldade",
            3 => "Sim, muita dificuldade",
            4 => "Não consegue de forma alguma"
        ];
        echo "<input type='radio' name='p$num' value='$i' required> {$opcoes[$i]} <br>";
    }
}
?>
  </div>
<br>
<button type="submit">Enviar</button>
</form>

</body>
</html>