Esercizio 16 — Calcolo del valore del magazzino
Adesso voglio verificare che tu abbia compreso come utilizzare $this all'interno di un metodo.
Classe Prodotto con metodo

Parte 1 — La classe

Definisci una classe Prodotto che contenga tre proprietà pubbliche:
- $nome
- $prezzo
- $quantita
Parte 2 — Il metodo

All'interno della classe crea un metodo pubblico chiamato calcolaValore().

Questo metodo deve moltiplicare il prezzo per la quantità e restituire il risultato utilizzando return.

Parte 3 — L'oggetto

Crea un oggetto $prodotto1 e assegna:
Proprietà	Valore
Nome	PlayStation 5
Prezzo	449.99
Quantità	3

Richiama il metodo calcolaValore() e stampa il risultato.

<?php

class Prodotto {
    public $nome;
    public $prezzo;
    public $quantita;

    public function calcolaValore() {
        return $this->prezzo * $this->quantita;
    }
}

$prodotto1 = new Prodotto();

$prodotto1->nome = 'PlayStation 5';
$prodotto1->prezzo = 449.99;
$prodotto1->quantita = 3;

$totale = $prodotto1->calcolaValore();

echo 'Valore magazzino: ' . $totale . " euro\n";