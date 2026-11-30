Esercizio 4 — Gestione di un carrello

Devi realizzare un piccolo programma PHP che calcoli il totale di un carrello contenente due prodotti.

Dati iniziali
Prodotto	Prezzo unitario	Quantità
PlayStation 5	€ 499.99	1
Videogioco	€ 69.99	2

Il tuo compito:
1. Dichiara una variabile per il prezzo e una per la quantità di ciascun prodotto.
2. Calcola il subtotale della PlayStation 5.
3. Calcola il subtotale dei videogiochi.
4. Calcola il totale complessivo.
5. Stampa i risultati utilizzando echo e la concatenazione.

<?php

$prodotto1 = 'PlayStation 5';
$prodotto2 = 'Videogioco';
$prezzoProdotto1 = 499.99;
$prezzoProdotto2 = 69.99;
$quantitaProdotto1 = 1;
$quantitaProdotto2 = 2;

// Calcolo dei subtotali
$totaleProdotto1 = $prezzoProdotto1 * $quantitaProdotto1;
$totaleProdotto2 = $prezzoProdotto2 * $quantitaProdotto2;
// Oppure $prezzoQuantita2 + $prezzoQuantita2;

// Calcolo del totale complessivo
$totaleCarrello = $totaleProdotto1 + $totaleProdotto2;

// Stampa dei risultati
echo $prodotto1 . ':' . $totaleProdotto1 . " euro\n";
echo $prodotto2 . ':' . $totaleProdotto2 . " euro\n";
echo 'Totale carrello: ' . $totaleCarrello . ' euro';