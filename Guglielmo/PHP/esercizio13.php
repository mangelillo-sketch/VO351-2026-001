Esercizio 13 — Funzioni e scope
Questa volta voglio proporti un esercizio leggermente diverso, nel quale dovrai ragionare prima di scrivere il codice.
Calcolo dello sconto

Immagina di voler applicare uno sconto a un prodotto.

Dati iniziali:
$prezzo = 100;
$sconto = 20;


Il tuo compito:
1. Crea una funzione chiamata applicaSconto.
2. La funzione deve ricevere due parametri: $prezzo e $sconto.
3. Calcola il prezzo finale dopo aver applicato lo sconto percentuale.
4. Restituisci il prezzo scontato utilizzando return.
5. All'esterno della funzione, richiama applicaSconto passando le due variabili iniziali.
6. Stampa il prezzo finale.

<?php

$prezzo = 100;
$sconto = 20;

function applicaSconto($prezzo, $sconto) {
    $riduzione = $prezzo * $sconto /100;
    return $prezzo - $riduzione;
}

$prezzoFinale = applicaSconto($prezzo, $sconto);

echo 'Prezzo scontato: ' . $prezzoFinale . ' euro';