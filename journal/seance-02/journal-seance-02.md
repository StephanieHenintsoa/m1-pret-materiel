Journal de la séance 2 : PHP à l'ancienne et SQLite




Numéro ETU 002632


Nom et prénom RAZAKAMANANA  Henintsoa Stephanie


Date    29/12/2026 - 30/12/2026


Durée réelle
    12h

Dépôt public


Chemin de ce journal
journal/seance-02/journal-seance-02.md
Dernier commit


Système et version de PHP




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
☐
☐
Connexion et requêtes avec PDO
☐
☐
☐
☐
Requêtes préparées
☐
☐
☐
☐
Traitement d'un formulaire POST
☐
☐
☐
☐
Échappement et failles XSS
☐
☐
☐
☐


2. Journal des étapes
Heure
Partie
Actions réalisées
Difficulté rencontrée
Solution trouvée


1







21:05 - 21:23
2
Page `liste.php` : tableau alimenté par la base, pastille de couleur selon l'état, message « Aucun équipement » si la liste est vide, avec l'aide de l'IA
Le code PHP du tableau était placé avant le `<!DOCTYPE html>`, et le tableau statique était encore dans la page
Seule la requête reste en haut du fichier ; la boucle `foreach` remplace les lignes statiques dans le `<tbody>`




29/12 17:18 - 30/12 04:23
3
Page `formulaire.php` : validation côté serveur, messages d'erreur, conservation de la saisie, enregistrement du prêt et passage à « Prêté » dans une transaction, requêtes préparées




30/12
4
Page `detail.php` : identifiant validé avec `filter_input`, informations de l'équipement, historique des prêts, bouton « Emprunter » si disponible ; `formulaire.php` redirige vers la page de l'équipement






30/12 09:40
5
Création de `inc/header.php` et `inc/footer.php`, utilisés par `liste.php`, `detail.php` et `formulaire.php`
Le titre et le lien actif du menu changent selon la page
Variables `$titre` et `$pageActive` définies avant le `require` de l'en-tête





6








7







Questions posées par le TP
Partie 1 : quelle différence de comportement entre php init.php lancé une première fois et une seconde fois ? Quel rôle joue PDO::ERRMODE_EXCEPTION ? Pourquoi le fichier .sqlite n'est-il pas versionné ?

Réponse :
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
Le prêt est enregistré une seule fois, et le Vidéoprojecteur a maintenant l'état « Prêté » dans la liste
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
Partie / niveau :
Essai seul avant le prompt (durée, résultat) :
Prompt envoyé :
Réponse retenue (résumé) :
Réponse rejetée ou modifiée, avec la raison :
Vérification effectuée (documentation PHP, test dans le navigateur, relecture du code) :
Apprentissage (une phrase, avec vos mots) :
Échange n° 2
Partie / niveau :
Essai seul avant le prompt :
Prompt envoyé :
Réponse retenue :
Réponse rejetée ou modifiée :
Vérification effectuée :
Apprentissage :
(Dupliquez le bloc autant de fois que nécessaire.)

6. Erreurs et corrections
Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.
Message d'erreur exact
Cause trouvée
Correction
Comment l'éviter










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
2. Pourquoi une requête préparée plutôt qu'une concaténation ?
3. Rôle de htmlspecialchars, et faille évitée
4. Pourquoi rediriger après un POST réussi ?
5. Différence entre include et require
6. Deux défauts de l'organisation actuelle du code (une page, un fichier)

9. Bilan
Une notion maintenant claire :
Une notion encore floue :
Une ligne de code que je ne saurais pas expliquer (fichier, ligne) :
Part du travail assistée par l'IA (estimation en %) :
Trois répétitions ou défauts repérés dans mon code actuel (pour la séance 3) : 1. 2. 3.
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
☐
☐
Connexion et requêtes avec PDO
☐
☐
☐
☐
Requêtes préparées
☐
☐
☐
☐
Traitement d'un formulaire POST
☐
☐
☐
☐
Échappement et failles XSS
☐
☐
☐
☐


10. Liste de contrôle avant rendu
php init.php recrée la base sans erreur
Numéro ETU renseigné en tête de journal
Journal placé dans journal/seance-02/ du dépôt public
Captures dans journal/seance-02/captures/
Sources placées dans seance-02/, fichier .sqlite non versionné, commits poussés
Tag seance-02 créé et poussé
