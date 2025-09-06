<!DOCTYPE html>
<html lang="pt-BR">
<head>
    <meta charset="UTF-8">
    <title>Resultado</title>
</head>
<body>
    <h2>Resultado do Aluno</h2>

    <?php
    if ($_SERVER["REQUEST_METHOD"] == "POST") {
        $nome = $_POST['nome'];
        $matricula = $_POST['matricula'];
        $nota1 = floatval($_POST['nota1']);
        $nota2 = floatval($_POST['nota2']);

        $media = ($nota1 + $nota2) / 2;
        $status = "";

        if ($media >= 7) {
            $status = "Aprovado";
        } elseif ($media >= 4) {
            $status = "Prova Final";
        } else {
            $status = "Reprovado";
        }

        echo "<p><strong>Nome:</strong> $nome</p>";
        echo "<p><strong>Matrícula:</strong> $matricula</p>";
        echo "<p><strong>Média:</strong> " . number_format($media, 2, ',', '.') . "</p>";
        echo "<p><strong>Status:</strong> $status</p>";
    } else {
        echo "<p>Os dados não foram enviados corretamente.</p>";
    }
    ?>

    <br>
    <a href="formulario.html">Voltar ao formulário</a>
</body>
</html>
