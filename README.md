# Pub Manager

Ezt a projektet egy iskolai beadandó feladat keretében készítettem.
A kiindulási alapot a tanár által biztosított Laravel projekt adta.

A feladat az italokhoz tartozó típusok és kiszerelések kezelésének
megvalósítása volt. Készítettem hozzá egy egyszerű webes felületet is,
hogy böngészőből is lehessen kezelni az adatokat.

## Felhasznált technológiák

- PHP
- Laravel 13
- SQLite
- HTML, CSS, JavaScript
- Bootstrap 5
- PHPUnit

## Funkciók

- Italok listázása
- Típusok és kiszerelések hozzáadása, módosítása és törlése
- Keresés az adatok között
- Adatbázis-műveletek külön szervizekben
- Műveletek naplózása külön fájlokba
- Automatizált tesztek

## Telepítés

A futtatáshoz PHP 8.4.1 vagy újabb verzió és Composer szükséges.

```bash
git clone https://github.com/mact3gron/Pub-Manager.git
cd Pub-Manager
composer install
```

Windows PowerShellben:

```powershell
Copy-Item .env.example .env
php artisan key:generate
New-Item database/database.sqlite -ItemType File
php artisan migrate --seed
php artisan serve
```

## Webes felület

A frontend a public/frontend könyvtárban található.

A szerver elindítása után az alábbi címen érhető el:

http://127.0.0.1:8000/frontend/index.html

Ha a szerver másik porton indul el, akkor a címben a portszámot
annak megfelelően kell módosítani.

## API végpontok

- /api/drinks
- /api/types
- /api/packages

## Tesztek futtatása

```bash
php artisan test
```

A fejlesztés során mind a 16 teszt sikeresen lefutott.

## Eredeti projekt

https://github.com/backend2026N/Pub

## Készítette

Farkas Tamás
