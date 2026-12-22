# PalestraPro — Istruzioni di sviluppo

## Contesto

PalestraPro è un progetto individuale didattico per un corso Full Stack Web Developer.
Lo sviluppatore è un principiante e l'obiettivo principale è l'apprendimento.

## Regole operative

- Non implementare funzionalità senza autorizzazione.
- Prima di modificare il codice, spiegare le modifiche proposte.
- Privilegiare codice semplice, leggibile e comprensibile.
- Evitare dipendenze e astrazioni non necessarie.
- Spiegare i nuovi concetti tecnici introdotti.
- Non risolvere automaticamente gli esercizi assegnati allo studente.
- Non modificare le cartelle degli altri studenti.
- Non effettuare commit sul ramo main.
- Non eseguire commit o push senza autorizzazione.
- Non utilizzare `git add .`.
- Non inserire credenziali o dati sensibili nel repository.

## Obiettivi tecnologici

Utilizzare HTML, CSS, JavaScript, PHP, MySQL, Laravel, Blade e React in maniera coerente con le esigenze del progetto.

## Documentazione

Registrare i prompt significativi, le risposte dell'AI, le modifiche effettuate e le decisioni tecniche.

Ogni funzionalità deve essere compresa e verificata dallo studente prima di essere considerata completata.

## Documentazione e commenti del codice

- Commentare il codice scritto per PalestraPro utilizzando spiegazioni chiare in lingua italiana.
- Spiegare la finalità delle funzioni, dei metodi e dei principali blocchi logici.
- Motivare le scelte implementative quando necessario.
- Evitare commenti inutili, ridondanti o non aggiornati.
- Mantenere il codice leggibile e comprensibile per uno studente.
- Non includere Appunti.md nel versionamento.

## Versionamento e Pull Request

- Ogni fase di sviluppo deve essere verificata prima del commit.
- Dopo ogni push è prevista una Pull Request per la revisione del professore.
- Se esiste già una Pull Request aperta, verificare che sia stata aggiornata dal nuovo push.
- Non effettuare merge senza autorizzazione.
- Non effettuare commit o push senza autorizzazione dello studente.

## Test e qualità del codice

- Eseguire i test automatizzati utilizzando un database
  SQLite in memoria, separato dal database di sviluppo.
- Non eseguire operazioni distruttive sul database
  di sviluppo durante i test.
- Verificare sia i comportamenti corretti sia i casi di errore.
- Controllare i permessi di accesso alle funzionalità protette.
- Utilizzare Laravel Pint per mantenere uno stile uniforme.
- Eseguire i test prima di ogni commit.
