<!DOCTYPE html>
<html lang="pt-br">
<head>
<meta charset="UTF-8">
<title>GeoCalc</title>
<link rel="stylesheet" href="style.css">
</head>
<body>

<h1>GeoCalc - Calculadora Geométrica</h1>

<div class="menu-container">
    <a class="menu-item" href="quadrado.php"><h3>📐 Quadrado</h3><p>Área do Quadrado</p></a>
    <a class="menu-item" href="Retângulo.php"><h3>▭ Retângulo</h3><p>Área do Retângulo</p></a>
    <a class="menu-item" href="triângulo.php"><h3>△ Triângulo</h3><p>Área do Triângulo</p></a>
    <a class="menu-item" href="círculo.php"><h3>● Círculo</h3><p>Área do Círculo</p></a>
    <a class="menu-item" href="trapézio.php"><h3>⊢ Trapézio</h3><p>Área do Trapézio</p></a>
    <a class="menu-item" href="cubo.php"><h3>⬚ Cubo</h3><p>Volume do Cubo</p></a>
    <a class="menu-item" href="paralelepipedo.php"><h3>⬛ Paralelepípedo</h3><p>Volume do Paralelepípedo</p></a>
    <a class="menu-item" href="cilindro.php"><h3>⌕ Cilindro</h3><p>Volume do Cilindro</p></a>
    <a class="menu-item" href="cone.php"><h3>🔺 Cone</h3><p>Volume do Cone</p></a>
    <a class="menu-item" href="esfera.php"><h3>◯ Esfera</h3><p>Volume da Esfera</p></a>
</div>

</body>
</html>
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

<h1>GeoCalc - Calculadora Geométrica</h1>

<?php
function validar($valor){
    return isset($valor) && is_numeric($valor) && $valor > 0;
}

function resultado($texto){
    echo "<hr><h3>Resultado:</h3>$texto";
}
?>

<!-- 1. Quadrado -->
<form method="POST">
<h2>Área do Quadrado</h2>
<input type="number" step="0.01" name="lado" placeholder="Lado">
<button name="calc" value="quadrado">Calcular</button>
</form>

<!-- 2. Retângulo -->
<form method="POST">
<h2>Área do Retângulo</h2>
<input type="number" step="0.01" name="b" placeholder="Base">
<input type="number" step="0.01" name="h" placeholder="Altura">
<button name="calc" value="retangulo">Calcular</button>
</form>

<!-- 3. Triângulo -->
<form method="POST">
<h2>Área do Triângulo</h2>
<input type="number" step="0.01" name="b" placeholder="Base">
<input type="number" step="0.01" name="h" placeholder="Altura">
<button name="calc" value="triangulo">Calcular</button>
</form>

<!-- 4. Círculo -->
<form method="POST">
<h2>Área do Círculo</h2>
<input type="number" step="0.01" name="r" placeholder="Raio">
<button name="calc" value="circulo">Calcular</button>
</form>

<!-- 5. Trapézio -->
<form method="POST">
<h2>Área do Trapézio</h2>
<input type="number" step="0.01" name="B" placeholder="Base maior">
<input type="number" step="0.01" name="b" placeholder="Base menor">
<input type="number" step="0.01" name="h" placeholder="Altura">
<button name="calc" value="trapezio">Calcular</button>
</form>

<!-- 6. Cubo -->
<form method="POST">
<h2>Volume do Cubo</h2>
<input type="number" step="0.01" name="a" placeholder="Aresta">
<button name="calc" value="cubo">Calcular</button>
</form>

<!-- 7. Paralelepípedo -->
<form method="POST">
<h2>Volume do Paralelepípedo</h2>
<input type="number" step="0.01" name="c" placeholder="Comprimento">
<input type="number" step="0.01" name="l" placeholder="Largura">
<input type="number" step="0.01" name="h" placeholder="Altura">
<button name="calc" value="paralelepipedo">Calcular</button>
</form>

<!-- 8. Cilindro -->
<form method="POST">
<h2>Volume do Cilindro</h2>
<input type="number" step="0.01" name="r" placeholder="Raio">
<input type="number" step="0.01" name="h" placeholder="Altura">
<button name="calc" value="cilindro">Calcular</button>
</form>

<!-- 9. Cone -->
<form method="POST">
<h2>Volume do Cone</h2>
<input type="number" step="0.01" name="r" placeholder="Raio">
<input type="number" step="0.01" name="h" placeholder="Altura">
<button name="calc" value="cone">Calcular</button>
</form>

<!-- 10. Esfera -->
<form method="POST">
<h2>Volume da Esfera</h2>
<input type="number" step="0.01" name="r" placeholder="Raio">
<button name="calc" value="esfera">Calcular</button>
</form>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    switch($_POST['calc']) {

        case "quadrado":
            if(validar($_POST['lado'])){
                $l = $_POST['lado'];
                $area = pow($l,2);
                resultado("Fórmula: A = l² <br> Área: ".number_format($area,2,',','.')." cm²");
            }
        break;

        case "retangulo":
            if(validar($_POST['b']) && validar($_POST['h'])){
                $area = $_POST['b'] * $_POST['h'];
                resultado("Fórmula: A = b × h <br> Área: ".number_format($area,2,',','.')." cm²");
            }
        break;

        case "triangulo":
            if(validar($_POST['b']) && validar($_POST['h'])){
                $area = ($_POST['b'] * $_POST['h']) / 2;
                resultado("Fórmula: A = (b × h)/2 <br> Área: ".number_format($area,2,',','.')." cm²");
            }
        break;

        case "circulo":
            if(validar($_POST['r'])){
                $area = pi() * pow($_POST['r'],2);
                resultado("Fórmula: A = πr² <br> Área: ".number_format($area,2,',','.')." cm²");
            }
        break;

        case "trapezio":
            if(validar($_POST['B']) && validar($_POST['b']) && validar($_POST['h'])){
                $area = (($_POST['B'] + $_POST['b']) * $_POST['h']) / 2;
                resultado("Fórmula: A = ((B+b)×h)/2 <br> Área: ".number_format($area,2,',','.')." cm²");
            }
        break;

        case "cubo":
            if(validar($_POST['a'])){
                $v = pow($_POST['a'],3);
                resultado("Fórmula: V = a³ <br> Volume: ".number_format($v,2,',','.')." cm³");
            }
        break;

        case "paralelepipedo":
            if(validar($_POST['c']) && validar($_POST['l']) && validar($_POST['h'])){
                $v = $_POST['c'] * $_POST['l'] * $_POST['h'];
                resultado("Fórmula: V = c×l×h <br> Volume: ".number_format($v,2,',','.')." cm³");
            }
        break;

        case "cilindro":
            if(validar($_POST['r']) && validar($_POST['h'])){
                $v = pi() * pow($_POST['r'],2) * $_POST['h'];
                resultado("Fórmula: V = πr²h <br> Volume: ".number_format($v,2,',','.')." cm³");
            }
        break;

        case "cone":
            if(validar($_POST['r']) && validar($_POST['h'])){
                $v = (pi() * pow($_POST['r'],2) * $_POST['h']) / 3;
                resultado("Fórmula: V = (πr²h)/3 <br> Volume: ".number_format($v,2,',','.')." cm³");
            }
        break;

        case "esfera":
            if(validar($_POST['r'])){
                $v = (4/3) * pi() * pow($_POST['r'],3);
                resultado("Fórmula: V = (4/3)πr³ <br> Volume: ".number_format($v,2,',','.')." cm³");
            }
        break;

        default:
            echo "<p style='color:red'>Preenche direito essa porcaria aí.</p>";
    }
}
?>

</body>
</html>



