Esercizio 9 — Catalogo con foreach
Catalogo videogiochi

Crea un file chiamato esercizio9.php.

Parte 1 — Preparazione

Dichiara un array $videogiochi contenente questi cinque titoli:
- Minecraft
- GTA V
- FIFA
- Fortnite
- Rocket League

Parte 2 — Ciclo foreach

Utilizza un ciclo foreach per stampare ogni videogioco preceduto dalla scritta Videogioco:.

<?php

$videogiochi = [
    'Minecraft',
    'GTA V',
    'FIFA',
    'Fortnite',
    'Rocket League'
];

foreach ($videogiochi as $gioco) {
    echo 'Videogioco: ' . $gioco . "\n";
}