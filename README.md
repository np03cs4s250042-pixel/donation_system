# Donation & Charity Management System

NGO donation system: track donors and donations. No login – open access for admin use.

## Features

- **Dashboard** – Total donors, donations, amount; chart of donations by month; recent donors and donations
- **Donors** – Full CRUD (add, list, edit, delete) with name, email, phone, location
- **Donations** – Full CRUD linked to donors; add form has Ajax donor auto-fill by email
- **Search** – By name, location, amount range, date range; live name search (Ajax)
- **Security** – Prepared statements, `htmlspecialchars` for output

## Setup

1. **Database** – `config/db.php` connects to MySQL. If database `donation_system` does not exist, it is created with donors, donations and sample data.
2. **Config** – Edit `config/db.php` for your MySQL host/user/password (default: root, no password).
3. **Run** – Open `http://localhost/donation_system/public/`

No login or signup. All pages are open access.

## Structure

```
donation_system/
├── config/
│   └── db.php           # DB connection + auto-create DB/tables if missing
├── includes/
│   ├── init.php         # Loads db + functions
│   ├── header.php
│   ├── footer.php
│   └── functions.php    # e() for XSS escaping
├── public/
│   ├── index.php        # Dashboard + chart
│   ├── donors.php, add_donor.php, edit_donor.php, delete_donor.php
│   ├── donations.php, add_donation.php, edit_donation.php, delete_donation.php
│   ├── search.php
│   ├── ajax_get_donor.php
│   └── ajax_search.php
└── assets/
    ├── css/style.css
    └── js/ajax.js
```
