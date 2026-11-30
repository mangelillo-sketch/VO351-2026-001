Esercizio 14 — Sconto facoltativo
Questa volta riprendiamo il programma che hai già realizzato, ma aggiungiamo una nuova funzionalità.
Calcolo dello sconto

Devi creare una funzione chiamata calcolaPrezzo che:
1. Riceva un parametro $prezzo.
2. Riceva un secondo parametro $sconto, con valore predefinito 0.
3. Calcoli il prezzo finale dopo l'eventuale sconto.
4. Restituisca il risultato con return.
Successivamente, richiama la funzione due volte:
- Una volta passando soltanto il prezzo 100.
- Una seconda volta passando il prezzo 100 e lo sconto 20.

<?php

function calcolaPrezzo($prezzo, $sconto = 0) {
    $riduzione = $prezzo * $sconto/100;
    return $prezzo - $riduzione;
}

$prezzoFinale = calcolaPrezzo(100);
$prezzoFinale2 = calcolaPrezzo(100, 20);

echo 'Prezzo senza sconto: ' . $prezzoFinale . " euro\n";
echo 'Prezzo con sconto: ' . $prezzoFinale2 . ' euro';