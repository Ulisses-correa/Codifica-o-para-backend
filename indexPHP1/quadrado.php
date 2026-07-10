<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>GeoCalc</title>
<link rel="stylesheet" href=style.css>">
<style>
body { font-family: Arial; margin: 20px; }
form { margin-bottom: 30px; padding: 10px; border: 1px solid #ccc; }
h2 { margin-top: 40px; }
</style>
</head>
<body>

<h1>GeoCalc - Área do Quadrado</h1>

<?php
function validar($valor){
    return isset($valor) && is_numeric($valor) && $valor > 0;
}

function resultado($texto){
    echo "<hr><h3>Resultado:</h3>$texto";
}
?>

<form method="POST">
<h2>Área do Quadrado</h2>
<input type="number" step="0.01" name="lado" placeholder="Lado" required>
<button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(validar($_POST['lado'] ?? null)){
        $l = $_POST['lado'];
        $area = pow($l,2);
        resultado("Fórmula: A = l² <br> Área: ".number_format($area,2,',','.')." cm²");
    } else {
        echo "<p style='color:red'>Preencha um valor válido para o lado.</p>";
    }
}
?>

<p><a href="Index5.php" class="btn-voltar">← Voltar ao Menu</a></p>

</body>
</html>