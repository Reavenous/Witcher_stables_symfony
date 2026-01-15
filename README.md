#  Zaklínačské Stáje (Witcher Stables)

Jednoduchá webová aplikace postavená na **Symfony 8**, která slouží jako rezervační systém pro pronájem koní ve světě Zaklínače. Projekt demonstruje práci s ORM Doctrine, entitami, Controllery a šablonovacím systémem Twig.

##  Autor
**Alexandre Basseville**
(Cvičení: Doctrine & ORM)

##  Použité technologie
* **PHP 8.x**
* **Symfony 8**
* **SQLite** (Databáze je uložena v souboru uvnitř projektu)
* **Doctrine ORM**
* **Twig** (Frontend šablony)

##  Jak projekt spustit

1.  **Instalace závislostí**
    Otevřete terminál ve složce projektu a spusťte:
    ```bash
    composer install
    ```

2.  **Příprava databáze**
    Projekt využívá SQLite. Pro vytvoření tabulek spusťte:
    ```bash
    php bin/console doctrine:migrations:migrate
    ```
    *(Potvrďte `yes`, pokud se systém zeptá).*

3.  **Spuštění serveru**
    ```bash
    symfony server:start
    ```

##  Použití aplikace

Aplikace má připravené speciální routy pro snadné testování:

1.  **Naplnění dat (Seed):**
    Jděte na adresu: `http://127.0.0.1:8000/setup`
    *Tento krok vygeneruje testovací koně (Klepna, Vichr) a uloží je do databáze.*

2.  **Katalog koní:**
    Jděte na adresu: `http://127.0.0.1:8000/katalog`
    *Zde si můžete prohlédnout dostupné koně a provést rezervaci.*

##  Struktura entit
Projekt obsahuje entity splňující zadání (5 atributů, různé datové typy):
* **Kun** (Jméno, Cena, Boolean vlastnosti, Datum, Vybavení)
* **Staj** (Název, Kapacita, Majitel, atd.)