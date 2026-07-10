<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Esfera - GeoCalc</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>GeoCalc - Volume da Esfera</h1>

<?php
function validar($valor){ return isset($valor) && is_numeric($valor) && $valor > 0; }
function resultado($texto){ echo "<hr><h3>Resultado:</h3>$texto"; }
?>

<form method="POST">
<h2>Volume da Esfera</h2>
<input type="number" step="0.01" name="r" placeholder="Raio" required>
<button type="submit">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(validar($_POST['r'] ?? null)){
        $v = (4/3) * pi() * pow($_POST['r'],3);
        resultado("Fórmula: V = (4/3)πr³ <br> Volume: ".number_format($v,2,',','.')." cm³");
    } else { echo "<p style='color:red'>Preencha um raio válido.</p>"; }
}
?>

<p><a href="Index5.php" class="btn-voltar">← Voltar ao Menu</a></p>

</body>
</html>
