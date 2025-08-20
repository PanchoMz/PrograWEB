<style>
    .color {
        color: lightblue;
    }
    .color2 {
        color: lightcoral;
    }
    .footer{
        font-weight: bold;
        font-size: large;
        color: yellow;
    }
</style>


<?php
        $nombres = array("Bruno", "Gabriel", "Francisco", "Luciano", "Martin");
        $perros = array("Luna", "Rocky", "Max", "Bella", "Charlie");
        foreach($nombres as $nombre) {
            echo "<h1>$nombre. <br><h1>";
        }

        function randomName($array){
            $randomIndex = rand(0, count($array) - 1);
            echo "<h2 class='color'>$array[$randomIndex]. <br><h2>";
        }
        randomName($nombres);
        randomName($perros);

        $datos = array(
            'Argentina' => array('Capital' => 'Buenos Aires', 'Población' => '45 millones'),
            'España' => array('Capital' => 'Madrid', 'Población' => '47 millones'),
            'Francia' => array('Capital' => 'París', 'Población' => '67 millones'),
            'Italia' => array('Capital' => 'Roma', 'Población' => '60 millones')
        );
        
        // Acceder a los valores del array multidimensional
        foreach ($datos as $pais => $info) {
            echo "<h3 class='color2'>El país es $pais, su capital es {$info['Capital']} y su población es {$info['Población']}.</h3>";
        }

        // While con if
        $contador = 1;
        while ($contador <= 5) {
            if ($contador % 2 == 0) { // Verifica si el número es par
                echo "<p>$contador es un número par.</p>";
            }
            else {
                echo "<p>$contador es un número impar.</p>";
            }
            $contador++;
        }

        // For con if
        for ($i = 1; $i <= 5; $i++) {
            if ($i % 2 != 0) { // Verifica si el número es impar
                echo "<p>$i es un número impar.</p>";
            }
        }

        // Do-while con if
        $contadorDoWhile = 1;
        do {
            if ($contadorDoWhile == 3) { // Verifica si el número es igual a 3
                echo "<p>$contadorDoWhile es igual a 3.</p>";
            }
            $contadorDoWhile++;
        } while ($contadorDoWhile <= 5);

        echo "<form method='GET'>
                <input type='number' name='numero' id='numero' placeholder='Ingresa un numero' min='1' max='12'>
                <input type='submit' value='Enviar'>
            </form>";
            
        if (isset($_GET['numero'])) {
            $numero = $_GET['numero'];
            $meses = [
                1 => "Enero",
                2 => "Febrero",
                3 => "Marzo",
                4 => "Abril",
                5 => "Mayo",
                6 => "Junio",
                7 => "Julio",
                8 => "Agosto",
                9 => "Septiembre",
                10 => "Octubre",
                11 => "Noviembre",
                12 => "Diciembre"
            ];

            if (array_key_exists($numero, $meses)) {
                echo "<p>El mes correspondiente al número $numero es: " . $meses[$numero] . ".</p>";
            } else {
                echo "<p>Número inválido. Por favor, ingresa un número entre 1 y 12.</p>";
            }

            echo "<p class = 'footer'> Inspired by @gabiGol</p>";
        }
?>