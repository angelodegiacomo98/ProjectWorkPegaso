# MediPrenota - Processo di Sviluppo

## Resoconto del Processo di Sviluppo con Snippet Significativi

---

## 1. Panoramica del Processo

### 1.1 Fasi di Sviluppo

Il progetto MediPrenota e' stato sviluppato attraverso le seguenti fasi:

```
+------------------+     +------------------+     +------------------+
|  1. MIGRAZIONE   |---->|  2. TRADUZIONE   |---->|  3. RESTYLING    |
|  MySQL->PostgreSQL|     |  EN -> IT        |     |  Nuovo Design    |
+------------------+     +------------------+     +------------------+
         |                                                  |
         v                                                  v
+------------------+     +------------------+     +------------------+
|  4. FATTURAZIONE |<----|  5. RESPONSIVE   |<----|  6. DOCUMENTI    |
|  Sistema Integrato|     |  Mobile/Tablet   |     |  Tecnici         |
+------------------+     +------------------+     +------------------+
```

### 1.2 Sfide Affrontate

1. **Compatibilita' Database**: Migrazione da MySQL a PostgreSQL
2. **Internazionalizzazione**: Traduzione completa in italiano
3. **Sicurezza**: Query parametrizzate contro SQL Injection
4. **Fatturazione**: Sistema integrato con prenotazioni
5. **Responsive Design**: Layout adattivo per tutti i dispositivi
6. **Annullamento Prenotazioni**: Gestione relazioni con fatture

---

## 2. Snippet Significativi

### 2.1 Database Wrapper - Compatibilita' MySQL/PostgreSQL

```php
<?php
class DatabaseWrapper {
    private $conn;
    
    public function __construct($pg_connection) {
        $this->conn = $pg_connection;
    }
    
    public function query($sql, $params = []) {
        // Converte sintassi MySQL in PostgreSQL
        $sql = str_replace('`', '"', $sql);
        $sql = preg_replace('/LIMIT\s+(\d+)\s*,\s*(\d+)/i', 'LIMIT $2 OFFSET $1', $sql);
        
        if (empty($params)) {
            $result = pg_query($this->conn, $sql);
        } else {
            $result = pg_query_params($this->conn, $sql, $params);
        }
        
        return $result ? new ResultWrapper($result) : false;
    }
}
```

---

### 2.2 PreparedStatement - Protezione SQL Injection

```php
<?php
class PreparedStatement {
    private $conn;
    private $sql;
    private $params = [];
    
    public function __construct($pg_connection, $sql) {
        $this->conn = $pg_connection;
        
        // Converte ? in $1, $2, $3...
        $paramCount = 0;
        $this->sql = preg_replace_callback('/\?/', function($match) use (&$paramCount) {
            $paramCount++;
            return '$' . $paramCount;
        }, $sql);
    }
    
    public function bind_param($types, ...$values) {
        $this->params = $values;
    }
    
