Journal de la séance 2 : PHP à l'ancienne et SQLite




Numéro ETU 002632


Nom et prénom RAZAKAMANANA  Henintsoa Stephanie


Date    29/12/2026 - 30/12/2026


Durée réelle
    12h

Dépôt public
https://github.com/StephanieHenintsoa/m1-pret-materiel.git

Chemin de ce journal
journal/seance-02/journal-seance-02.md
Dernier commit
`b0fe5c7` : Choix de défi: retour de prêt

Système et version de PHP
Ubuntu 24.04.4 LTS, PHP 8.3.6



1. Avant de commencer (3 min)
Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).
Compétence
1
2
3
4
Écrire du SQL (CREATE, INSERT, SELECT)
☐
☐
☒
☐
Connexion et requêtes avec PDO
☐
☐
☒
☐
Requêtes préparées
☐
☒
☐
☐
Traitement d'un formulaire POST
☐
☒
☐
☐
Échappement et failles XSS
☒
☐
☐
☐


2. Journal des étapes
Heure
Partie
Actions réalisées
Difficulté rencontrée
Solution trouvée

23/12 16:10 - 21:05
1
Base SQLite : tables `equipements` et `prets` avec les données de départ dans `schema.sql`, fonctions `connecter()` et `e()` dans `inc/db.php`, création de la base avec `php init.php`






21:05 - 21:23
2
Page `liste.php` : tableau alimenté par la base, pastille de couleur selon l'état, message « Aucun équipement » si la liste est vide, avec l'aide de l'IA
Le code PHP du tableau était placé avant le `<!DOCTYPE html>`, et le tableau statique était encore dans la page
Seule la requête reste en haut du fichier ; la boucle `foreach` remplace les lignes statiques dans le `<tbody>`




29/12 17:18 - 30/12 04:23
3
Page `formulaire.php` : validation côté serveur, messages d'erreur, conservation de la saisie, enregistrement du prêt et passage à « Prêté » dans une transaction, requêtes préparées
Aucun prêt ne s'enregistrait : colonne `date_retour` inexistante dans la table `prets` ; la validation s'exécutait aussi à l'ouverture de la page
Colonne `date_retour_prevue` utilisée dans l'`INSERT`, validation placée dans le `if` POST


30/12
4
Page `detail.php` : identifiant validé avec `filter_input`, informations de l'équipement, historique des prêts, bouton « Emprunter » si disponible ; `formulaire.php` redirige vers la page de l'équipement






30/12 09:40
5
Création de `inc/header.php` et `inc/footer.php`, utilisés par `liste.php`, `detail.php` et `formulaire.php`
Le titre et le lien actif du menu changent selon la page
Variables `$titre` et `$pageActive` définies avant le `require` de l'en-tête




