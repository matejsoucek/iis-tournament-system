# Klubové turnaje

Informační systém pro turnaje studentského klubu s vyřazovacím systémem („pavouk“). Projekt do předmětu IIS na FIT VUT.

**Aplikace:** http://www.stud.fit.vutbr.cz/~xbondao00/IIS

## Funkce

- turnaje jednotlivců i týmů: založení, schválení administrátorem, registrace, schvalování přihlášek
- rozlosování (náhodné nebo ruční nasazení), volné losy, zápas o 3. místo, harmonogram, zadávání výsledků
- týmy s logem a členy, veřejné profily a statistiky hráčů a týmů
- „Můj program“ s nadcházejícími a odehranými zápasy přihlášeného uživatele
- správa uživatelů (role, deaktivace)

## Technologie

PHP 8.4, Symfony 7.4, Doctrine ORM, MariaDB 11.8, Twig, Bootstrap 5, Tom Select.

## Spuštění lokálně

Potřeba je Docker.

```sh
make up      # PHP 8.4 + Apache a MariaDB, composer install
make db      # schéma (migrace) a testovací data
make test    # PHPUnit testy
```

Aplikace pak běží na http://localhost:8080/~xbondao00/IIS/.

Testovací účty mají heslo stejné jako login, například `admin`, `jan` nebo `lucie`. Celý seznam je v [doc.html](doc.html).

## Nasazení na server eva

```sh
make deploy      # rsync kódu, composer install, migrace, assety
make deploy-db   # import sql/init.sql (schéma a ukázková data)
```

Podrobnosti najdete v [doc.html](doc.html).

## Autoři

- Oleksandr Bondar (xbondao00), vedoucí týmu
- Mykola Bondar (xbondam00)
- Matěj Souček (xsoucem00)
