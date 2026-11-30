Esercizio 5 — Disponibilità di un prodotto

Un cliente vuole acquistare una PlayStation 5. Devi scrivere un programma PHP che controlli quante console sono disponibili in magazzino.

Dati iniziali:
$prodotto = 'PlayStation 5';
$quantita = 3;


Obiettivo: utilizza if, elseif ed else per gestire queste situazioni:
- Se la quantità è maggiore di 5, stampa Prodotto disponibile.
- Se la quantità è compresa tra 1 e 5 inclusi, stampa Ultimi pezzi disponibili.
- Se la quantità è 0, stampa Prodotto esaurito.
Per questo esercizio considera soltanto quantità intere maggiori o uguali a zero.

<?php

$prodotto = 'PlayStation 5';
$quantita = 3;

if ($quantita > 5) {
    echo 'Prodotto disponibile';
} elseif ($quantita >= 1 && $quantita <= 5) {
    echo 'Ultimi pezzi disponibili';
} else {
    echo 'Prodotto esaurito';
}

// elseif nell'utlima riga è corretto se gli viene assegnato un valore da confrontare: elseif($quantita == 0)
