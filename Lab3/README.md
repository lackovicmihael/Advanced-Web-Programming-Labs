# Napredno Web programiranje: Laboratorijska vježba 3

Laravel aplikacija za evidenciju projekata (Laravel + Breeze, Blade).

## Opis

- Korisnici se sami registriraju, prijavljuju i odjavljuju (Laravel Breeze).
- Korisnik može otvoriti projekt i tako postaje njegov **voditelj**.
- Na projekt se može dodati više **članova tima** (biraju se među registriranim korisnicima).
- Projekt ima: naziv, opis, cijenu, obavljene poslove, datum početka i datum završetka.
- Na profilu (dashboardu) korisnik vidi projekte koje vodi i projekte na kojima je član.
- **Voditelj** mijenja sve podatke projekta i članove, a **član** samo atribut *obavljeni poslovi*.

## Što se nalazi u ovom repozitoriju

Repozitorij sadrži samo datoteke koje su dodane ili izmijenjene u odnosu na novi Laravel projekt s Breezeom. Cijeli Laravel (`vendor`, `node_modules` i ostalo) nije u repozitoriju i instalira se prema uputama niže.

```
├── app/
│   ├── Http/Controllers/ProjectController.php
│   └── Models/
│       ├── Project.php
│       └── User.php                (dodane metode projects() i memberProjects())
├── database/migrations/
│   ├── xxxx_create_projects_table.php
│   └── xxxx_create_project_user_table.php
├── resources/views/
│   ├── dashboard.blade.php
│   └── projects/
│       ├── create.blade.php
│       ├── edit.blade.php
│       └── show.blade.php
└── routes/web.php
```

## Preduvjeti

- PHP 8.2 ili noviji
- Composer
- Node.js i npm
- MySQL (npr. XAMPP) i phpMyAdmin

## Upute za pokretanje

### 1. Stvaranje Laravel projekta s Breezeom

```bash
composer create-project laravel/laravel projekti
cd projekti
composer require laravel/breeze --dev
php artisan breeze:install blade
```

Na pitanja koja Breeze postavi odaberi zadane opcije.

### 2. Kopiranje datoteka iz repozitorija

Datoteke iz ovog repozitorija kopiraj u mapu `projekti` na iste putanje (kao u strukturi iznad). Datoteke koje već postoje (`routes/web.php`, `resources/views/dashboard.blade.php`) zamijeni.

**Datoteku `app/Models/User.php` ne treba zamjenjivati.** Ako u repozitoriju nije cijela, u postojeću klasu `User` dodaj ove dvije metode:

```php
// Projekti u kojima je korisnik voditelj
public function projects()
{
    return $this->hasMany(Project::class);
}

// Projekti u kojima je korisnik član tima
public function memberProjects()
{
    return $this->belongsToMany(Project::class);
}
```

**Migracije:** ako su imena migracijskih datoteka u repozitoriju različita od onih koje Laravel generira, to nije problem. Važno je samo da migracija `create_projects_table` ima raniju vremensku oznaku u imenu od `create_project_user_table` (pivot tablica referencira `projects`).

### 3. Baza podataka (MySQL)

1. Pokreni **Apache** i **MySQL** u XAMPP-u.
2. U phpMyAdminu stvori praznu bazu naziva `projekti`.
3. U datoteci `.env` postavi:

```
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=projekti
DB_USERNAME=root
DB_PASSWORD=
```

4. Očisti cache konfiguracije i pokreni migracije:

```bash
php artisan config:clear
php artisan migrate
```

U phpMyAdminu se moraju pojaviti tablice `users`, `projects`, `project_user` i `migrations`.

### 4. Pokretanje aplikacije

U **prvom terminalu** (ostaje pokrenut):

```bash
npm install
npm run dev
```

U **drugom terminalu**:

```bash
php artisan serve
```

Aplikacija je dostupna na `http://127.0.0.1:8000`.

## Tijek demonstracije

Za prikaz rada trebaju dvije istovremene prijave: jedan običan prozor preglednika i jedan anonimni (incognito) prozor, jer obični prozori dijele sesiju.

**Priprema**

1. Prozor 1: na `/register` registriraj korisnika **Ana** (voditelj 1).
2. Prozor 2: na `/register` registriraj korisnika **Marko** (voditelj 2).
3. Ana: **Novi projekt** → ispuni sva polja (naziv "Projekt 1"), bez članova → **Spremi projekt**.
4. Marko: **Novi projekt** → ispuni sva polja (naziv "Projekt 2"), bez članova → **Spremi projekt**.
5. Ana: otvori Projekt 1 → **Uredi** → u polju *Članovi tima* označi Marka → **Spremi promjene**.

**Pred profesorom**

6. Prikaži dashboard oba korisnika (Ana vodi Projekt 1, Marko vodi Projekt 2 i član je Projekta 1).
7. Marko: otvori Projekt 2 → **Uredi** → u polju *Članovi tima* označi Anu → **Spremi promjene**.
8. Ana: osvježi dashboard. Projekt 2 se pojavljuje u popisu *Projekti na kojima sam član tima*.
9. (Po potrebi) član otvori projekt → **Uredi** → vidi samo polje *Obavljeni poslovi*.

Članove na projekt može dodavati samo njegov voditelj.

## Implementacija ukratko

| Zahtjev | Rješenje |
|---|---|
| Registracija, prijava, odjava | Laravel Breeze (Blade) |
| Tablica `projects` | Migracija s atributima projekta i stranim ključem `user_id` (voditelj) |
| Članovi tima | Pivot tablica `project_user`, veza `belongsToMany` |
| Voditelj projekta | `user_id` se postavlja automatski preko `Auth::user()->projects()->create(...)` |
| Profil korisnika | `dashboard.blade.php` ispisuje `projects` i `memberProjects` prijavljenog korisnika |
| Ovlasti | `ProjectController`: voditelj validira i sprema sva polja, član samo `obavljeni_poslovi`; ostali dobivaju 403 |

## Moguće greške

| Problem | Rješenje |
|---|---|
| Tablice se ne pojavljuju u phpMyAdminu | Aplikacija koristi SQLite. Provjeri `.env`, pokreni `php artisan config:clear` i `php artisan migrate`. |
| Greška pri povezivanju s bazom | Provjeri je li MySQL pokrenut i postoji li baza `projekti`. |
| Stranica bez stilova | Nije pokrenut `npm run dev`. |
| Greška 419 | Istekla sesija. Osvježi stranicu i ponovi. |
| Drugi korisnik nije na popisu članova | Nije registriran. |
| 403 | Korisnik nije voditelj ni član tog projekta (očekivano ponašanje). |