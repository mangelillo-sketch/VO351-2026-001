Esercizio 10 — Gestione di un prodotto
Il tuo primo prodotto strutturato

Voglio che tu realizzi un programma PHP utilizzando un array associativo.

Parte 1 — Creazione

Crea un array $prodotto contenente:
Chiave	Valore
nome	PlayStation 5
prezzo	499.99
quantita	3
categoria	Console

Parte 2 — Modifica

Modifica il prezzo portandolo a 449.99, senza ricreare l'array.

Parte 3 — Visualizzazione

Utilizza un ciclo foreach per stampare tutte le informazioni aggiornate.

<?php

$prodotto = [
    'nome' => 'PlayStation 5',
    'prezzo' => 499.99,
    'quantita' => 3,
    'categoria' => 'Console'
];

$prodotto['prezzo'] = 449.99;

foreach ($prodotto as $chiave => $valore) {
    echo $chiave . ': ' . $valore . "\n";
}

// Stampa alterantiva ma meno efficiente
/* echo $prodotto['nome'];
   echo $prodotto['prezzo'];
   echo $prodotto['quantita'];
   echo $prodotto['categoria'];
*/