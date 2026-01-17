# MediPrenota - Diagrammi ER e UML

## Documentazione dei Diagrammi di Design

---

## 1. Diagramma Entity-Relationship (ER)

### 1.1 Schema ER Testuale

```
+----------------+       +----------------+       +----------------+
|    WEBUSER     |       |    PATIENT     |       |    DOCTOR      |
+----------------+       +----------------+       +----------------+
| PK email       |<----->| PK pid         |       | PK docid       |
|    usertype    |       |    pemail (FK) |       |    docemail    |
+----------------+       |    pname       |       |    docname     |
                         |    ppassword   |       |    docpassword |
                         |    paddress    |       |    docnic      |
                         |    pnic        |       |    doctel      |
                         |    pdob        |       | FK specialties |
                         |    ptel        |       +-------+--------+
                         +-------+--------+               |
                                 |                        |
                                 |                        |
                                 v                        v
                         +----------------+       +----------------+
                         |  APPOINTMENT   |       |   SCHEDULE     |
                         +----------------+       +----------------+
                         | PK appoid      |       | PK scheduleid  |
                         | FK pid         |<----->| FK docid       |
                         | FK scheduleid  |       |    title       |
                         |    apponum     |       |    scheduledate|
                         |    appodate    |       |    scheduletime|
                         +-------+--------+       |    nop         |
                                 |                +----------------+
                                 |
                                 v
                         +----------------+
                         |    INVOICE     |
                         +----------------+
                         | PK invoiceid   |
                         | FK pid         |
                         | FK appoid      |
                         |  invoice_number|
                         |  invoice_date  |
                         |  due_date      |
                         |  amount        |
                         |  description   |
                         |  status        |
                         |  payment_date  |
                         |  payment_method|
                         +----------------+

+----------------+       +----------------+
|    ADMIN       |       |  SPECIALTIES   |
+----------------+       +----------------+
| PK aemail      |       | PK id          |
|    apassword   |       |    sname       |
+----------------+       +----------------+
```

### 1.2 Descrizione delle Entita'

#### WEBUSER (Utente Web)
Gestisce l'autenticazione e il tipo di utente nel sistema.

| Attributo | Tipo | Descrizione |
|-----------|------|-------------|
| email | VARCHAR(255) PK | Email dell'utente (chiave primaria) |
| usertype | CHAR(1) | Tipo utente: 'a'=admin, 'd'=doctor, 'p'=patient |

#### PATIENT (Paziente)
Contiene i dati anagrafici dei pazienti.

| Attributo | Tipo | Descrizione |
|-----------|------|-------------|
| pid | SERIAL PK | ID univoco paziente |
| pemail | VARCHAR(255) | Email del paziente |
| pname | VARCHAR(255) | Nome completo |
| ppassword | VARCHAR(255) | Password |
| paddress | VARCHAR(255) | Indirizzo di residenza |
| pnic | VARCHAR(20) | Codice fiscale (16 caratteri) |
| pdob | DATE | Data di nascita |
| ptel | VARCHAR(15) | Numero di telefono |

#### DOCTOR (Medico)
Contiene i dati dei medici.

| Attributo | Tipo | Descrizione |
|-----------|------|-------------|
| docid | SERIAL PK | ID univoco medico |
| docemail | VARCHAR(255) | Email del medico |
| docname | VARCHAR(255) | Nome completo |
| docpassword | VARCHAR(255) | Password |
| docnic | VARCHAR(20) | Codice fiscale (16 caratteri) |
| doctel | VARCHAR(15) | Numero di telefono |
| specialties | INT FK | Riferimento alla specializzazione |

#### SCHEDULE (Sessione/Disponibilita')
Definisce le sessioni disponibili per le visite.

| Attributo | Tipo | Descrizione |
|-----------|------|-------------|
| scheduleid | SERIAL PK | ID univoco sessione |
| docid | INT FK | Riferimento al medico |
| title | VARCHAR(255) | Titolo della sessione |
| scheduledate | DATE | Data della sessione |
| scheduletime | TIME | Orario della sessione |
| nop | INT | Numero massimo di pazienti (0 = completa) |

#### APPOINTMENT (Appuntamento)
Registra le prenotazioni effettuate.

| Attributo | Tipo | Descrizione |
|-----------|------|-------------|
| appoid | SERIAL PK | ID univoco appuntamento |
| pid | INT FK | Riferimento al paziente |
| scheduleid | INT FK | Riferimento alla sessione |
| apponum | INT | Numero progressivo appuntamento |
| appodate | DATE | Data dell'appuntamento |

#### INVOICE (Fattura)
Gestisce la fatturazione delle prestazioni.

