Esercizio 11 — Catalogo prodotti
Gestione di un catalogo

Parte 1 — Creazione del catalogo

Crea un array multidimensionale $prodotti che contenga:
Nome	Prezzo	Quantità
PlayStation 5	449.99	3
Xbox Series X	499.99	5
Nintendo Switch	299.99	8

Ogni prodotto deve essere rappresentato da un array associativo con le chiavi nome, prezzo e quantita.

Parte 2 — Visualizzazione

Utilizza foreach per stampare il nome e la quantità di ciascun prodotto.

<?php

$prodotti = [
    [
        'nome' => 'PlayStation 5',
        'prezzo' => 449.99,
        'quantita' => 3
    ],
    [
        'nome' => 'Xbox Series X',
        'prezzo' => 499.99,
        'quantita' => 5
    ],
    [
        'nome' => 'Nintendo Switch',
        'prezzo' => 299.99,
        'quantita' => 8
    ]
];

foreach ($prodotti as $prodotto) {
    echo $prodotto['nome'] . '- Disponibili: ' . $prodotto['quantita'] . "\n";
}