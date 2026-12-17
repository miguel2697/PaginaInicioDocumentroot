<?php
$lenguajes=[
        "PHP" => 1995,
    "Java" => 1995,
    "Python" => 1991,
    "JavaScript" => 1995,
    "C" => 1972,
    "Koitlin" => 2011,

];

$numeroLenguajes=count($lenguajes);

$tarjeta="";
$year_actual=date("Y");

foreach ($lenguajes as $position => $year) {
    $diff= $year_actual - $year;
    $tarjeta.=<<<HTML

   

<div class="col-4">
            <div class="card">
                <div class="card-body text-center">
                    <div class="display-6 text-primary">&lt;/&gt;</div>
                    <h3 class="card-title">$position</h3>
                    <p class="card-text text-secondary"> año de lanzamiento: $year</p>
                    <p class="card-text text-secondary"> años desde lanzamiento: $diff</p>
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

    <p>Tenemos <?=$numeroLenguajes?> lenguajes en nuestro catálogo.</p>

    <hr>

    <div class="row g-3">
    <?=$tarjeta?>

    </div>

</body>
</html>
