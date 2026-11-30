Esercizio 8 — Il tuo primo catalogo
Gestione catalogo videogiochi

Crea un file esercizio8.php e scrivi un programma che:
1. Crei un array chiamato $videogiochi, contenente Minecraft, GTA V, FIFA e Fortnite.
2. Stampi il primo videogioco presente nell'array.
3. Stampi il terzo videogioco presente nell'array.
4. Aggiunga Rocket League alla fine dell'array.
5. Stampi il numero totale di videogiochi, utilizzando count().

<?php

$videogiochi = [
    'Minecraft',
    'GTA V',
    'FIFA',
    'Fortnite'
];

echo 'Primo videogioco: ' . $videogiochi[0] . "\n";
echo 'Terzo videogioco: ' . $videogiochi[2] . "\n";

$videogiochi[] = 'Rocket League';

echo 'Totale videogiochi: ' . count($videogiochi);