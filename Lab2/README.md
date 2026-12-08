# LV2 – Kriptiranje dokumenata na serveru, parsiranje XML-a

## Sadržaj

| Datoteka | Opis |
|---|---|
| `backup.php` | **Zadatak 1:** backup baze u `.txt` (INSERT naredbe) i sažimanje u `.txt.gz` |
| `kljuc.php` | Zajednička konfiguracija za Zadatak 2 (metoda, ključ, mape) |
| `upload.php` | **Zadatak 2:** upload pdf/jpeg/png i kriptiranje (OpenSSL, AES-256-CBC) |
| `prikaz.php` | **Zadatak 2:** dekriptiranje datoteka i linkovi za preuzimanje |
| `profili.php` | **Zadatak 3:** parsiranje `LV2.xml` i prikaz profila osoba |
| `LV2.xml` | Ulazni podaci (100 osoba) |

Mape `uploads/` i `dekriptirano/` skripte kreiraju same.

## Zahtjevi

- XAMPP (Apache + MySQL) ili drugi PHP server
- PHP ekstenzije: `openssl`, `mysqli`, `zlib` (uključene u XAMPP-u)
- Internet veza (slike u Zadatku 3 učitavaju se s robohash.org)

## Pokretanje

1. Kopiraj sve datoteke u `C:\xampp\htdocs\lv2\`.
2. Pokreni **Apache** i **MySQL** u XAMPP Control Panelu.
3. U `backup.php` postavi podatke za spajanje na bazu:
   ```php
   $baza = 'naziv_baze';   // ime tvoje baze
   $korisnik = 'root';
   $lozinka = '';
   ```
4. Otvori u pregledniku:

| Zadatak | URL | Očekivano |
|---|---|---|
| 1 | `http://localhost/lv2/backup.php` | Nastaju `backup_*.txt` i `backup_*.txt.gz` |
| 2 | `http://localhost/lv2/upload.php` | Upload datoteke; u `uploads/` nastaje `.enc` datoteka |
| 2 | `http://localhost/lv2/prikaz.php` | Popis dekriptiranih dokumenata s linkovima |
| 3 | `http://localhost/lv2/profili.php` | Profili 100 osoba iz XML-a |

Za Zadatak 2 prvo uploadaj barem jedan dokument (`upload.php`), a tek zatim otvori `prikaz.php`.

## Napomene

- Ključ za kriptiranje nalazi se u `kljuc.php`. Za pravu primjenu ne bi smio biti u kodu niti na GitHubu, pa ga prije objave promijeni ili izbaci.
- Mape `uploads/`, `dekriptirano/` i `backup_*` datoteke ne treba stavljati na GitHub (dodaj ih u `.gitignore`).
- `prikaz.php` sprema dekriptirane kopije na server radi linkova. Sigurnija varijanta bila bi dekriptiranje u memoriji i izravno slanje datoteke pregledniku.

## Predloženi `.gitignore`

```
uploads/
dekriptirano/
backup_*
```
