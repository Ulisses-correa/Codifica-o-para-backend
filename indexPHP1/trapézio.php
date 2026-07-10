<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>Trapézio - GeoCalc</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>GeoCalc - Área do Trapézio</h1>

<?php
function validar($valor){ return isset($valor) && is_numeric($valor) && $valor > 0; }
function resultado($texto){ echo "<hr><h3>Resultado:</h3>$texto"; }
?>

<form method="POST">
<h2>Área do Trapézio</h2>
<input type="number" step="0.01" name="B" place="Base maior" required>
<input type="number" step="0.01" name="b" placeholder="Base menor" required>
<input type="number" step="0.01" name="h" placeholder="Altura" required>
<button type="submit">Calcular</button>
</form>


aqui
<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    if(validar($_POST['B'] ?? null) && validar($_POST['b'] ?? null) && validar($_POST['h'] ?? null)){
        $area = (($_POST['B'] + $_POST['b']) * $_POST['h']) / 2;
        resultado("Fórmula: A = ((B+b)×h)/2 <br> Área: ".number_format($area,2,',','.')." cm²");
    } else { echo "<p style='color:red'>Preencha valores válidos.</p>"; }
}
?>

<p><a href="Index5.php" class="btn-voltar">← Voltar ao Menu</a></p>

</body>
</html>
