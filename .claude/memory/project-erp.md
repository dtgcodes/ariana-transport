---
name: ariana-erp-project
description: Ariana Towing and Transport ERP system — stack, credentials, modules built
metadata:
  type: project
---

Full Laravel ERP for Ariana Towing and Transport, INC built at /Users/izharulhak/Herd/arianatransport.

**Stack:** Laravel 11, PHP 8.4, MySQL (arianatransport DB), Breeze auth, Spatie Permissions, DomPDF, Maatwebsite Excel, Livewire installed

**DB:** MySQL, host 127.0.0.1, DB: arianatransport, user: root, pass: Haq@booni1

**Admin login:** admin@arianatransport.com / Admin@2026

**URL:** http://arianatransport.test (Laravel Herd)

**Roles:** super_admin, operations_manager, dispatcher, accountant, data_entry (60 permissions across 15 modules)

**Modules built:**
- Dashboard with charts (Chart.js), stats, expiry alerts
- Customers (CRUD, statement, outstanding balance)
- Export Container Jobs (full CRUD + invoice button)
- Import Container Jobs (full CRUD)
- Vehicle Transport Jobs (full CRUD + pre/post damage notes)
- Auto Recovery Jobs (full CRUD)
- Drivers (CRUD, license expiry alerts)
- Fleet Vehicles (CRUD, maintenance records, insurance/registration expiry)
- Invoices (PDF via DomPDF, auto-number INV-YYYY-NNNN)
- Payments (auto-created with invoices, balance calculation)
- Receipts (auto-generated on payment, PDF download)
- Documents (file upload, polymorphic)
- Reports (9 report types)

**Layout:** Dark sidebar (#0f172a), professional ERP design, responsive, badges, alerts

**Why:** User built this from scratch in one session on 2026-06-09.
