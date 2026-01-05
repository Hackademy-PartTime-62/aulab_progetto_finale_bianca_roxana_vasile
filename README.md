# The Aulab Post

## Descrizione del progetto
The Aulab Post è un progetto didattico sviluppato durante il corso Aulab.
Si tratta di una piattaforma di pubblicazione di articoli che prevede
diversi ruoli utente: admin, revisore e writer.

## User Stories

### Utente non autenticato
- Come utente non autenticato voglio registrarmi al sito così da poter accedere alle funzionalità della piattaforma.
- Come utente non autenticato voglio effettuare il login così da accedere alla mia area personale.

### Utente autenticato
- Come utente autenticato voglio poter richiedere il ruolo di revisore così da collaborare alla moderazione dei contenuti.
- Come utente autenticato voglio visualizzare il mio nome nella navbar così da riconoscere il mio stato di accesso.

### Revisore
- Come revisore voglio accedere a una dashboard dedicata così da gestire gli articoli in attesa di revisione.
- Come revisore voglio poter approvare o rifiutare gli articoli inviati dai writer.

### Writer
- Come writer voglio poter creare articoli da sottoporre alla revisione.
- Come writer voglio che i miei articoli vengano pubblicati solo dopo l’approvazione di un revisore.

### Admin
- Come admin voglio accedere a una dashboard dedicata così da gestire le funzionalità amministrative.
- Come admin voglio poter accettare o rifiutare le richieste di ruolo degli utenti.
- Come admin voglio assegnare i ruoli di revisore e writer agli utenti registrati.

## Tecnologie utilizzate
- Laravel
- Laravel Fortify
- Bootstrap
- Database SQLite / MySQL
