# Tilausjärjestelmä

PHP:llä tehty tilausjärjestelmä, jossa voi hallita tilauksia ja käyttäjiä sekä laskuttaa tilauksia Laskuharin rajapinnan kautta.

## Vaatimukset

- PHP 8.1 tai uudempi
- PHP-lisäosat: `pdo_mysql`, `curl` ja `mbstring`
- MySQL tai MariaDB
- Laskuharin tunnukset ja API-avain (laskutusta varten)

## Asennus

1. Kloonaa projekti:

   ```
   git clone https://github.com/NiclasTol/projekti.git
   cd projekti
   ```

2. Luo tietokanta ja tuo sinne taulut tiedostosta `database.sql`, esimerkiksi phpMyAdminin Import-toiminnolla.

3. Kopioi `settings.sample.php` nimelle `settings.php` ja täytä siihen tietokannan tiedot ja Laskuharin API-avain:

   ```php
   return [
       "dbname" => "tietokannan_nimi",
       "username" => "kayttaja",
       "password" => "salasana",
       "laskuhari_api_key" => "oma_api_avain",
   ];
   ```

   `settings.php` on `.gitignore`-tiedostossa, eikä sitä tallenneta Gitiin.

4. Luo ensimmäinen käyttäjä. Tee ensin salasanasta tiiviste:

   ```
   php -r "echo password_hash( 'salasana', PASSWORD_DEFAULT );"
   ```

   Lisää sitten käyttäjä tietokantaan:

   ```sql
   INSERT INTO users ( username, password ) VALUES ( 'admin', 'TÄHÄN_TIIVISTE' );
   ```

5. Käynnistä ohjelma paikallisesti:

   ```
   cd public
   php -S localhost:8080
   ```

   Avaa selaimessa osoite http://localhost:8080 ja kirjaudu sisään.

## Julkaisu palvelimelle

- Palvelimen julkiseksi kansioksi (document root) asetetaan projektin `public`-kansio.
- Muut tiedostot, kuten `settings.php`, `functions.php` ja `pages`, jäävät julkisen kansion ulkopuolelle, jolloin niihin ei pääse selaimella.
- Tiedostojen oikeudet: kansiot 755 ja tiedostot 644.

## Kansiorakenne

- `public/`: `index.php`, CSS, JavaScript
- `pages/`: sivut, kuten tilaukset ja käyttäjät
- `src/`: luokat (`Order`, `OrderRow`, `User`, `Request`, `FlashMessages`, `CSRF`)
- `functions.php`: tietokanta- ja Laskuhari-funktiot
- `database.sql`: tietokannan rakenne
- `db_connect.php`: tietokantayhteys