<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Calificador de frases</title>
    <link rel="stylesheet" href="CSS/calificadorFrases.css">
</head>
<body>
    <h1>Calificador de frases</h1>
    
    <div class="contenedor">
         <?php

        $Frase = "Cree en tu corazon de guerrero, vibra alto como un unicornio exitoso y conquista el mundo aunque haya un dinosaurio comiendo pizza en tu camino";
        $nivelCringe = 0;
        $nivelCursi = 0 ;
        $nivelRandom = 0;

        $listaRandom = [
            "unicornio",
            "dinosaurio",
            "pizza",
            "hamster",
            "microondas",
            "marciano",
            "cactus",
            "zombie",
            "pirata",
            "espagueti"
            ];
        echo $Frase ;

        //echo str_word_count($Frase);

        foreach ($listaRandom as $palabra) {
            if (str_contains($Frase, $palabra)){
                $nivelRandom += 15;

            }
        }

        $listaCursi = [
        "amor",
        "corazon",
        "alma",
        "sueños",
        "esperanza",
        "felicidad",
        "destino",
        "luz",
        "sonrisa",
        "abrazo"
        ];

        foreach ($listaCursi as $palabra) {
            if (str_contains($Frase, $palabra)){
                $nivelCursi += 15;

            }
        }

        $listaCringe = [
        "guerrero",
        "vibra",
        "exitoso",
        "imparable",
        "mentalidad",
        "éxito",
        "disciplina",
        "ganador",
        "enfocate",
        "abundancia"
        ];

        foreach ($listaCringe as $palabra) {
            if (str_contains($Frase, $palabra)){
                $nivelCringe += 15;

            }
        }

        echo "<br>Nivel de cringe: ".$nivelCringe;
        echo "<br>Nivel de cursi: ".$nivelCursi;
        echo "<br>Nivel de random: ".$nivelRandom;

        ?>
    
</body>
</html>