| Attributo | Tipo | Descrizione |
|-----------|------|-------------|
| invoiceid | SERIAL PK | ID univoco fattura |
| pid | INT FK | Riferimento al paziente |
| appoid | INT FK NULL | Riferimento all'appuntamento (nullable) |
| invoice_number | VARCHAR(50) | Numero fattura (INV-YYYYMMDD-XXXX) |
| invoice_date | DATE | Data emissione |
| due_date | DATE | Data scadenza |
| amount | DECIMAL(10,2) | Importo in EUR |
| description | TEXT | Descrizione prestazione |
| status | VARCHAR(20) | Stato: da_pagare, pagata, scaduta, annullata |
| payment_date | DATE NULL | Data pagamento |
| payment_method | VARCHAR(50) NULL | Metodo: carta_credito, bonifico |

#### SPECIALTIES (Specializzazioni)
Elenco delle 56 specializzazioni mediche italiane.

| Attributo | Tipo | Descrizione |
|-----------|------|-------------|
| id | INT PK | ID specializzazione |
| sname | VARCHAR(50) | Nome specializzazione in italiano |

#### ADMIN (Amministratore)
Credenziali degli amministratori del sistema.

| Attributo | Tipo | Descrizione |
|-----------|------|-------------|
| aemail | VARCHAR(255) PK | Email amministratore |
| apassword | VARCHAR(255) | Password |

---

## 2. Relazioni tra Entita'

### 2.1 Cardinalita' delle Relazioni

| Relazione | Cardinalita' | Descrizione |
|-----------|-------------|-------------|
| PATIENT - APPOINTMENT | 1:N | Un paziente puo' avere molti appuntamenti |
| PATIENT - INVOICE | 1:N | Un paziente puo' avere molte fatture |
| DOCTOR - SCHEDULE | 1:N | Un medico puo' avere molte sessioni |
| SCHEDULE - APPOINTMENT | 1:N | Una sessione puo' avere molti appuntamenti |
| APPOINTMENT - INVOICE | 1:1 | Un appuntamento genera una fattura |
| DOCTOR - SPECIALTIES | N:1 | Molti medici possono avere la stessa specializzazione |
| WEBUSER - PATIENT | 1:1 | Corrispondenza email per autenticazione |
| WEBUSER - DOCTOR | 1:1 | Corrispondenza email per autenticazione |
| WEBUSER - ADMIN | 1:1 | Corrispondenza email per autenticazione |

---

## 3. Diagrammi UML

### 3.1 Diagramma dei Casi d'Uso (Use Case Diagram)

```
+----------------------------------------------------------+
|                    MEDIPRENOTA SYSTEM                     |
+----------------------------------------------------------+
|                                                          |
|  +--------+                                              |
|  | Paziente |                                            |
|  +----+----+                                             |
|       |                                                  |
|       +---> [Registrazione Account]                      |
|       +---> [Login]                                      |
|       +---> [Visualizza Medici]                          |
|       +---> [Cerca per Specializzazione]                 |
|       +---> [Prenota Appuntamento]                       |
|       +---> [Visualizza Appuntamenti]                    |
|       +---> [Cancella Appuntamento]                      |
|       +---> [Visualizza Fatture]                         |
|       +---> [Paga Fattura]                               |
|       +---> [Modifica Profilo]                           |
|                                                          |
|  +--------+                                              |
|  | Medico  |                                             |
|  +----+----+                                             |
|       |                                                  |
|       +---> [Login]                                      |
|       +---> [Visualizza Dashboard]                       |
|       +---> [Visualizza Appuntamenti]                    |
|       +---> [Visualizza Lista Pazienti]                  |
|       +---> [Visualizza Dettaglio Paziente]              |
|       +---> [Visualizza Sessioni]                        |
|       +---> [Modifica Impostazioni]                      |
|                                                          |
|  +--------+                                              |
|  | Admin   |                                             |
|  +----+----+                                             |
|       |                                                  |
|       +---> [Login]                                      |
|       +---> [Visualizza Dashboard]                       |
|       +---> [Gestisce Medici] (CRUD)                     |
|       +---> [Gestisce Sessioni] (CRUD)                   |
|       +---> [Visualizza Appuntamenti]                    |
|       +---> [Visualizza Pazienti]                        |
|       +---> [Gestisce Fatture]                           |
|       +---> [Filtra Fatture per Data]                    |
|                                                          |
+----------------------------------------------------------+
```

### 3.2 Diagramma delle Classi (Class Diagram)

```
+------------------------+
|     DatabaseWrapper    |
+------------------------+
| - conn: resource       |
+------------------------+
| + __construct()        |
| + query(sql, params)   |
| + prepare(sql)         |
| + real_escape_string() |
+------------------------+
          |
          v
+------------------------+
|   PreparedStatement    |
+------------------------+
| - conn: resource       |
| - sql: string          |
| - paramCount: int      |
+------------------------+
| + __construct()        |
| + bind_param(types,...)| 
| + execute()            |
+------------------------+
          |
          v
+------------------------+
|     ResultWrapper      |
+------------------------+
| - result: resource     |
| + num_rows: int        |
+------------------------+
| + __construct()        |
| + fetch_assoc()        |
| + fetch_array()        |
+------------------------+

+------------------------+
|     DateHelper         |
+------------------------+
| + formatDateItalian()  |
| + getItalianDayName()  |
| + getItalianMonthName()|
+------------------------+
```

