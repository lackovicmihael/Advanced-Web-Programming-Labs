# Diplomski radovi – PHP projekt

Projekt je izrađen u sklopu laboratorijskih vježbi. Omogućuje dohvaćanje diplomskih radova sa STUP stranica, obradu podataka i njihovo spremanje u MySQL bazu podataka.

## Korištene tehnologije

- PHP
- MySQL
- HTML
- XAMPP
- PDO
- cURL
- DOMDocument i DOMXPath

## Pokretanje projekta

1. Instalirati i pokrenuti **XAMPP**.
2. U XAMPP Control Panelu pokrenuti **Apache** i **MySQL**.
3. Kopirati projekt u mapu `htdocs` unutar XAMPP instalacije.
4. Otvoriti phpMyAdmin na adresi `http://localhost/phpmyadmin`.
5. Kreirati bazu podataka pod nazivom `radovi`.
6. Ako SQL datoteka postoji u projektu, uvesti je u bazu putem phpMyAdmina.
7. Provjeriti postavke povezivanja s bazom u PHP datotekama.
8. U pregledniku otvoriti:

   `http://localhost/naziv-mape-projekta/`

## Napomena

Za ispravan rad potrebno je imati pokrenute Apache i MySQL servise u XAMPP-u te omogućenu PHP cURL ekstenziju.