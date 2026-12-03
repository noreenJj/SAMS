# IDENTITY SYSTEM ANALYSIS

**Tarehe:** 2026-11-06 12:01
**Module:** 1 - Identity & Access
**Database:** mis_update

## Muhtasari

| Kipimo | Thamani |
|--------|---------|
| Watumiaji | 4,085 |
| Internal (account_type=1) | 76 (1.8%) |
| External (account_type=2) | 4,010 (98.2%) |
| Roles (Spatie) | 18 |
| Permissions | 367 |
| Watumiaji wenye role 41 (Customer) | 4,008 |
| Watumiaji wenye role 45 (Exhibitor) | 3 |
| Watumiaji wasio na role | 1 |

## Ukweli Muhimu

1. Mfumo unatumia **\users.role\ (string) → LEFT JOIN \oles.id\**, SIO Spatie \model_has_roles\
2. \ssignRole()\ inatumika mara 1 tu (usersController)
3. \$user->roles\ (Spatie) itakuwa **tupu** kwa users wengi
4. Code inatumia \ccount_type\ kuliko \ole\ kwa authorization

## Roles 18 (Spatie)

| ID | Role | Aina | Watumiaji |
|----|------|------|-----------|
| 20 | Super Admin | Internal | 14 |
| 21 | admin | Internal | 0 |
| 29 | ICT-Officer | Internal | 1 |
| 34 | SAC Officer | Internal | 27 |
| 35 | Manager Of ICT | Internal | 0 |
| 36 | Director of Trade Promotion (DTP) | Internal | 2 |
| 37 | Director General (DG) | Internal | 1 |
| 38 | Chief Accountant (CA) | Internal | 0 |
| 39 | Internal Auditor | Internal | 1 |
| 40 | Accountant Officer | Internal | 12 |
| 41 | Customer | External | 4,008 |
| 42 | Trade Officer | Internal | 1 |
| 43 | Principal Trade Officer | Internal | 1 |
| 44 | MIT | Internal | 0 |
| 45 | Exhibitor | External | 3 |
| 46 | Badges Printer | Internal | 0 |
| 47 | Uploader | Internal | 13 |
| 48 | Manager Trade Promotion/Marketing | Internal | 1 |

## Matatizo 12

### Bugs za Haraka (Fix Leo)
- [ ] SQL injection kwenye authController (DB::update with string interpolation)
- [ ] logout() inaita Auth::logoutOtherDevices(\->password) lakini \->password haipo
- [ ] companies.php: relationship inatumia 'companyID' lakini table ina 'companyId'

### Schema Issues (Migrations)
- [ ] users.id haina AUTO_INCREMENT
- [ ] users.role ni varchar (inapaswa bigint + FK)
- [ ] users.account_type ni varchar (inapaswa tinyint/enum)
- [ ] users.myCompany ni varchar (inapaswa company_id + FK)
- [ ] Duplication: users.role vs Spatie model_has_roles
- [ ] Duplication: logins table vs personal_access_tokens

### Code Issues
- [ ] User model haina relationships (company, bookings, etc.)
- [ ] 367 permissions na naming isiyo standard
- [ ] usersController inafanya LEFT JOIN manually badala ya relationship

### Data Issues
- [ ] 2 users wa External hawana role 41 (check inconsistency)
- [ ] 1 user hana role kabisa

## Mpango wa Utekelezaji

### Awamu 1: Fix Bugs za Haraka (Leo)
1. Fix authController SQL injection
2. Fix logout() bug
3. Fix companies.php relationship bug

### Awamu 2: Migrations za Tables Zilizopo
1. users
2. roles
3. permissions
4. model_has_roles
5. model_has_permissions
6. role_has_permissions
7. personal_access_tokens
8. logins
9. audits

### Awamu 3: Relationships Kwenye Models
1. User::company()
2. User::bookings()
3. User::badges()
4. Company::users()
5. Company::bookings()

### Awamu 4: Refactor Role System
1. Chagua: users.role pekee au Spatie pekee
2. Unda migration ya data
3. Update code

### Awamu 5: Permissions Cleanup
1. Standardize naming
2. Remove duplicates (367 → ~150)
3. Update views

## Notes za Ziada

- Sanctum ipo (HasApiTokens) — API auth inafanya kazi
- Auditing ipo (OwenIt) — compliance nzuri
- Spatie ipo (HasRoles) — lakini haijatumika vizuri
- \ccount_type\ ni "logical role" — inatumika mara 20+ kwenye code