### 3.3 Diagramma di Sequenza - Prenotazione con Fattura

```
Paziente        Browser        booking.php      Database
    |               |               |               |
    |--[1] Seleziona sessione----->|               |
    |               |               |               |
    |               |--[2] Verifica disponibilita'->|
    |               |               |               |
    |               |               |--[3] SELECT schedule->|
    |               |               |               |
    |               |               |<--[4] nop > 0---------|
    |               |               |               |
    |               |               |--[5] INSERT appointment>|
    |               |               |               |
    |               |               |--[6] UPDATE schedule nop>|
    |               |               |               |
    |               |               |--[7] INSERT invoice---->|
    |               |               |               |
    |               |               |<--[8] Conferma--------|
    |               |               |               |
    |<--[9] Pagina conferma---------|               |
    |               |               |               |
```

### 3.4 Diagramma di Sequenza - Annullamento Appuntamento

```
Paziente        Browser     delete-appointment.php   Database
    |               |               |                   |
    |--[1] Click Annulla----------->|                   |
    |               |               |                   |
    |               |               |--[2] UPDATE invoice SET appoid=NULL
    |               |               |      WHERE status='pagata'-->|
    |               |               |                   |
    |               |               |--[3] DELETE invoice
    |               |               |      WHERE appoid=?--------->|
    |               |               |                   |
    |               |               |--[4] DELETE appointment
    |               |               |      WHERE appoid=?--------->|
    |               |               |                   |
    |               |               |<--[5] Conferma------------|
    |               |               |                   |
    |<--[6] Redirect appointment.php|                   |
    |               |               |                   |
```

### 3.5 Diagramma degli Stati - Fattura

```
                    Creazione automatica
+-------------+     alla prenotazione     +-------------+
|   (start)   |-------------------------->| DA_PAGARE   |
+-------------+                           +------+------+
                                                 |
                    +----------------------------+----------------------------+
                    |                            |                            |
                    v                            v                            v
           +----------------+           +----------------+           +----------------+
           |    PAGATA      |           |    SCADUTA     |           |   ANNULLATA    |
           +----------------+           +----------------+           +----------------+
           | payment_date   |           | due_date <     |           | appuntamento   |
           | payment_method |           |   CURRENT_DATE |           | cancellato     |
           +-------+--------+           +-------+--------+           +-------+--------+
                   |                            |                            |
                   v                            v                            v
           +----------------+           +----------------+           +----------------+
           |    (end)       |           |    (end)       |           |    (end)       |
           +----------------+           +----------------+           +----------------+
```

---

## 4. Schema SQL PostgreSQL

```sql
-- Creazione tabelle per MediPrenota

CREATE TABLE admin (
  aemail VARCHAR(255) PRIMARY KEY,
  apassword VARCHAR(255)
);

CREATE TABLE specialties (
  id INT PRIMARY KEY,
  sname VARCHAR(50)
);

CREATE TABLE patient (
  pid SERIAL PRIMARY KEY,
  pemail VARCHAR(255),
  pname VARCHAR(255),
  ppassword VARCHAR(255),
  paddress VARCHAR(255),
  pnic VARCHAR(20),
  pdob DATE,
  ptel VARCHAR(15)
);

CREATE TABLE doctor (
  docid SERIAL PRIMARY KEY,
  docemail VARCHAR(255),
  docname VARCHAR(255),
  docpassword VARCHAR(255),
  docnic VARCHAR(20),
  doctel VARCHAR(15),
  specialties INT REFERENCES specialties(id)
);

CREATE TABLE schedule (
  scheduleid SERIAL PRIMARY KEY,
  docid INT REFERENCES doctor(docid),
  title VARCHAR(255),
  scheduledate DATE,
  scheduletime TIME,
  nop INT
);

CREATE TABLE appointment (
  appoid SERIAL PRIMARY KEY,
  pid INT REFERENCES patient(pid),
  scheduleid INT REFERENCES schedule(scheduleid),
  apponum INT,
  appodate DATE
);

CREATE TABLE invoice (
  invoiceid SERIAL PRIMARY KEY,
  pid INT REFERENCES patient(pid),
  appoid INT REFERENCES appointment(appoid) NULL,
  invoice_number VARCHAR(50),
  invoice_date DATE,
  due_date DATE,
  amount DECIMAL(10,2),
  description TEXT,
  status VARCHAR(20) DEFAULT 'da_pagare',
  payment_date DATE,
  payment_method VARCHAR(50)
);

CREATE TABLE webuser (
  email VARCHAR(255) PRIMARY KEY,
  usertype CHAR(1)
);
```

---

*Diagrammi ER e UML per MediPrenota - Sistema di Prenotazioni Mediche Online*
*Gennaio 2026*
