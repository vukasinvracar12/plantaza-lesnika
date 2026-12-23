# Evidencija plantaže lešnika

Ovo je moj projekat iz predmeta Uvod u softversko inženjerstvo (Vukašin Vračar, IT 20/2024).

Aplikacija je napravljena za plantažu lešnika koju zajedno drži više vlasnika. Do sada se sve vodilo na papiru, pa ovde može da se vodi na jednom mestu:

- troškovi i kategorije troškova (đubrivo, gorivo, oprema...),
- berba po parcelama, uz računanje prinosa po stablu,
- obračun troškova među vlasnicima, da se vidi ko kome koliko duguje, i potvrda obračuna,
- radovi na parcelama (orezivanje, prskanje...).

Korisnici mogu biti vlasnik ili radnik. Vlasnik vidi sve, a radnik samo unosi berbe i radove. Postoji i mali REST API za troškove.

## Šta treba da bude instalirano

| Alat | Verzija sa kojom sam radio |
|---|---|
| XAMPP (MySQL/MariaDB) | MySQL mora da bude pokrenut |
| PHP | 8.2.12 (treba najmanje 8.2) |
| Composer | 2.10.1 |
| Node.js | 26.3.0 (na GitHub CI-ju se koristi 22) |
| npm | 11.16.0 |
| Git | 2.55 |
| Laravel | 12 |

## Kako se preuzima projekat

```
git clone https://github.com/vukasinvracar12/plantaza-lesnika.git
cd plantaza-lesnika
```

## Instalacija paketa

```
composer install
npm install
```

## Podešavanje .env fajla

Prvo se napravi .env od primera i generiše ključ:

```
copy .env.example .env
php artisan key:generate
```

Posle toga otvori `.env` i podesi bazu ovako (MySQL u XAMPP-u mora da radi):

```
DB_CONNECTION=mariadb
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=plantaza
DB_USERNAME=root
DB_PASSWORD=
```

## Baza i početni podaci

```
php artisan migrate
php artisan db:seed
```

Ako baza `plantaza` ne postoji, `migrate` pita da li da je napravi, treba odgovoriti sa Yes. Seeder ubacuje korisnike, kategorije troškova, parcele i nekoliko troškova.

## Frontend

```
npm run build
```

## Pokretanje i zaustavljanje

```
php artisan serve
```

Aplikacija se onda otvara na http://127.0.0.1:8000

Za zaustavljanje se u istom prozoru pritisne Ctrl+C.

## Korisnici za prijavu

Svi imaju lozinku `password123`.

| Korisnik | Email | Uloga |
|---|---|---|
| Marko Ilić | marko@plantaza.test | vlasnik |
| Dragan Petrović | dragan@plantaza.test | vlasnik |
| Jovana Nikolić | jovana@plantaza.test | radnik |

## Testovi

Svi testovi odjednom:

```
php artisan test
```

Samo jedan test (po nazivu klase):

```
php artisan test --filter=ExpenseTest
```

Testovi rade na SQLite bazi u memoriji, tako da ne diraju pravu bazu. Provera stila koda (Pint):

```
vendor/bin/pint --test
```

## REST API

Prvo se prijavi i dobije se token:

```
POST /api/login
{"email": "marko@plantaza.test", "password": "password123"}
```

Sa tim tokenom (u zaglavlju `Authorization: Bearer <token>`, uz `Accept: application/json`) mogu da se koriste rute za troškove. Dozvoljene su samo vlasniku.

| Metoda | Ruta | Šta radi |
|---|---|---|
| GET | /api/expenses | vraća sve troškove |
| GET | /api/expenses/{id} | vraća jedan trošak |
| POST | /api/expenses | dodaje novi trošak |
| PUT | /api/expenses/{id} | menja trošak |
| DELETE | /api/expenses/{id} | briše trošak |

Ako se pozove bez tokena, vraća se greška 401.

## Licenca

MIT, tekst licence je u fajlu LICENSE.