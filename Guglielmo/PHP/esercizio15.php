Esercizio 15 — Il tuo primo oggetto
Creazione di una classe

Il tuo compito:
1. Definisci una classe chiamata Prodotto.
2. Dichiara tre proprietà pubbliche: $nome, $prezzo e $quantita.
3. Crea un oggetto $prodotto1 utilizzando new.
4. Assegna all'oggetto questi valori:
   - Nome: PlayStation 5
   - Prezzo: 449.99
   - Quantità: 3
5. Utilizza echo per stampare le tre proprietà.

<?php

class Prodotto {
    public $nome;
    public $prezzo;
    public $quantita;
}

$prodotto1 =  new Prodotto();

$prodotto1->nome = 'PlayStation 5';
$prodotto1->prezzo = 449.99;
$prodotto1->quantita = 3;

echo 'Prodotto: ' . $prodotto1->nome . "\n";
echo 'Prezzo: ' . $prodotto1->prezzo . " euro\n";
echo 'Quantità: ' . $prodotto1->quantita;