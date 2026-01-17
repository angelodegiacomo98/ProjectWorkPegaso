# MediPrenota - Documentazione API

## Documentazione delle API in stile Swagger/OpenAPI

---

## 1. Panoramica

MediPrenota utilizza un'architettura basata su form PHP con endpoint che gestiscono richieste GET e POST. Di seguito la documentazione delle "API" disponibili, intese come endpoint accessibili via HTTP.

### Informazioni Base

| Proprieta' | Valore |
|------------|--------|
| Base URL | `http://localhost:5000` |
| Versione | 2.0.0 |
| Formato | HTML (multipart/form-data per POST) |
| Autenticazione | Sessioni PHP |

---

## 2. Autenticazione

### 2.1 Login

Autentica un utente nel sistema.

```yaml
Endpoint: POST /login.php
Content-Type: application/x-www-form-urlencoded
```

**Parametri di Richiesta:**

| Nome | Tipo | Obbligatorio | Descrizione |
|------|------|--------------|-------------|
| useremail | string | Si' | Indirizzo email dell'utente |
| userpassword | string | Si' | Password dell'utente |

**Risposte:**

| Codice | Descrizione | Redirect |
|--------|-------------|----------|
| 302 | Login riuscito (Admin) | /admin/index.php |
| 302 | Login riuscito (Medico) | /doctor/index.php |
| 302 | Login riuscito (Paziente) | /patient/index.php |
| 200 | Credenziali errate | Rimane su /login.php con messaggio errore |

---

### 2.2 Registrazione (Fase 1)

Raccoglie i dati personali del nuovo paziente.

```yaml
Endpoint: POST /signup.php
Content-Type: application/x-www-form-urlencoded
```

**Parametri di Richiesta:**

| Nome | Tipo | Obbligatorio | Descrizione |
|------|------|--------------|-------------|
| fname | string | Si' | Nome |
| lname | string | Si' | Cognome |
| address | string | Si' | Indirizzo |
| nic | string | Si' | Codice fiscale (16 caratteri) |
| dob | date | Si' | Data di nascita (YYYY-MM-DD) |

---

### 2.3 Registrazione (Fase 2)

Completa la registrazione con email e password.

```yaml
Endpoint: POST /create-account.php
Content-Type: application/x-www-form-urlencoded
```

**Parametri di Richiesta:**

| Nome | Tipo | Obbligatorio | Descrizione |
|------|------|--------------|-------------|
| newemail | string | Si' | Indirizzo email |
| tele | string | No | Numero di telefono |
| newpassword | string | Si' | Password |
| cpassword | string | Si' | Conferma password |

---

### 2.4 Logout

```yaml
Endpoint: GET /logout.php
Risposta: 302 -> /login.php?action=logout
```

---

## 3. Gestione Pazienti

### 3.1 Dashboard Paziente

```yaml
Endpoint: GET /patient/index.php
Richiede: Sessione autenticata (usertype='p')
```

Mostra:
- Card benvenuto con ricerca medici
- Statistiche (medici, appuntamenti, fatture)
- Lista prossimi appuntamenti
- Quick actions

---

### 3.2 Lista Medici

```yaml
Endpoint: GET /patient/doctors.php
Richiede: Sessione autenticata (usertype='p')
```

**Parametri Query (opzionali):**

| Nome | Tipo | Descrizione |
|------|------|-------------|
| search | string | Filtra per nome, email o specializzazione |

---

### 3.3 Sessioni Disponibili

```yaml
Endpoint: GET /patient/schedule.php
Richiede: Sessione autenticata (usertype='p')
```

**Parametri Query (opzionali):**

| Nome | Tipo | Descrizione |
|------|------|-------------|
| search | string | Filtra per titolo, medico o specializzazione |
| sort | string | Ordina per: title, doctor, date |
| order | string | asc o desc |

Mostra sessioni future disponibili (nop > 0) e sessioni passate.

---

### 3.4 Prenotazione Visita

```yaml
Endpoint: POST /patient/booking.php
Content-Type: application/x-www-form-urlencoded
Richiede: Sessione autenticata (usertype='p')
```

