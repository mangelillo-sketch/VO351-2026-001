# PalestraPro — Progettazione del database

## 1. Obiettivo

Il database di PalestraPro ha lo scopo di gestire gli utenti, i corsi della palestra e le relative prenotazioni.

Il sistema utilizzerà MySQL come database relazionale e Laravel per la gestione dei dati attraverso Migration, Seeder ed Eloquent ORM.

## 2. Tabella users

Contiene le informazioni degli utenti registrati, distinguendo i soci dagli amministratori.

| Campo | Tipo | Vincoli |
|---|---|---|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(255) | NOT NULL |
| email | VARCHAR(255) | NOT NULL, UNIQUE |
| password | VARCHAR(255) | NOT NULL |
| ruolo | ENUM('socio','admin') | NOT NULL, DEFAULT 'socio' |
| created_at | TIMESTAMP | NULL |
| updated_at | TIMESTAMP | NULL |

Le password saranno memorizzate sotto forma di hash. Gli utenti registrati pubblicamente riceveranno esclusivamente il ruolo di socio.

## 3. Tabella corsi

Contiene le informazioni relative alle singole lezioni organizzate dalla palestra.

| Campo | Tipo | Vincoli |
|---|---|---|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT |
| nome | VARCHAR(255) | NOT NULL |
| istruttore | VARCHAR(255) | NOT NULL |
| giorno | DATE | NOT NULL |
| ora | TIME | NOT NULL |
| capienza | INT UNSIGNED | NOT NULL |
| created_at | TIMESTAMP | NULL |
| updated_at | TIMESTAMP | NULL |

Sono ammessi corsi con lo stesso nome. La capienza minima consentita dall'applicazione è pari a 1.

## 4. Tabella prenotazioni

Collega gli utenti ai corsi da loro prenotati.

| Campo | Tipo | Vincoli |
|---|---|---|
| id | BIGINT UNSIGNED | PRIMARY KEY, AUTO_INCREMENT |
| user_id | BIGINT UNSIGNED | FOREIGN KEY, NOT NULL |
| corso_id | BIGINT UNSIGNED | FOREIGN KEY, NOT NULL |
| created_at | TIMESTAMP | NULL |
| updated_at | TIMESTAMP | NULL |

### Vincoli aggiuntivi

- user_id fa riferimento a users.id.
- corso_id fa riferimento a corsi.id.
- UNIQUE (user_id, corso_id).
- ON DELETE CASCADE per entrambe le chiavi esterne.

## 5. Relazioni

- Users → Prenotazioni: uno a molti (1:N).
- Corsi → Prenotazioni: uno a molti (1:N).
- Users ↔ Corsi: molti a molti (N:N).

La tabella prenotazioni rappresenta la tabella intermedia tra utenti e corsi.

## 6. Regole applicative

- Un socio può prenotare più corsi.
- Un corso può avere più soci iscritti.
- Un socio non può prenotare due volte lo stesso corso.
- Il numero di prenotazioni non può superare la capienza.
- Un socio può cancellare esclusivamente le proprie prenotazioni.
- L'eliminazione di un corso comporta l'eliminazione delle relative prenotazioni.
- L'eliminazione di un utente comporta l'eliminazione delle sue prenotazioni.
- La capienza non può essere ridotta al di sotto del numero di iscritti.
- I posti disponibili vengono calcolati sottraendo il numero di prenotazioni dalla capienza.
- Laravel gestisce le verifiche applicative e utilizza transazioni e blocchi dei record per garantire la coerenza delle prenotazioni concorrenti.
- MySQL garantisce il rispetto dei vincoli di integrità referenziale e unicità.
- React visualizza i dati e gestisce le interazioni dell'utente.

## 7. Dati dimostrativi

Il database dovrà essere popolato tramite Seeder con almeno:

- 1 amministratore.
- 15 soci.
- 6 corsi.
- 30 prenotazioni valide.

## 8. Implementazione

La struttura delle tabelle verrà realizzata mediante Laravel Migration.

Non verranno create manualmente le tabelle tramite istruzioni SQL.

Il database verrà inizializzato mediante:

`php artisan migrate --seed`

Eventuali tabelle tecniche necessarie al funzionamento di Laravel saranno gestite separatamente dalle tre tabelle principali del progetto.