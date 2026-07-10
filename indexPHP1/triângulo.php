<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Triângulo - GeoCalc</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>GeoCalc - Área do Triângulo</h1>

<?php
function validar($valor){ return isset($valor) && is_numeric($valor) && $valor > 0; }
function resultado($texto){ echo "<hr><h3>Resultado:</h3>$texto"; }
?>

<form method="POST">
<h2>Área do Triângulo</h2>
<input type="number" step="0.01" name="b" placeholder="Base" required>
<input type="number" step="0.01" name="h" placeholder="Altura" required>
<button type="submit">Calcular</button>
</form>

aqui

<p><a href="Index5.php" class="btn-voltar">← Voltar ao Menu</a></p>

</body>
</html>
