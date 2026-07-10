<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Paralelepípedo - GeoCalc</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>GeoCalc - Volume do Paralelepípedo</h1>

<?php
function validar($valor){ return isset($valor) && is_numeric($valor) && $valor > 0; }
function resultado($texto){ echo "<hr><h3>Resultado:</h3>$texto"; }
?>

<form method="POST">
<h2>Volume do Paralelepípedo</h2>
<input type="number" step="0.01" name="c" placeholder="Comprimento" required>
<input type="number" step="0.01" name="l" placeholder="Largura" required>
<input type="number" step="0.01" name="h" placeholder="Altura" required>
<button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(validar($_POST['c'] ?? null) && validar($_POST['l'] ?? null) && validar($_POST['h'] ?? null)){
        $v = $_POST['c'] * $_POST['l'] * $_POST['h'];
        resultado("Fórmula: V = c×l×h <br> Volume: ".number_format($v,2,',','.')." cm³");
    } else { echo "<p style='color:red'>Preencha valores válidos.</p>"; }
}
?>

<p><a href="Index5.php" class="btn-voltar">← Voltar ao Menu</a></p>

</body>
</html>
|