<?php

$prodotto = 'PlayStation 5';
$prezzo = 499.99;
$quantita = 3;
$disponibile = true;
$categoria = 'console';

var_dump($prodotto);
var_dump($prezzo);
var_dump($quantita);
var_dump($disponibile);
var_dump($categoria);

?>

In PHP puro, se il file contiene soltanto codice PHP, puoi anche omettere il tag finale ?>.
È una pratica comune per evitare output accidentali.
La funzione var_dump() in PHP serve a stampare informazioni strutturate e dettagliate su una o più variabili.