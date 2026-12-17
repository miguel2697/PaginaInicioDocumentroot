<?php
$lenguajes = [
        "PHP" => [
                "Year" => 1995,
                "descripcion" => "Desarrollo web en el servidor",
                "imagen" => "img/php.svg",
                "web" => "https://www.php.net"
        ], "Java" => [
                "Year" => 1995,
                "descripcion" => "Aplicaciones multiplataforma",
                "imagen" => "img/java.svg",
                "web" => "https://www.java.com"
        ],

        "Python" => [
                "Year" => 1991,
                "descripcion" => "Inteligencia artificial y automatización",
                "imagen" => "img/python.svg",
                "web" => "https://www.python.org"
        ],

        "JavaScript" => [
                "Year" => 1995,
                "descripcion" => "Aplicaciones web interactivas",
                "imagen" => "img/javascript.svg",
                "web" => "https://developer.mozilla.org/es/docs/Web/JavaScript"
        ],

        "C" => [
                "Year" => 1972,
                "descripcion" => "Programación de sistemas",
                "imagen" => "img/c.svg",
                "web" => "https://www.open-std.org/jtc1/sc22/wg14/"
        ],

        "Kotlin" => [
                "Year" => 2011,
                "descripcion" => "Aplicaciones Android y multiplataforma",
                "imagen" => "img/kotlin.svg",
                "web" => "https://kotlinlang.org"
        ]

];

$numeroLenguajes = count($lenguajes);

$tarjeta = "";


foreach ($lenguajes as $n_lang => $lenguaje) {
    $tarjeta .= <<<HTML

  <div class="col-4">
    <div class="card h-100">

        <img src="{$lenguaje["imagen"]}"
             alt="PHP"
             class="card-img-top w-25 mx-auto mt-3">

        <div class="card-body text-center d-flex flex-column">

            <h3 class="card-title">$n_lang</h3>

            <p class="card-text text-secondary">
                {$lenguaje["Year"]}
            </p>

            <p class="card-text">
                {$lenguaje["descripcion"]}
            </p>

            <a href="{$lenguaje["web"]}"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-primary mt-auto">
                Ir a web
            </a>

        </div>
    </div>
    </div>

HTML;


}


?>

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Mi catálogo de lenguajes</title>

    <link rel="stylesheet"
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css">
</head>

<body class="bg-light">

<!-- Presentación de resultados (Output) -->

<div class="container mt-4">

    <h1>Lenguajes de programación</h1>

    <p>Tenemos <?= $numeroLenguajes ?> lenguajes en nuestro catálogo.</p>

    <hr>

    <div class="row g-3">
        <?= $tarjeta ?>

    </div>

</body>
</html>
