<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de edad</title>
    <link rel="stylesheet" href="CSS/tiempovivido.css">
</head>
<body>
    <h1>Calculadora de edad</h1>
    <div class="contenedor">
    <?php
    
    $edad=17;

    $dias = round($edad *365);
    $horas = round($dias * 24);
    $minutos = round($horas *60);
    $segundos = round($edad * 365 * 24 * 60 * 60);
    $semanas = round($edad * 52);
    $horasPantalla = round($dias * 3);

   
    echo "Usted ha vivido aproximadamente: <br>";
    echo $dias . " días <br>";
    echo $horas . " horas <br>";
    echo $minutos . " minutos <br>";
    echo $segundos . " segundos <br>";
    echo $semanas . " semanas <br>";
    echo $horasPantalla . " horas en pantalla <br>";

    
    ?>
    </div>
</body>
</html> 