30/12 09:59 - 13:28
6
Champ de recherche dans `liste.php`, puis expérience A (injection SQL avec une requête concaténée) et expérience B (faille XSS sur le nom de l'emprunteur dans `detail.php`)
Avec la saisie `' OR '1'='1`, je ne comprenais pas pourquoi tous les équipements s'affichaient ; avec un nom contenant `<script>`, une fenêtre « XSS » s'ouvrait à chaque chargement
Requête préparée avec `:research` pour la recherche, échappement avec `e()` à l'affichage du nom




30/12 13:50
7
Défi A, retour de prêt : bouton « Enregistrer le retour » dans `detail.php` pour les prêts en cours ; `retour.php` (POST uniquement) enregistre la date de retour et remet l'équipement à « Disponible » dans une transaction
`FOR UPDATE` non reconnu par SQLite ; le bouton envoyait l'identifiant 0, car `id` manquait dans le `SELECT` de l'historique
`FOR UPDATE` supprimé, colonne `id` ajoutée au `SELECT`




Questions posées par le TP
Partie 1 : quelle différence de comportement entre php init.php lancé une première fois et une seconde fois ? Quel rôle joue PDO::ERRMODE_EXCEPTION ? Pourquoi le fichier .sqlite n'est-il pas versionné ?

Réponse :
Au premier lancement, php init.php crée le fichier data/pret.sqlite, puis les tables et les données de départ. Au second lancement, le fichier existe déjà : schema.sql supprime les tables (DROP TABLE IF EXISTS) et les recrée. Le message affiché est le même (« Base créée : 4 équipements »), mais les prêts ajoutés entre-temps sont effacés.

PDO::ERRMODE_EXCEPTION permet à PDO de déclencher une exception lorsqu'une erreur survient lors de l'exécution d'une requête SQL.
Cela permet de détecter les erreurs et de les gérer avec try/catch, au lieu de les ignorer silencieusement.

Le fichier .sqlite n'est pas versionné parce qu'il contient les données de la base de données générées localement. Il peut être recréé à partir du fichier schema.sql avec php init.php.


Partie 2 : quelle différence entre <?= ... ?> et <?php echo ... ?> ? Pourquoi (int) devant $eq['id'] ?

Réponse :
Les deux syntaxes permettent d'afficher une valeur en PHP.
- <?= ... ?> est une syntaxe raccourcie de <?php echo ...; ?>.
- <?php echo ...; ?> est la syntaxe classique pour afficher une valeur.
Les deux syntaxes produisent le même résultat.

(int) permet de convertir la valeur en nombre entier (integer).


Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?
Réponse :
Avec la redirection, F5 recharge seulement la page affichée (requête GET) : le formulaire n'est pas renvoyé et aucun deuxième prêt n'est créé.

Sans la redirection, le résultat ne serait pas le même : la dernière requête serait le POST, donc le navigateur proposerait de renvoyer le formulaire. Dans mon application, ce second envoi serait refusé car l'équipement n'est plus « Disponible », mais sans ce contrôle le prêt serait enregistré en double.

Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre include et require ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?

Réponse : 

36 lignes identiques entre liste.php et formulaire.php (sans les lignes vides) : 10 pour le début de page et <body>, 20 pour l'en-tête et la navigation, 6 pour le pied de page. Seuls changent le titre et le lien actif du menu.

La différence concerne le comportement en cas de fichier introuvable : include affiche un avertissement (Warning) et le programme continue généralement son exécution, tandis que require déclenche une erreur fatale (Error) et arrête le programme.

Le partage de variables entre plusieurs fichiers est fragile car il crée une dépendance entre eux. Un fichier peut dépendre d'une variable déclarée dans un autre fichier sans que cela soit évident. Si cette variable est renommée, supprimée ou n'est pas initialisée, cela peut provoquer des erreurs. De plus, l'ordre de chargement des fichiers peut influencer le fonctionnement du programme.

Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?
Réponse :Non, une requête préparée ne suffit pas à elle seule. Elle protège la base contre l'injection SQL, car la valeur est envoyée séparément du code SQL. Elle suffit quand la valeur sert seulement dans la requête, comme l'id de detail.php.

L'échappement HTML reste nécessaire dès qu'une valeur est affichée dans une page, même si elle vient de la base. Dans l'expérience B, le script a été enregistré avec une requête préparée, mais il s'est exécuté à l'affichage sans e().

Les deux ne sont pas interchangeables : prepare() protège la base, e() protège la page. Il faut utiliser les deux.

3. Tests du formulaire (partie 3)
Test
Résultat observé
Conforme au cahier des charges ?
Formulaire vide
Les 4 erreurs s'affichent dans un cadre rouge : nom, e-mail, date de sortie et date de retour obligatoires
Oui


E-mail invalide:
Oui (affichage de l'alerte :email invalide)



Retour antérieur à la sortie:
Erreur la date de retour doit etre supérieure à la date de sortie
Oui



Prêt valide : prêt enregistré, état de l'équipement modifié
Prêt enregistré et redirection vers la liste équipement(voire état:"Prêté)
Oui


Actualisation (F5) après enregistrement
La liste se recharge sans renvoyer le formulaire : le prêt reste enregistré une seule fois et le Vidéoprojecteur reste « Prêté »
Oui




Équipement déjà prêté, valeur du champ modifiée dans les outils de développement
En remplaçant la valeur 3 par 2 (ordinateur déjà prêté), le message « L'équipement sélectionné n'existe pas ou n'est plus disponible. » s'affiche et aucun prêt n'est créé
Oui





4. Expériences de sécurité (partie 6)
Expérience A : injection SQL
Requête avec concaténation (copiez la ligne de code) :

// Construire la requête SQL avec concaténation
$sql = "SELECT * FROM equipements
        WHERE designation LIKE '%$research%'
        ORDER BY reference";

Recherche normale (valeur saisie et résultat) :
Ordi , valeur obtenue après recherche => ligne "Ordinateur portable" affiché

Recherche ' OR '1'='1 : 
requête obtenue:
SELECT * FROM equipements
WHERE designation LIKE '%' OR '1'='1%'
ORDER BY reference; 
résultat affiché:
Tous les équipements dont la désignation n'est pas NULL.

explication :
Le guillemet saisi ferme le texte et la suite devient du code SQL. LIKE '%' est vrai pour toutes les désignations, donc les 4 équipements s'affichent. La partie '1'='1%' est fausse à cause du % ajouté à la fin.
 
Correction appliquée (copiez la ligne de code) :
$sql = "SELECT * FROM equipements
        WHERE designation LIKE :research
        ORDER BY reference";

$stmt = $pdo->prepare($sql);

$stmt->execute([
    'research' => '%' . $research . '%'
]);

Résultat après correction :
Après avoir effectué la même recherche avec ' OR '1'='1, la requête ne retourne plus tous les équipements. La chaîne saisie est considérée comme une valeur de recherche et non comme du code SQL.

Cette correction permet de prévenir les injections SQL en séparant les instructions SQL des données fournies par l'utilisateur.

Expérience B : faille XSS
Ligne de code sans échappement :<?= $pret['emprunteur'] ?>
Valeur enregistrée : <script>alert('XSS')</script>
Comportement observé dans la page : une fenêtre « XSS » s'ouvre à chaque chargement, et le nom n'apparaît pas dans l'historique
Explication :le nom est inséré sans échappement dans le HTML, donc le navigateur l'exécute comme du JavaScript
Correction appliquée et résultat : <?= e($pret['emprunteur']) ?> ; la fenêtre ne s'ouvre plus et le nom s'affiche comme du texte

5. Journal IA
Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.
Échange n° 1
Partie / niveau : Partie 3 – Enregistrement d'un prêt (formulaire.php).
Essai seul avant le prompt (durée, résultat) : Durée : 40min. J'avais déjà écrit les validations, les transactions et les requêtes préparées, mais l'enregistrement d'un prêt ne fonctionnait pas.
Prompt envoyé : « Ceci est déjà fait : [exigence 6], mais l'exigence 7 est-elle également respectée dans formulaire.php ? », puis « Corrige ».
Réponse retenue (résumé) : Les requêtes SQL étaient déjà préparées, mais plusieurs corrections étaient nécessaires : vérifier correctement les dates, supprimer FOR UPDATE qui n'est pas compatible avec SQLite, utiliser la colonne date_retour_prevue et placer les validations dans la condition if ($_SERVER['REQUEST_METHOD'] === 'POST'). L'IA a ensuite appliqué les corrections.
Réponse rejetée ou modifiée, avec la raison : Aucune. Les corrections proposées ont été conservées.
Vérification effectuée : Tests réalisés par l'IA sur une copie du projet, puis tests personnels dans le navigateur (section 3).
Apprentissage (une phrase, avec vos mots) : J'ai appris qu'une requête préparée ne garantit pas à elle seule le bon fonctionnement d'un enregistrement : il faut également vérifier les données, respecter la structure de la base de données et gérer correctement les transactions.

Échange n° 2
Partie / niveau : Parties 3 et 4 – Gestion des exceptions PDO et récupération de l'identifiant.
Essai seul avant le prompt (durée, résultat) : Durée : 20min . Je ne comprenais pas la relation entre try/catch et PDO::ERRMODE_EXCEPTION, ni pourquoi utiliser filter_input() plutôt que $_GET pour récupérer un identifiant.
Prompt envoyé : « Utilise-t-on try/catch avec ERRMODE_EXCEPTION ? » et « Pourquoi ne pas utiliser la méthode $_GET ? ».
Réponse retenue (résumé) : PDO::ERRMODE_EXCEPTION permet à PDO de déclencher une exception lorsqu'une erreur SQL survient, tandis que try/catch permet de récupérer et de gérer cette exception. De son côté, filter_input() permet de récupérer une valeur provenant d'une entrée utilisateur et de la valider, contrairement à (int) qui effectue uniquement une conversion forcée (par exemple, 3abc devient 3).
Réponse rejetée ou modifiée, avec la raison : Aucune. J'ai conservé l'utilisation de filter_input() dans detail.php.
Vérification effectuée : Relecture du code de inc/db.php et de detail.php pour vérifier la configuration PDO et la récupération de l'identifiant.
Apprentissage (une phrase, avec vos mots) : J'ai appris que try/catch permet de gérer les erreurs déclenchées par PDO et que filter_input() permet de vérifier la validité d'une donnée reçue avant de l'utiliser dans le programme.

6. Erreurs et corrections
Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.
Message d'erreur exact
Cause trouvée
Correction
Comment l'éviter

`SQLSTATE[HY000]: General error: 1 near "FOR": syntax error` (retour.php, ligne 32, et formulaire.php, ligne 78)
`FOR UPDATE` existe dans MySQL et PostgreSQL, mais pas dans SQLite
Suppression de `FOR UPDATE` à la fin du `SELECT`
Vérifier que la syntaxe SQL est acceptée par SQLite avant de l'utiliser

`SQLSTATE[HY000]: General error: 1 table prets has no column named date_retour` (formulaire.php, ligne 87)
La colonne s'appelle `date_retour_prevue` dans `schema.sql`
`date_retour` remplacé par `date_retour_prevue` dans l'`INSERT`
Relire `schema.sql` avant d'écrire une requête

`Call to undefined function string()` (formulaire.php, ligne 213)
`e(string(remarques))` : `string()` n'existe pas en PHP et il manquait le `$` devant `remarques`
Remplacé par `e($remarques)`
Vérifier le `$` devant chaque variable et tester la page après chaque modification

`Undefined array key "id"` (detail.php, ligne 112)
Le bouton « Enregistrer le retour » utilise `$pret['id']`, mais le `SELECT` de l'historique ne récupérait pas `id`
`id` ajouté dans le `SELECT`
Vérifier que chaque colonne affichée est présente dans le `SELECT`


7. Défi de niveau 3 (si réalisé)
Défi choisi (A, B, C ou D) :A
Démarche suivie :
J'ai commencé par modifier la page detail.php pour ajouter un bouton « Enregistrer le retour » dans l'historique des prêts.

J'ai affiché ce bouton uniquement pour les prêts dont la date de retour effective est encore NULL.

J'ai rajouter du code dans retour.php pour traiter l'action avec la méthode POST.

J'ai récupéré l'identifiant du prêt et vérifié que celui-ci existe et qu'il n'a pas déjà été retourné.

J'ai utilisé une transaction SQL pour effectuer deux opérations : renseigner la date de retour effective et remettre l'équipement à l'état « Disponible ».

J'ai validé la transaction avec COMMIT si les opérations réussissent et utilisé ROLLBACK en cas d'erreur.

Enfin, j'ai redirigé l'utilisateur vers la page de détail de l'équipement.

Résultat (captures dans journal/seance-02/captures/) :
Le bouton « Enregistrer le retour » apparaît uniquement pour les prêts "Prêté"
Après avoir cliqué sur le bouton,l'état de l'équipement passe de « Prêté » à « Disponible ».
Limites constatées :

Le retour est enregistré à la date du jour, sans possibilité de choisir une date différente.
Une connexion à la base de données est nécessaire pour effectuer l'opération.
La fonctionnalité ne permet pas de modifier la date de retour après son enregistrement.
Une gestion plus détaillée des messages d'erreur pourrait améliorer l'expérience utilisateur

8. Auto-évaluation finale (sans IA, de mémoire)
1. Différence entre GET et POST, avec un usage de chacun dans l'application
Réponse:
GET permet de transmettre des informations dans l'URL. Il est principalement utilisé pour consulter ou rechercher des données.

POST permet de transmettre des informations dans le corps de la requête HTTP. Il est utilisé pour effectuer une action qui modifie les données.
- GET : rechercher un équipement avec liste.php?research=ordinateur.
- POST : enregistrer le retour d'un équipement via retour.php.

2. Pourquoi une requête préparée plutôt qu'une concaténation ?
Réponse:
J'utilise une requête préparée pour séparer les instructions SQL des données saisies par l'utilisateur. Cela permet d'éviter les injections SQL, contrairement à la concaténation qui peut permettre à un utilisateur de modifier le comportement de la requête en saisissant du code SQL malveillant.

3. Rôle de htmlspecialchars, et faille évitée
Réponse:
htmlspecialchars transforme certains caractères spéciaux HTML en entités HTML afin qu'ils soient affichés comme du texte et non interprétés comme du code par le navigateur.

Il permet notamment de prévenir les attaques XSS (Cross-Site Scripting), qui consistent à injecter du code HTML ou JavaScript malveillant dans une page web.

4. Pourquoi rediriger après un POST réussi ?
Réponse:
Je redirige l'utilisateur après un POST réussi pour éviter que le formulaire soit envoyé une deuxième fois lorsqu'il actualise la page.

Cela évite notamment les doublons et applique le principe POST/Redirect/GET : après le traitement du POST, l'utilisateur est redirigé vers une page utilisant GET.

5. Différence entre include et require
Réponse:
Les deux instructions permettent d'intégrer un fichier PHP dans un autre fichier.
- include : si le fichier est introuvable, PHP génère un avertissement, mais continue l'exécution du script.
- require : si le fichier est introuvable, PHP génère une erreur fatale et arrête l'exécution du script.
Dans mon application, j'utilise require pour charger le fichier inc/db.php, car la connexion à la base de données est indispensable au fonctionnement des pages concernées.

6. Deux défauts de l'organisation actuelle du code (une page, un fichier)
Premier défaut : la duplication du code.

Certaines instructions peuvent être répétées dans plusieurs fichiers, comme la connexion à la base de données ou l'affichage des éléments HTML communs. Cela rend les modifications plus difficiles à maintenir.

Deuxième défaut : le mélange des responsabilités.

Dans une même page PHP, on retrouve parfois le traitement des données, les requêtes SQL et le code HTML. Cela rend le code moins lisible, plus difficile à tester et à faire évoluer.

9. Bilan
Une notion maintenant claire :
Je comprends maintenant mieux la différence entre `require` et `include`, les méthodes HTTP GET et POST, l'utilisation de certaines requêtes SQL ainsi que le principe de redirection après une soumission de formulaire.

Une notion encore floue :
Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :
Lors de test locaux , j'ai pas compris cette requete:
SELECT * FROM equipements
WHERE designation LIKE '%' OR '1'='1%'
ORDER BY reference; 
Part du travail assistée par l'IA (estimation en %) :55%
Trois répétitions ou défauts repérés dans mon code actuel (pour la séance 3) :
1. Mélange des rôles : dans `formulaire.php`, `detail.php` et `liste.php`, les requêtes SQL, le traitement des données et le HTML sont dans le même fichier (`formulaire.php` fait 199 lignes).
2. Logique répétée : la vérification « équipement disponible » est écrite deux fois dans `formulaire.php` (lignes 75 et 89), et `require 'inc/db.php'` suivi de `connecter()` est recopié dans chaque page.
3. Liens et noms de fichiers écrits en dur : `detail.php?id=` apparaît dans `liste.php`, `formulaire.php` et `retour.php`. Si je renomme `detail.php`, je dois corriger chaque fichier. De plus, `index.php` est vide, donc le lien « Prêt de matériel » du menu ouvre une page blanche.
Question à poser en début de séance 3 :
Niveau perçu après la séance
Compétence
1
2
3
4
Écrire du SQL (CREATE, INSERT, SELECT)
☐
☐
☒
☐
Connexion et requêtes avec PDO
☐
☐
☒
☐
Requêtes préparées
☐
☒
☐
☐
Traitement d'un formulaire POST
☐
☐
☒
☐
Échappement et failles XSS
☐
☒
☐
☐


10. Liste de contrôle avant rendu
php init.php recrée la base sans erreur
Numéro ETU renseigné en tête de journal
Journal placé dans journal/seance-02/ du dépôt public
Captures dans journal/seance-02/captures/
Sources placées dans seance-02/, fichier .sqlite non versionné, commits poussés
Tag seance-02 créé et poussé