**Parametri di Richiesta:**

| Nome | Tipo | Obbligatorio | Descrizione |
|------|------|--------------|-------------|
| scheduleid | int | Si' | ID della sessione selezionata |

**Azioni automatiche:**
1. Crea record appointment
2. Decrementa nop nella schedule
3. Genera fattura automatica (INV-YYYYMMDD-XXXX)

---

### 3.5 Visualizza Appuntamenti

```yaml
Endpoint: GET /patient/appointment.php
Richiede: Sessione autenticata (usertype='p')
```

Mostra appuntamenti con distinzione visiva:
- Futuri: sfondo verde, badge "IN PROGRAMMA", pulsante annulla
- Passati: sfondo grigio, badge "COMPLETATA"

---

### 3.6 Cancella Appuntamento

```yaml
Endpoint: GET /patient/delete-appointment.php?id={appoid}
Richiede: Sessione autenticata (usertype='p')
```

**Logica:**
1. Fatture pagate: mantiene ma scollega (appoid = NULL)
2. Fatture non pagate: elimina
3. Appuntamento: elimina

---

### 3.7 Le Mie Fatture

```yaml
Endpoint: GET /patient/invoices.php
Richiede: Sessione autenticata (usertype='p')
```

**Parametri Query (opzionali):**

| Nome | Tipo | Descrizione |
|------|------|-------------|
| search | string | Filtra per numero fattura o descrizione |
| status | string | Filtra per stato: pagata, da_pagare, scaduta |
| date_from | date | Data inizio |
| date_to | date | Data fine |

Mostra:
- Statistiche (totale, pagate, da saldare, importo)
- Tabella fatture con azioni
- Modal dettaglio e pagamento

---

### 3.8 Paga Fattura

```yaml
Endpoint: POST /patient/pay-invoice.php
Content-Type: application/x-www-form-urlencoded
Richiede: Sessione autenticata (usertype='p')
```

**Parametri:**

| Nome | Tipo | Descrizione |
|------|------|-------------|
| invoice_id | int | ID fattura |
| payment_method | string | carta_credito o bonifico |

---

## 4. Gestione Medici (Doctor)

### 4.1 Dashboard Medico

```yaml
Endpoint: GET /doctor/index.php
Richiede: Sessione autenticata (usertype='d')
```

Mostra:
- Card benvenuto con nome medico
- Statistiche (pazienti, appuntamenti, prossimi, sessioni)
- Lista prossimi appuntamenti
- Quick actions

---

### 4.2 Lista Pazienti

```yaml
Endpoint: GET /doctor/patient.php
Richiede: Sessione autenticata (usertype='d')
```

**Parametri Query:**

| Nome | Tipo | Descrizione |
|------|------|-------------|
| search | string | Filtra per nome, email o telefono |

---

### 4.3 Dettaglio Paziente

```yaml
Endpoint: GET /doctor/patient-detail.php?id={pid}
Richiede: Sessione autenticata (usertype='d')
```

Mostra:
- Card paziente con avatar e dati completi
- Storico appuntamenti con distinzione futuro/passato
- Contatto diretto (email, telefono)

---

### 4.4 Appuntamenti del Medico

```yaml
Endpoint: GET /doctor/appointment.php
Richiede: Sessione autenticata (usertype='d')
```

---

### 4.5 Sessioni del Medico

```yaml
Endpoint: GET /doctor/schedule.php
Richiede: Sessione autenticata (usertype='d')
```

---

### 4.6 Impostazioni Account

```yaml
Endpoint: GET/POST /doctor/settings.php
Richiede: Sessione autenticata (usertype='d')
```

---

## 5. Amministrazione

### 5.1 Dashboard Admin

```yaml
Endpoint: GET /admin/index.php
Richiede: Sessione autenticata (usertype='a')
```

Mostra statistiche globali del sistema.

---

### 5.2 Gestione Medici

#### Lista Medici
```yaml
Endpoint: GET /admin/doctors.php
Richiede: Sessione autenticata (usertype='a')
```

#### Aggiungi Medico
```yaml
Endpoint: POST /admin/add-new.php
```

**Parametri:**

