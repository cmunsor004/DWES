<?php

// Inicialización de entorno
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

// Zona de declaracion de funciones
// Funciones debug
function dump($var){
    echo '<pre>'.print_r($var,1).'</pre>';
}

// Creas la funcion con la data
function getTableroMarkup($tableroData){
    $output = '';
    foreach($tableroData as $fila => $datosFila){
        foreach($datosFila as $columnaIndex => $tileType){
            $output .= '<div class="tile '.$tileType.'"></div>';
        }
    }   
    return $output;
    /*return '<div class="tile fuego"></div>
        <div class="tile fuego"></div>
        <div class="tile agua"></div>
        <div class="tile fuego"></div>
        <div class="tile fuego"></div>
        <div class="tile tierra"></div>
        <div class="tile fuego"></div>
        <div class="tile fuego"></div>
        <div class="tile agua"></div>
        <div class="tile tierra"></div>
        <div class="tile fuego"></div>
        <div class="tile fuego"></div>
        <div class="tile agua"></div>
        <div class="tile tierra"></div>
        <div class="tile fuego"></div>
        <div class="tile tierra"></div>
        <div class="tile fuego"></div>
        <div class="tile fuego"></div>
        <div class="tile agua"></div>
        <div class="tile tierra"></div>
        <div class="tile fuego"></div>';
        */
}

// Logica de negocio
// El tablero es un array bidimensional en el que cada fila contiene 12 palabras cuyos valores pueden ser:
// agua, fuego, tierra
$tablero =  [
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','tierra','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','hierba','fuego','fuego','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','tierra','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego',],
    ['agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego','agua','fuego','fuego',],    
];


// Logica de presentacion
$tableroMarkup = getTableroMarkup($tablero);


?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdn.simplecss.org/simple.min.css">
    <style>

        .contenedorTablero {
            width: 604px;
            height: 604px;
            border-radius: 5px;
            border: solid 2px grey;
            box-shadow: grey;
        }
        .tile {
            width: 50px;
            height: 50px;
            float: left;
            margin: 0;
            padding: 0;
            border-width: 0;
        }
        .fuego {
            background-color: red;
        }
        .tierra {
            background-color: brown;
        }
        .agua {
            background-color: blue;
        }
        .hierba  {
            background-color: green;
        }
    </style>
</head>
<body>
    <h1>Tablero de juego rol DWES</h1>
    <div class="contenedorTablero">
        <?php echo $tableroMarkup; ?>
    </div>
</body>
</html>