    public function execute() {
        $result = pg_query_params($this->conn, $this->sql, $this->params);
        return $result ? new ResultWrapper($result) : false;
    }
}
```

**Esempio di utilizzo sicuro:**

```php
// Query parametrizzata per ricerca case-insensitive
$searchTerm = '%' . strtolower($search) . '%';
$stmt = $database->prepare("
    SELECT d.*, s.sname as specialization 
    FROM doctor d 
    LEFT JOIN specialties s ON d.specialties = s.id 
    WHERE LOWER(d.docname) LIKE ? 
       OR LOWER(d.docemail) LIKE ? 
       OR LOWER(s.sname) LIKE ?
");
$stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
$result = $stmt->execute();
```

---

### 2.3 Generazione Automatica Fatture

```php
<?php
// booking-complete.php - Genera fattura alla prenotazione

// Genera numero fattura univoco
$invoiceNumber = 'INV-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
$invoiceDate = date('Y-m-d');
$dueDate = date('Y-m-d', strtotime('+30 days'));
$amount = 50.00;

// Descrizione con dettagli visita
$description = "Visita " . $row['title'] . " - " . $row['docname'];

// Insert fattura
$invoiceStmt = $database->prepare("
    INSERT INTO invoice (pid, appoid, invoice_number, invoice_date, due_date, amount, description, status)
    VALUES (?, ?, ?, ?, ?, ?, ?, 'da_pagare')
");
$invoiceStmt->bind_param("iisssds", $pid, $appoid, $invoiceNumber, $invoiceDate, $dueDate, $amount, $description);
$invoiceStmt->execute();
```

---

### 2.4 Annullamento Prenotazione con Gestione Fatture

```php
<?php
// delete-appointment.php - Gestisce fatture pagate e non pagate

$id = intval($_GET["id"]);

// Fatture pagate: mantieni ma scollega
$paidInvoiceStmt = $database->prepare(
    "UPDATE invoice SET appoid = NULL WHERE appoid = ? AND status = 'pagata'"
);
$paidInvoiceStmt->bind_param("i", $id);
$paidInvoiceStmt->execute();

// Fatture non pagate: elimina
$deleteInvoiceStmt = $database->prepare("DELETE FROM invoice WHERE appoid = ?");
$deleteInvoiceStmt->bind_param("i", $id);
$deleteInvoiceStmt->execute();

// Elimina appuntamento
$stmt = $database->prepare("DELETE FROM appointment WHERE appoid = ?");
$stmt->bind_param("i", $id);
$stmt->execute();
```

---

### 2.5 Formattazione Date Italiane

```php
<?php
// includes/date_helper.php

function formatDateItalian($date, $format = 'full') {
    if (empty($date)) return '';
    
    $timestamp = strtotime($date);
    
    $giorni = ['Domenica', 'Lunedi', 'Martedi', 'Mercoledi', 'Giovedi', 'Venerdi', 'Sabato'];
    $mesi = ['Gennaio', 'Febbraio', 'Marzo', 'Aprile', 'Maggio', 'Giugno', 
             'Luglio', 'Agosto', 'Settembre', 'Ottobre', 'Novembre', 'Dicembre'];
    
    $giorno = $giorni[date('w', $timestamp)];
    $mese = $mesi[date('n', $timestamp) - 1];
    
    switch ($format) {
        case 'full':
            return $giorno . ', ' . date('d', $timestamp) . '/' . 
                   date('m', $timestamp) . '/' . date('Y', $timestamp);
        case 'long':
            return date('d', $timestamp) . ' ' . $mese . ' ' . date('Y', $timestamp);
        case 'short':
            return date('d/m/Y', $timestamp);
        default:
            return date('d/m/Y', $timestamp);
    }
}
```

---

### 2.6 Sistema CSS Responsive

```css
/* Breakpoint per dispositivi */
@media (max-width: 768px) {
    /* Trasforma tabelle in card */
    .sub-table thead { display: none; }
    .sub-table tr { 
        display: block; 
        margin-bottom: 15px;
        background: white;
        border-radius: 10px;
        box-shadow: 0 2px 8px rgba(0,0,0,0.1);
    }
    .sub-table td { 
        display: flex;
        justify-content: space-between;
        padding: 10px 15px;
        border-bottom: 1px solid #f0f0f0;
    }
    .sub-table td::before { 
        content: attr(data-label);
        font-weight: 600;
        color: #6b7280;
    }
    
    /* Statistiche in colonna */
    .stats-grid { 
        grid-template-columns: 1fr; 
    }
    
    /* Toggle menu mobile */
    .nav-toggle { display: block; }
    .nav-menu { display: none; }
    .nav-menu.active { display: block; }
}
```

---

### 2.7 Ricerca Avanzata per Specializzazione

```php
<?php
// patient/doctors.php - Ricerca con specializzazione

if (isset($_GET['search']) && !empty($_GET['search'])) {
    $search = $_GET['search'];
    $searchTerm = '%' . strtolower($search) . '%';
    
    $stmt = $database->prepare("
        SELECT d.*, s.sname as specialization 
        FROM doctor d 
        LEFT JOIN specialties s ON d.specialties = s.id 
        WHERE LOWER(d.docname) LIKE ? 
           OR LOWER(d.docemail) LIKE ? 
           OR LOWER(s.sname) LIKE ?
        ORDER BY d.docname
    ");
    $stmt->bind_param("sss", $searchTerm, $searchTerm, $searchTerm);
    $result = $stmt->execute();
}
```

---

### 2.8 Filtro Fatture per Data

```php
<?php
// admin/invoices.php - Filtro per range di date

$whereConditions = ["1=1"];
$params = [];
$types = "";

if (!empty($_GET['date_from'])) {
    $whereConditions[] = "i.invoice_date >= ?";
    $params[] = $_GET['date_from'];
    $types .= "s";
}

if (!empty($_GET['date_to'])) {
    $whereConditions[] = "i.invoice_date <= ?";
    $params[] = $_GET['date_to'];
    $types .= "s";
}

$whereClause = implode(" AND ", $whereConditions);
$sql = "SELECT i.*, p.pname FROM invoice i 
        LEFT JOIN patient p ON i.pid = p.pid 
        WHERE $whereClause ORDER BY i.invoice_date DESC";

$stmt = $database->prepare($sql);
if (!empty($params)) {
    $stmt->bind_param($types, ...$params);
}
$result = $stmt->execute();
```

---

### 2.9 Pagina Dettaglio Paziente (Medico)

```php
<?php
// doctor/patient-detail.php - Scheda paziente completa

// Recupera dati paziente
$stmt = $database->prepare("SELECT * FROM patient WHERE pid = ?");
$stmt->bind_param("i", $patientId);
$patient = $stmt->execute()->fetch_assoc();

// Recupera storico appuntamenti
$appoStmt = $database->prepare("
    SELECT a.*, s.title, s.scheduledate, s.scheduletime
    FROM appointment a
    JOIN schedule s ON a.scheduleid = s.scheduleid
    WHERE a.pid = ?
    ORDER BY s.scheduledate DESC, s.scheduletime DESC
");
$appoStmt->bind_param("i", $patientId);
$appointments = $appoStmt->execute();

// Distinzione visiva futuro/passato
$today = date('Y-m-d');
while ($appo = $appointments->fetch_assoc()) {
    $isPast = $appo['scheduledate'] < $today;
    $cardClass = $isPast ? 'appointment-past' : 'appointment-future';
    $badge = $isPast ? 'COMPLETATA' : 'IN PROGRAMMA';
    // ...
}
```

---

## 3. Pattern di Progettazione Utilizzati

### 3.1 Wrapper Pattern
Il `DatabaseWrapper` fornisce interfaccia MySQL su backend PostgreSQL.

### 3.2 Factory Pattern
Il metodo `prepare()` crea oggetti `PreparedStatement`.

### 3.3 MVC Semplificato
- **Model**: Query al database
- **View**: Template HTML/PHP
- **Controller**: Logica nei file PHP

### 3.4 Component Pattern
Navigazione riutilizzabile (`_nav.php`) e modal unificati (`modals.css`).

---

## 4. Lezioni Apprese

### 4.1 Migrazione Database
- Layer di astrazione per differenze sintattiche
- Placeholder: MySQL `?` vs PostgreSQL `$1, $2...`
- Sequenze: `AUTO_INCREMENT` vs `SERIAL`

### 4.2 Sicurezza
- Query parametrizzate essenziali
- Validazione lato client e server
- Sanitizzazione output con htmlspecialchars()

### 4.3 Responsive Design
- Mobile-first approach
- Trasformazione tabelle in card
- Touch-friendly buttons (min 44px)

### 4.4 Gestione Relazioni
- Foreign key constraints richiedono ordine eliminazione
- Nullable FK per mantenere storico (fatture pagate)

---

## 5. Struttura Repository

```
mediprenota/
|
+-- docs/
|   +-- RAPPORTO_PROGETTO.md      # Contesto e servizio
|   +-- DIAGRAMMI_ER_UML.md       # Design ER e UML
|   +-- DOCUMENTAZIONE_API.md     # API Swagger-style
|   +-- PROCESSO_SVILUPPO.md      # Questo documento
|   +-- ELABORATO_PROGETTO.md     # Documentazione accademica
|
+-- admin/                         # Backend admin
+-- doctor/                        # Backend medici
+-- patient/                       # Backend pazienti
+-- includes/                      # Helper PHP
+-- css/                           # Frontend CSS
+-- img/                           # Assets grafici
+-- *.php                          # Entry points
+-- replit.md                      # Documentazione progetto
```

---

## 6. Miglioramenti Implementati

1. **Sistema Fatturazione**: Generazione automatica, pagamento, annullamento
2. **Ricerca Avanzata**: Per specializzazione, filtro per date
3. **Design Unificato**: Classe .patient-page, modal system
4. **Responsive Layout**: Mobile, tablet, desktop
5. **Date Italiane**: Helper dedicato con formati multipli
6. **Scheda Paziente**: Pagina dettaglio con storico visite
7. **Gestione Sessioni**: Distinzione disponibili/passate/complete

---

*Processo di Sviluppo per MediPrenota - Sistema di Prenotazioni Mediche Online*
*Gennaio 2026*
