
<?php

$planetas = [
    [
        "nombre" => "Mercurio",
        "descripcion" => "Es el planeta más cercano al Sol."
    ],
    [
        "nombre" => "Venus",
        "descripcion" => "Es similar a la Tierra en tamaño."
    ],
    [
        "nombre" => "Tierra",
        "descripcion" => "Es el planeta donde vivimos."
    ],
    [
        "nombre" => "Marte",
        "descripcion" => "Es conocido como el planeta rojo."
    ],
    [
        "nombre" => "Júpiter",
        "descripcion" => "Es el planeta más grande del sistema solar."
    ],
    [
        "nombre" => "Saturno",
        "descripcion" => "Es conocido por sus impresionantes anillos."
    ],
    [
        "nombre" => "Urano",
        "descripcion" => "Es un gigante helado que gira inclinado."
    ],
    [
        "nombre" => "Neptuno",
        "descripcion" => "Es el planeta más alejado del Sol."
    ]
];

$indice = $_GET["planeta"] ?? null;

if ($indice !== null && filter_var($indice, FILTER_VALIDATE_INT) !== false
    && $indice >= 0 && $indice < count($planetas)) {

    echo "<h1>" . htmlspecialchars($planetas[$indice]["nombre"]) . "</h1>";
    echo "<p>" . htmlspecialchars($planetas[$indice]["descripcion"]) . "</p>";

} else {
    echo "<p>Selecciona un índice válido entre 0 y 7.</p>";
}
