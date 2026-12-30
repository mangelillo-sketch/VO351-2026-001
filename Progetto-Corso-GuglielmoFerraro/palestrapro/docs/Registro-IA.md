# PalestraPro
## Registro di utilizzo dell'Intelligenza Artificiale

**Studente:** Guglielmo Ferraro
**Progetto:** PalestraPro
**Corso:** Full Stack Web Developer
**Data di inizio:** 27/11/2026

### Introduzione

Durante lo sviluppo del progetto PalestraPro, l'intelligenza artificiale verrà utilizzata come strumento di supporto alla progettazione, all'apprendimento, alla programmazione e alla risoluzione di problemi.

L'obiettivo è approfondire e consolidare le conoscenze acquisite durante il corso, mantenendo la comprensione del codice e la responsabilità delle decisioni progettuali.

Le proposte generate dall'intelligenza artificiale saranno analizzate e, quando applicate, verificate personalmente.

---

### Intervento n. 001 — Analisi e organizzazione del progetto

**Data:** 27/11/2026

**Strumento utilizzato:** ChatGPT

**Fase:** Analisi e progettazione preliminare.

**Motivo dell'utilizzo:** Organizzare il progetto e individuare un'architettura che permetta di utilizzare le principali tecnologie affrontate durante il corso.

**Richiesta effettuata:** Analizzare la traccia fornita dal docente, identificare i requisiti funzionali, selezionare le tecnologie e proporre un percorso di sviluppo adatto a uno studente principiante.

**Risultato ottenuto:** Definizione preliminare dell'architettura, delle funzionalità, della struttura delle cartelle, dello schema del database e della roadmap di sviluppo.

**Intervento personale:** Valutazione e approvazione delle proposte, precisazione dei requisiti del docente ed esclusione di Laravel Breeze, in quanto non affrontato durante il percorso formativo.

**Codice generato:** Nessuno.

### Intervento n. 002 — Progettazione UI/UX

**Data:** 27/11/2026

**Strumento utilizzato:** ChatGPT

**Fase:** Analisi e progettazione.

**Motivo dell'utilizzo:** Definire la struttura delle pagine e l'esperienza utente prima di iniziare lo sviluppo.

**Richiesta e risultato:** Elaborazione della mappa di navigazione, definizione delle schermate pubbliche, dell'area socio e dell'area amministrativa. Realizzazione di prototipi dimostrativi e proposta di tre identità grafiche.

**Intervento personale:** Valutazione delle proposte e scelta dell'identità grafica dell'applicazione, ancora da confermare.

**Codice applicativo generato:** Nessuno. Sono stati realizzati esclusivamente prototipi dimostrativi.

### Intervento n. 003 — Progettazione del database

**Data:** 28/11/2026

**Strumento utilizzato:** ChatGPT

**Fase:** Analisi e progettazione del database.

**Motivo dell'utilizzo:** Ricevere supporto nella progettazione della struttura del database e approfondire le conoscenze relative a MySQL.

**Richiesta e risultato:** Progettazione guidata delle tabelle users, corsi e prenotazioni. Approfondimento dei tipi di dato, delle chiavi primarie ed esterne, dei vincoli di unicità, delle relazioni tra tabelle, dell'integrità referenziale e dei dati derivati. Definizione delle regole applicative e predisposizione della documentazione tecnica.

**Intervento personale:** Partecipazione agli esercizi di progettazione e ragionamento sulle relazioni, sui vincoli e sulle regole di prenotazione.

**Codice applicativo generato:** Nessuno. Sono stati utilizzati esempi SQL e simulazioni a scopo didattico.

## Intervento 004 — Configurazione dell'ambiente di sviluppo e integrazione React

**Data** 30/11/2026

**Strumento utilizzato:** ChatGPT

**Finalità dell'intervento:** Supporto nella configurazione dell'ambiente di sviluppo locale e nell'integrazione delle tecnologie previste dal progetto PalestraPro.

**Attività affrontate:**
- Configurazione dell'ambiente PHP, Composer, Node.js, npm e XAMPP.
- Configurazione del repository Git e creazione del branch dedicato attraverso Git Worktree.
- Installazione e configurazione di Laravel.
- Installazione di React e integrazione con Laravel attraverso Vite.
- Rimozione di Tailwind CSS in favore del CSS puro.
- Verifica della comunicazione tra Blade e React.
- Esercizio pratico sulla gestione dello stato, degli eventi e del rendering condizionale.
- Controllo delle vulnerabilità note delle dipendenze PHP e JavaScript.
- Verifica delle esclusioni Git e pulizia dei file temporanei.

**Modalità di utilizzo dell'IA:** Assistenza didattica, spiegazione dei concetti, suggerimenti progressivi, individuazione degli errori e revisione del codice.

**Contributo personale:** Esecuzione dei comandi, configurazione dei file, scrittura del componente React e verifica del funzionamento dell'ambiente di sviluppo.

## Intervento 005 — Database, Eloquent e popolamento dei dati

**Data** 07/12/2026

**Strumento utilizzato** ChatGPT

**Obiettivo:** Progettare e implementare il database di PalestraPro, definendo le relazioni tra utenti, corsi e prenotazioni.

**Utilizzo dell'IA:** Supporto didattico nella progettazione delle tabelle, nella comprensione delle migrazioni, dei modelli Eloquent, delle Factory e dei Seeder. L'IA ha fornito spiegazioni, esempi, esercizi progressivi e revisioni del codice, approfondendo anche la gestione delle eccezioni, delle transazioni e l'ottimizzazione delle query.

