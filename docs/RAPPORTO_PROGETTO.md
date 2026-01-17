# MediPrenota - Sistema di Prenotazioni Mediche Online

## Rapporto Tecnico del Progetto

---

## 1. Contesto Organizzativo

### 1.1 L'Organizzazione

**MediPrenota** e' un sistema web progettato per strutture sanitarie italiane che desiderano offrire ai propri pazienti la possibilita' di prenotare visite mediche online. Il sistema e' pensato per:

- **Cliniche private e poliambulatori**: strutture che gestiscono piu' medici specialisti
- **Studi medici associati**: gruppi di medici che condividono la gestione degli appuntamenti
- **Centri medici territoriali**: strutture che offrono servizi sanitari alla comunita' locale

### 1.2 Il Problema Affrontato

Nel contesto sanitario italiano, la gestione degli appuntamenti medici presenta diverse criticita':

1. **Code telefoniche prolungate**: i pazienti devono spesso attendere lunghi minuti al telefono per prenotare
2. **Orari limitati di segreteria**: le prenotazioni sono possibili solo durante gli orari di apertura
3. **Difficolta' di gestione manuale**: agende cartacee o sistemi frammentati causano errori e doppie prenotazioni
4. **Mancanza di visibilita'**: i pazienti non possono vedere facilmente la disponibilita' dei medici
5. **Gestione fatturazione separata**: la documentazione fiscale viene gestita manualmente

### 1.3 La Soluzione Proposta

**MediPrenota** offre una piattaforma web completa che digitalizza l'intero processo di prenotazione:

- **Accesso 24/7**: i pazienti possono prenotare in qualsiasi momento
- **Visibilita' delle disponibilita'**: calendario interattivo con slot disponibili
- **Gestione centralizzata**: dashboard per amministratori, medici e pazienti
- **Automazione**: conferme automatiche, gestione degli appuntamenti e fatturazione integrata
- **Design responsive**: accesso ottimizzato da desktop, tablet e smartphone

---

## 2. Tipo di Servizio Offerto

### 2.1 Servizi per i Pazienti

| Servizio | Descrizione |
|----------|-------------|
| **Registrazione autonoma** | I pazienti possono creare il proprio account inserendo dati anagrafici |
| **Ricerca medici** | Possibilita' di cercare medici per nome, email o specializzazione |
| **Prenotazione online** | Selezione di data e ora disponibile per la visita |
| **Storico appuntamenti** | Visualizzazione delle prenotazioni passate e future con distinzione visiva |
| **Gestione fatture** | Sezione dedicata con statistiche, storico e pagamento simulato |
| **Gestione profilo** | Modifica dei propri dati personali |
| **Annullamento prenotazioni** | Cancellazione autonoma con gestione automatica fatture |

### 2.2 Servizi per i Medici

| Servizio | Descrizione |
|----------|-------------|
| **Dashboard personale** | Panoramica con statistiche (pazienti, appuntamenti, sessioni) |
| **Gestione sessioni** | Visualizzazione degli orari di disponibilita' |
| **Scheda paziente dettagliata** | Pagina dedicata con informazioni complete e storico visite |
| **Visualizzazione pazienti** | Lista pazienti con ricerca e accesso ai dettagli |
| **Impostazioni account** | Modifica delle proprie informazioni |

### 2.3 Servizi per gli Amministratori

| Servizio | Descrizione |
|----------|-------------|
| **Gestione medici** | Aggiunta, modifica ed eliminazione dei profili medici |
| **Gestione sessioni** | Programmazione delle disponibilita' dei medici |
| **Monitoraggio appuntamenti** | Visualizzazione di tutte le prenotazioni |
| **Gestione pazienti** | Accesso ai dati di tutti i pazienti registrati |
| **Gestione fatture** | Dashboard fatturazione con statistiche e filtri per data |

---

## 3. Architettura del Sistema

### 3.1 Stack Tecnologico

```
+------------------+     +------------------+     +------------------+
|    FRONTEND      |     |     BACKEND      |     |    DATABASE      |
+------------------+     +------------------+     +------------------+
|  HTML5 / CSS3    |<--->|   PHP 8.2        |<--->|   PostgreSQL     |
|  JavaScript      |     |   Session Mgmt   |     |   (Replit DB)    |
|  Responsive UI   |     |   PDO Wrapper    |     |                  |
+------------------+     +------------------+     +------------------+
```

### 3.2 Componenti Principali