| Nome | Tipo | Obbligatorio | Descrizione |
|------|------|--------------|-------------|
| name | string | Si' | Nome del medico |
| email | string | Si' | Email del medico |
| nic | string | Si' | Codice fiscale |
| tele | string | Si' | Telefono |
| spec | int | Si' | ID specializzazione |
| password | string | Si' | Password |

#### Modifica Medico
```yaml
Endpoint: POST /admin/edit-doc.php?id={docid}
```

#### Elimina Medico
```yaml
Endpoint: GET /admin/delete-doctor.php?id={docid}
```

---

### 5.3 Gestione Sessioni

#### Lista Sessioni
```yaml
Endpoint: GET /admin/schedule.php
```

#### Aggiungi Sessione
```yaml
Endpoint: POST /admin/add-session.php
```

**Parametri:**

| Nome | Tipo | Obbligatorio | Descrizione |
|------|------|--------------|-------------|
| docid | int | Si' | ID del medico |
| title | string | Si' | Titolo sessione |
| date | date | Si' | Data (YYYY-MM-DD) |
| time | time | Si' | Orario (HH:MM) |
| nop | int | Si' | Numero massimo pazienti |

#### Elimina Sessione
```yaml
Endpoint: GET /admin/delete-session.php?id={scheduleid}
```

---

### 5.4 Gestione Fatture (Admin)

```yaml
Endpoint: GET /admin/invoices.php
Richiede: Sessione autenticata (usertype='a')
```

**Parametri Query:**

| Nome | Tipo | Descrizione |
|------|------|-------------|
| search | string | Filtra per numero, paziente, descrizione |
| status | string | Filtra per stato |
| date_from | date | Data inizio |
| date_to | date | Data fine |

Mostra:
- Statistiche globali fatturazione
- Tabella tutte le fatture con filtri

---

### 5.5 Visualizzazione

#### Lista Appuntamenti
```yaml
Endpoint: GET /admin/appointment.php
```

#### Lista Pazienti
```yaml
Endpoint: GET /admin/patient.php
```

---

## 6. Oggetti di Risposta

### 6.1 Medico

```json
{
  "docid": 1,
  "docname": "Dr. Marco Bianchi",
  "docemail": "marco.bianchi@mediprenota.it",
  "doctel": "3331234567",
  "docnic": "BNCMRC70A01H501Z",
  "specialties": "Cardiologia"
}
```

### 6.2 Paziente

```json
{
  "pid": 1,
  "pname": "Giuseppe Verdi",
  "pemail": "giuseppe.verdi@email.it",
  "paddress": "Via Roma 123, Milano",
  "pnic": "VRDGPP80A01F205X",
  "pdob": "1980-01-01",
  "ptel": "3339876543"
}
```

### 6.3 Sessione

```json
{
  "scheduleid": 1,
  "docid": 1,
  "title": "Visita Cardiologica",
  "scheduledate": "2026-01-20",
  "scheduletime": "09:00:00",
  "nop": 10
}
```

### 6.4 Appuntamento

```json
{
  "appoid": 1,
  "pid": 1,
  "scheduleid": 1,
  "apponum": 1,
  "appodate": "2026-01-20",
  "doctor_name": "Dr. Marco Bianchi",
  "schedule_time": "09:00:00"
}
```

### 6.5 Fattura

```json
{
  "invoiceid": 1,
  "pid": 1,
  "appoid": 1,
  "invoice_number": "INV-20260120-0001",
  "invoice_date": "2026-01-15",
  "due_date": "2026-02-14",
  "amount": 50.00,
  "description": "Visita Cardiologica - Dr. Marco Bianchi",
  "status": "da_pagare",
  "payment_date": null,
  "payment_method": null
}
```

---

## 7. Codici di Errore

| Codice HTTP | Significato |
|-------------|-------------|
| 200 | Richiesta elaborata (inclusi errori form) |
| 302 | Redirect (successo o mancata autenticazione) |
| 404 | Pagina non trovata |
| 500 | Errore server |

---

*Documentazione API per MediPrenota - Sistema di Prenotazioni Mediche Online*
*Gennaio 2026*