**Attività svolte personalmente:** Configurazione del database, scrittura delle migrazioni, dei modelli, delle relazioni, delle Factory e del Seeder, con successive correzioni guidate. Esecuzione dei controlli attraverso Laravel Tinker.

**Risultato:** Popolamento del database con 15 soci, 1 amministratore, 6 corsi e 30 prenotazioni valide. Verifica positiva dei conteggi, delle relazioni, dell'assenza di duplicati e del rispetto della capienza dei corsi.

## Intervento 006 — Autenticazione, autorizzazione e test automatizzati

**Data:** 22/12/2026

**Strumento utilizzato:** ChatGPT

**Obiettivo:** Implementare un sistema di autenticazione degli utenti e di autorizzazione basato sui ruoli socio e amministratore, senza utilizzare sistemi di autenticazione preconfigurati.

**Utilizzo dell'IA:** Supporto didattico nella comprensione dei controller, delle richieste HTTP, delle rotte, delle direttive Blade, della validazione dei dati, dell'hashing delle password, delle sessioni, della protezione CSRF e dei middleware. Introduzione ai Feature Test, all'isolamento del database e alla simulazione temporale nei test.

**Attività svolte personalmente:**

- Implementazione delle rotte e del controller di autenticazione.
- Creazione del layout Blade e dei form di registrazione e accesso.
- Implementazione della validazione dei dati, della registrazione, del login e del logout.
- Gestione delle sessioni e dei ruoli degli utenti.
- Creazione e registrazione del middleware amministrativo.
- Limitazione dei tentativi di login.
- Scrittura ed esecuzione dei test automatizzati, con successive correzioni guidate.
- Revisione e formattazione del codice tramite Laravel Pint.
- Refactoring delle regole di validazione delle password
  per consentirne il riutilizzo nei metodi di registrazione e login.
- Implementazione di test aggiuntivi per verificare il rifiuto
  di password non compatibili con i requisiti di bcrypt.

**Modalità di utilizzo dell'IA:** Spiegazioni teoriche, esercizi progressivi, suggerimenti, esempi di codice, individuazione degli errori e revisione delle soluzioni sviluppate personalmente.

**Risultato:** implementazione delle funzionalità di autenticazione
e autorizzazione previste per questa fase, con superamento di
15 test automatizzati, verifica positiva delle rotte,
della formattazione del codice e della compilazione delle
risorse frontend.

## Intervento 007 — Diagnosi e ripristino dell'ambiente MariaDB

**Data:** 23/12/2026 - 29/12/2026

**Strumento utilizzato:** ChatGPT

**Obiettivo:** Individuare e risolvere i problemi di avvio e connessione
del server MariaDB nell'ambiente di sviluppo locale XAMPP.

**Utilizzo dell'IA:** Supporto nella diagnosi degli errori di connessione,
nell'analisi dei log, nella verifica dei processi e delle porte,
nell'individuazione di problemi di integrità delle tabelle di sistema
e nella definizione di una procedura di ripristino.

**Attività svolte personalmente:**

- Analisi degli errori restituiti da Laravel, MariaDB e phpMyAdmin.
- Verifica dello stato del server attraverso il terminale.
- Conservazione cautelativa delle precedenti copie dei dati.
- Ripristino dell'ambiente MariaDB e ricostruzione del database di sviluppo.
- Verifica delle connessioni e delle funzionalità dell'applicazione.

**Risultato:** Ripristino dell'operatività dell'ambiente di sviluppo,
con ricostruzione del database contenente dati di prova.

## Intervento 008 — Gestione amministrativa dei corsi e test automatizzati

**Data:** 30/12/2026

**Strumento utilizzato:** ChatGPT

**Obiettivo:** Implementare le funzionalità amministrative di visualizzazione,
creazione, modifica ed eliminazione dei corsi, garantendo la validazione
dei dati, il controllo degli accessi e l'integrità delle prenotazioni.

**Utilizzo dell'IA:** Supporto didattico nella comprensione delle Resource
Routes, del Route Model Binding, delle relazioni Eloquent, delle direttive
Blade, della validazione dei dati e delle regole di business.
Approfondimento della gestione dei metodi HTTP, della conferma delle
operazioni tramite JavaScript e dei Feature Test di Laravel.

**Attività svolte personalmente:**

- Creazione del controller amministrativo dei corsi.
- Definizione delle rotte CRUD protette dai middleware.
- Implementazione delle viste Blade di elenco, creazione,
  dettaglio e modifica dei corsi.
- Visualizzazione del numero delle prenotazioni e dei posti disponibili.
- Visualizzazione degli utenti iscritti a ciascun corso.
- Implementazione e riutilizzo delle regole di validazione.
- Controllo della capienza rispetto alle prenotazioni esistenti.
- Implementazione della conferma di eliminazione tramite JavaScript.
- Verifica della cancellazione a cascata delle prenotazioni.
- Scrittura di 27 Feature Test dedicati alla gestione amministrativa.
- Verifica delle autorizzazioni per ospiti, soci e amministratori.
- Verifica della gestione delle risorse inesistenti.
- Esecuzione dei test e formattazione del codice tramite Laravel Pint.

**Modalità di utilizzo dell'IA:** Spiegazioni teoriche, esercizi
progressivi, esempi di codice, suggerimenti implementativi,
individuazione degli errori e revisione delle soluzioni
sviluppate personalmente.

**Risultato:** Completamento delle funzionalità amministrative
previste per questa fase. Superamento di 42 test automatizzati
complessivi, con 263 asserzioni, verifica positiva delle sette
rotte CRUD protette, della formattazione del codice e della
compilazione delle risorse frontend.
