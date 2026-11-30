Esercizio 12 — La tua prima funzione personalizzata
Calcolatore di prezzi

Immagina di voler calcolare il costo totale di un acquisto nel tuo negozio.

Devi creare una funzione chiamata calcolaTotale che:
1. Riceva due parametri: $prezzo e $quantita.
2. Moltiplichi il prezzo per la quantità.
3. Restituisca il risultato utilizzando return.
Successivamente, fuori dalla funzione:
1. Richiama calcolaTotale(29.99, 3).
2. Memorizza il risultato in una variabile $totale.
3. Stampa il risultato utilizzando echo.

<?php

function calcolaTotale($prezzo, $quantita) {
    return $prezzo * $quantita;
}

$totale = calcolaTotale(29.99, 3);

echo 'Totale acquisto: ' . $totale . ' euro';