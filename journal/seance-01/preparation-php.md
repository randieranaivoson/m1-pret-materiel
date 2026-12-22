# Préparation de la séance 2 : installation de PHP

| | |
|---|---|
| **Numéro ETU** | ETU003331 |
| **Système** (Windows, macOS, Linux et version) | Windows 11|
| **Méthode d'installation** | WSL avec Ubuntu |
| **Durée de l'installation** | 25 min |

## Résultats des tests

**Test 1, `php -v` :**

PHP 8.5.4 (cli) (built: Dec 17 2026 12:10:49) (NTS)
Copyright (c) The PHP Group
Built by Ubuntu
Zend Engine v4.5.4, Copyright (c) Zend Technologies
    with Zend OPcache v8.5.4, Copyright (c), by Zend Technologies

**Test 2, extensions :**

mbstring
pdo_sqlite
sqlite3

**Test 3, `php test.php` :**

PHP 8.5.4 fonctionne
SQLite OK : Aina

**Test 4, serveur intégré** (fonctionne : oui ou non) :

## Difficultés rencontrées

| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| PHP Warning:  PHP Startup: Unable to load dynamic library 'pdo_sqlite' (tried: /usr/lib/php/20250925/pdo_sqlite (/usr/lib/php/20250925/pdo_sqlite: cannot open shared object file: No such file or directory), /usr/lib/php/20250925/pdo_sqlite.so (/usr/lib/php/20250925/pdo_sqlite.so: undefined symbol: pdo_dbh_ce)) in Unknown on line 0| La ligne extension=pdo_sqlite activée à la main dans php.ini (point virgule retiré), alors qu'Ubuntu charge déjà l'extension|`;` remis |

## Usage de l'IA (si utilisée)

Prompt envoyé, réponse retenue, vérification effectuée :
- Prompt: cause de l'erreur: Unable to load dynamic library 'pdo_sqlite' (tried: /usr/lib/php/20250925/pdo_sqlite (/usr/lib/php/20250925/pdo_sqlite: cannot open shared object file: No such file or directory), /usr/lib/php/20250925/pdo_sqlite.so (/usr/lib/php/20250925/pdo_sqlite.so: undefined symbol: pdo_dbh_ce)) in Unknown on line 0
- Réponse retenue : Les avertissements viennent probablement de lignes extension= ajoutées ou décommentées dans php.ini, alors qu'Ubuntu charge déjà ces extensions tout seul.
- verification effectuée: execution de `php -v` avec version affichée sans avertissement