1. **Livello Presentazione (Frontend)**
   - HTML5 con struttura semantica
   - CSS3 con variabili CSS per tematizzazione (verde #10B981)
   - JavaScript per interattivita' e modal
   - Design responsive con breakpoint per mobile/tablet/desktop
   - Sistema modal unificato (css/modals.css)

2. **Livello Applicazione (Backend)**
   - PHP 8.2 per la logica di business
   - Gestione sessioni nativa PHP
   - Wrapper database personalizzato per compatibilita' PostgreSQL
   - Query parametrizzate per sicurezza
   - Helper per formattazione date italiane (includes/date_helper.php)

3. **Livello Dati (Database)**
   - PostgreSQL come DBMS
   - Schema relazionale normalizzato con 8 tabelle
   - Chiavi primarie e foreign keys
   - Tabella invoice per fatturazione integrata

### 3.3 Struttura delle Directory

```
mediprenota/
|
+-- admin/              # Dashboard amministratore
|   +-- index.php       # Home con statistiche
|   +-- doctors.php     # Gestione medici
|   +-- schedule.php    # Gestione sessioni
|   +-- appointment.php # Visualizzazione appuntamenti
|   +-- patient.php     # Gestione pazienti
|   +-- invoices.php    # Gestione fatture
|   +-- _nav.php        # Navigazione responsive
|
+-- doctor/             # Dashboard medico
|   +-- index.php       # Home con statistiche
|   +-- appointment.php # Appuntamenti
|   +-- schedule.php    # Sessioni
|   +-- patient.php     # Lista pazienti
|   +-- patient-detail.php # Scheda paziente dettagliata
|   +-- settings.php    # Impostazioni
|   +-- _nav.php        # Navigazione responsive
|
+-- patient/            # Dashboard paziente
|   +-- index.php       # Home con statistiche
|   +-- doctors.php     # Ricerca medici
|   +-- booking.php     # Prenotazione
|   +-- appointment.php # I miei appuntamenti
|   +-- schedule.php    # Sessioni disponibili
|   +-- invoices.php    # Le mie fatture
|   +-- settings.php    # Impostazioni
|   +-- _nav.php        # Navigazione responsive
|
+-- includes/           # Helper PHP condivisi
|   +-- date_helper.php # Formattazione date italiane
|
+-- css/                # Fogli di stile
|   +-- main.css        # Stili globali e tema colori
|   +-- admin.css       # Stili dashboard
|   +-- modals.css      # Sistema modal unificato
|   +-- login.css       # Pagine autenticazione
|   +-- index.css       # Landing page
|
+-- img/                # Risorse grafiche
+-- docs/               # Documentazione
+-- connection.php      # Connessione database
+-- db_wrapper.php      # Wrapper compatibilita' MySQL/PostgreSQL
+-- login.php           # Autenticazione
+-- signup.php          # Registrazione
+-- index.html          # Landing page
```

---

## 4. Funzionalita' Principali

### 4.1 Sistema di Fatturazione Integrato

- Generazione automatica fattura alla prenotazione
- Numero fattura formato INV-YYYYMMDD-XXXX
- Importo configurabile, scadenza 30 giorni
- Stati: da pagare, pagata, scaduta, annullata
- Pagamento simulato con scelta metodo (carta/bonifico)
- Annullamento prenotazione gestisce automaticamente le fatture

### 4.2 Ricerca Avanzata

- Medici ricercabili per nome, email e specializzazione
- Fatture filtrabili per data (da/a)
- Sessioni ordinabili per esame, medico o data
- Ricerca case-insensitive con matching parziale

### 4.3 Design Responsive

- Classe unificata .patient-page per layout coerente
- Breakpoint: mobile (<576px), tablet (<992px), desktop
- Tabelle trasformate in card su mobile
- Menu toggle per navigazione mobile
- Statistiche con layout adattivo

### 4.4 Localizzazione Italiana

- Interfaccia completamente in italiano
- Formattazione date: "Mercoledi', 15/01/2026"
- Timezone Europe/Rome
- Codici fiscali supportati (16 caratteri)

---

## 5. Sicurezza

### 5.1 Misure Implementate

1. **Query Parametrizzate**: protezione completa contro SQL Injection
2. **Gestione Sessioni**: sessioni PHP sicure per autenticazione
3. **Separazione dei Ruoli**: controlli di accesso per admin/medico/paziente
4. **Variabili d'Ambiente**: credenziali database non hardcoded
5. **Sanitizzazione Output**: htmlspecialchars() per prevenzione XSS

### 5.2 Raccomandazioni Future

- Implementare hashing delle password (bcrypt)
- Aggiungere HTTPS/TLS
- Implementare token CSRF
- Conformita' GDPR completa

---

## 6. Credenziali di Test

| Ruolo | Email | Password |
|-------|-------|----------|
| Amministratore | admin@mediprenota.it | 123 |
| Medico | marco.bianchi@mediprenota.it | 123 |
| Paziente | giuseppe.verdi@email.it | 123 |

---

## 7. Deployment

### 7.1 Requisiti di Sistema

- PHP 8.2 o superiore
- PostgreSQL 12 o superiore
- Server web (Apache/Nginx o PHP built-in server)

### 7.2 Configurazione

Il sistema utilizza variabili d'ambiente per la connessione al database:
- `PGHOST`: Host del database PostgreSQL
- `PGPORT`: Porta del database
- `PGDATABASE`: Nome del database
- `PGUSER`: Username
- `PGPASSWORD`: Password

### 7.3 Dati di Esempio

Il database include dati realistici italiani:
- 8 medici con diverse specializzazioni
- 8 pazienti registrati
- 23 sessioni programmate (passate, future, complete)
- 13 appuntamenti
- 56 specializzazioni mediche

---

*Documento generato per MediPrenota - Sistema di Prenotazioni Mediche Online*
*Gennaio 2026*
