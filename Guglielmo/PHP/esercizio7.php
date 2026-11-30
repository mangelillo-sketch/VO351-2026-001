Esercizio 7 — Magazzino con while
Immagina di avere un magazzino con 5 PlayStation 5.
Ogni volta che vendi una console, la quantità disponibile diminuisce di 1.

<?php
$quantita = 5;

while ($quantita > 0) {
    echo 'Console disponibili: ' . $quantita . "\n";
    $quantita--;
}

echo 'Prodotto esaurito';

?>

Il ciclo while si usa quando vogliamo ripetere un'operazione finché una condizione rimane vera.