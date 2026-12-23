# Préparation de la séance 2 : installation de PHP


| | |
|---|---|
| **Numéro ETU** | 002632 |
| **Système** Linux (Ubuntu 24.04.4 LTS) |
| **Méthode d'installation** | Gestionnaire de paquets `apt`:
`sudo apt update`<br>`sudo apt install php-cli php-sqlite3 php-mbstring php-xml php-curl unzip` |
| **Durée de l'installation** | 30 min |


## Résultats des tests


**Test 1, `php -v` :**
PHP 8.3.6 (cli) (built: Dec 17 2026 16:03:43) (NTS)
Copyright (c) The PHP Group
Zend Engine v4.3.6, Copyright (c) Zend Technologies
    with Zend OPcache v8.3.6, Copyright (c), by Zend Technologies


**Test 2, extensions :**


mbstring
pdo_sqlite
sqlite3


**Test 3, `php test.php` :**


PHP 8.3.6 fonctionne
SQLite OK : Aina


**Test 4, serveur intégré** (fonctionne : oui ou non) :
OUI



## Difficultés rencontrées


| Message d'erreur exact | Cause trouvée | Solution appliquée |
|---|---|---|
| | | |


## Usage de l'IA (si utilisée)
 

**Prompt envoyé :**

Pourquoi le contenu de `index.php` ne s'affiche-t-il pas dans le navigateur, mais à la place cette erreur : `[404]: GET / - No such file or directory`, alors que j'ai déjà exécuté `php -S localhost:8000` dans mon terminal ?

**Réponse retenue :**

Il faut démarrer le serveur :php -S localhost:8000 dans le dossier contenant `index.php`.

**Vérification effectuée :**

Ouverture du navigateur ; la réponse affichée est :

```text
Bonjour ! PHP fonctionne correctement.
Version PHP : 8.3.6
```


