# IMPROVEMENT MAP - tradefair.tantrade.go.tz

**Tarehe:** 2026-11-06
**Database:** mis_update
**Tables:** 125 | **Models:** 116 | **Migrations:** 0 | **FK Constraints:** 0
**Eloquent usage:** 831 (nzuri!) | **DB::table:** 17 (kidogo)
**Spatie Permission:** Imewekwa ✅

## Hali ya Sasa
- [x] Database inafanya kazi (125 tables)
- [x] Eloquent inatumika (831 queries)
- [x] Spatie Permission imewekwa
- [x] Auditing imewekwa (OwenIt)
- [ ] Hakuna migrations
- [ ] Hakuna FK constraints
- [ ] Relationships 1 tu kati ya 116 models
- [ ] Primary keys hazina AUTO_INCREMENT
- [ ] Duplication: users.role (string) + Spatie roles

## Ukweli Muhimu
- \ccount_type\ (1=Internal, 2=External) ni "logical role"
- \users.role\ = Spatie role ID (string) — inatumika mara 2 tu kwenye code
- Code nyingi zinatumia \ccount_type\ kuliko \ole\
- Model \companies\ ina relationship moja tu — na ina BUG (companyId vs companyID)

## Modules Tano

### Module 1: Identity & Access
**Status:** ⏳ Kuchunguza
**Tables:** users, roles, permissions, model_has_roles, model_has_permissions, role_has_permissions
**Issues:**
- users.id haina AUTO_INCREMENT
- users.role (string) vs Spatie roles (table) — duplication
- account_type ni string badala ya enum
- User model haina relationships
**Fix:** Enum, relationships, choose Spatie

### Module 2: Companies & Sectors
**Status:** ⏳ Kuchunguza
**Issues:**
- BUG: company_admins.companyId vs model companyID
- Model jina companies (plural)
- Hakuna relationships
**Fix:** Fix bug, rename model, relationships

### Module 3: Space Booking
**Status:** ⏳ Kuchunguza
**Issues:** Hakuna relationships, exhibition_year ni varchar, booking_status ni string
**Fix:** Enums, relationships, FK constraints

### Module 4: Payments & Invoices
**Status:** ⏳ Kuchunguza
**Issues:** total_amount/amount_paid/balance ni varchar (inapaswa DECIMAL)
**Fix:** Change to DECIMAL, enums, relationships

### Module 5: Badges & Tickets
**Status:** ⏳ Kuchunguza
**Issues:** ticket_amount ni double (bora DECIMAL), hakuna relationships
**Fix:** DECIMAL, relationships

## Hatua za Utekelezaji
1. [ ] Backup database + code (git)
2. [ ] Fix Module 1 (Identity) — msingi
3. [ ] Fix Module 2 (Companies)
4. [ ] Andika migrations kwa modules 1-2
5. [ ] Fix Module 3 (Booking)
6. [ ] Fix Module 4 (Payments)
7. [ ] Fix Module 5 (Badges/Tickets)
8. [ ] Ongeza FK constraints hatua kwa hatua
9. [ ] Zima debugbar kwenye production
10. [ ] Futa backup files (company-backup.blade.php, etc.)
