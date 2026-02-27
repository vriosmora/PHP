<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calculadora de IMC</title>
    <link rel="stylesheet" href="CSS/calcuIMC.css">
</head>
<body>
    <H1>Calculadora de IMC</H1>
    <div class="contenedor">
    <?php

  
        $peso = 70;
        $altura = 1.70;
        $IMC = $peso / ($altura^2);

        echo $peso . " peso <br>";
        echo $altura . " altura <br>";
        echo $IMC . " IMC <br>";
        

        if ($IMC < 18.5) {
            echo "Su nivel de IMC es bajo peso";
        }
        else if ($IMC >= 18.5 && $IMC < 24.9 ) {
            echo "Su nivel de IMC es normal";
        }
        else if ($IMC >= 25 && $IMC < 29.9 ) {
            echo "Su nivel de IMC es de sobrepeso";
        }
        else if ($IMC >= 30) {
            echo "Su nivel de IMC es obesidad";
        }


        
    ?>

     </div>
</body>
</html>