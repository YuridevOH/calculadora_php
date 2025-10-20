<?php

$numero1 = filter_input(INPUT_POST, "numero1");
$numero2 = filter_input(INPUT_POST, "numero2");
$operacao = filter_input(INPUT_POST, "operacao");

$resultado = "";

if ($numero1 !== null && $numero2 !== null) {
    switch ($operacao) {
        case "+":
            $resultado = $numero1 + $numero2;
            break;
        case "-":
            $resultado = $numero1 - $numero2;
            break;
        case "*":
            $resultado = $numero1 * $numero2;
            break;
        case "/":
            if ($numero2 != 0) {
                $resultado = $numero1 / $numero2;
            } else {
                $resultado = "Erro: Divisão por zero!";
            }
            break;
        default:
            $resultado = "Operação inválida!";
            break;
    }
}
?>
<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            height: 100vh;
            margin: 0;
            background-image: url('meme1.jpeg');
            background-repeat: no-repeat;
            background-position: center;
            background-size: contain;
            background-attachment: fixed;
        }
        form {
            background-color: rgba(255, 255, 255, 0.9);
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.3); 
            max-width: 300px;
            width: 100%;
            box-sizing: border-box;
        }
        input, select {
            padding: 10px;
            margin: 5px 0;
            border: 1px solid #ddd;
            border-radius: 4px;
            width: calc(100% - 22px); 
        }
        .resultado {
            font-size: 1.5em;
            font-weight: bold;
            color: #007BFF;
            margin-top: 10px;
            padding: 10px;
            border: 1px solid #007BFF;
            border-radius: 4px;
            text-align: center;
            background-color: #f0f8ff;
        }
        label {
            display: block;
            margin-bottom: 5px;
        }
    </style>
</head>
<body>
    <form method="post">
        <label for="numero1">Número 1:</label>
        <input type="text" id="numero1" name="numero1" value="<?= htmlspecialchars($numero1); ?>" required><br>
        
        <label for="numero2">Número 2:</label>
        <input type="text" id="numero2" name="numero2" value="<?= htmlspecialchars($numero2); ?>" required><br>
        
        <label for="operacao">Operação:</label>
        <select id="operacao" name="operacao" required>
            <option value="+" <?= $operacao == "+" ? "selected" : ""; ?>>Adição</option>
            <option value="-" <?= $operacao == "-" ? "selected" : ""; ?>>Subtração</option>
            <option value="*" <?= $operacao == "*" ? "selected" : ""; ?>>Multiplicação</option>
            <option value="/" <?= $operacao == "/" ? "selected" : ""; ?>>Divisão</option>
        </select><br>
        
        <input type="submit" value="Calcular">
        
        <?php if ($resultado !== ""): ?>
            <div class="resultado"><?= htmlspecialchars($resultado); ?></div>
        <?php endif; ?>
    </form>
</body>
</html>
