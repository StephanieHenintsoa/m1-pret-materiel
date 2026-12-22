# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | 002632 |
| **Nom et prénom** | RAZAKAMANANA Henintsoa Stephanie |
| **Date** | 22/12/2026 |
| **Durée réelle** | Environ 2 h 10 (estimation) |
| **Dépôt public** | https://github.com/StephanieHenintsoa/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | `d0d77e2` : Bouton de thème sombre ajoutée et leurs captures respectives |


## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☒ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☒ | ☐ | ☐ | ☐ |
| Tests responsive | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 12:53 - 13:29 | 1 | Création du dépôt et des dossiers | | |
| 13:29 - 13:59 | 1 | Page `liste.html` avec le tableau des équipements | | |
| 13:59 - 14:13 | 2 | Page `formulaire.html` : champs du nouveau prêt, chacun avec son `label` | | |
| 14:13 - 14:31 | 3 | Ajout de Bootstrap dans la liste et le formulaire : menu, tableau, pastilles, champs, boutons, pied de page | Dans `formulaire.html`, les `<link>` étaient avant le `<!DOCTYPE html>` et le `<script>` entre `</head>` et `<body>` | `<link>` remis dans le `<head>` et `<script>` juste avant `</body>` |
| 14:57 - 15:10 | 4 | Captures de la liste et du formulaire à 360, 768 et 1280 px, faites avec l'aide de l'IA, et test du menu mobile | À 360 px, le tableau (395 px) est plus large que la place disponible (336 px) | Le bloc `table-responsive` fait défiler le tableau seul, sans faire déborder la page |
| 15:10 - 15:23 | 5 | Page `detail.html` d'après la maquette: carte de l'équipement, bouton « Emprunter » vers le formulaire, historique des prêts | Sur petit écran, le titre et la pastille ne tiennent pas sur la même ligne | `flex-wrap` fait passer la pastille sous le titre |
| 15:23 - 15:35 | 6 | Défi A : bouton de thème sombre sur les trois pages | En thème sombre, le menu se confond avec le fond ; le script du `<head>` est lu avant que le bouton existe | `border-bottom` sous le menu ; `DOMContentLoaded` pour attendre le chargement de la page |


### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : `meta viewport` dit au navigateur d'utiliser la vraie largeur de l'écran. Sans elle, un téléphone affiche la page comme sur un ordinateur, en tout petit, et il faut zoomer pour lire. Elle est aussi nécessaire pour que le responsive (media queries, grille Bootstrap) fonctionne correctement sur mobile.
>
> On sépare `thead` et `tbody` pour distinguer les titres des colonnes des données. Dans `liste.html`, le `thead` contient Référence, Désignation, État et Action, et le `tbody` contient les équipements. Le code est plus clair, on peut styliser l'en-tête à part, et le navigateur peut répéter l'en-tête à l'impression si le tableau tient sur plusieurs pages.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert à reconnaître un élément dans la page, donc il doit être unique. Je l'utilise par exemple pour relier un `label` à son champ avec `for`. `name`, lui, est le nom que porte la donnée quand on envoie le formulaire.
>
> PHP utilisera donc `name`. Par exemple, pour récupérer le nom de l'emprunteur, on écrira `$_POST['emprunteur']`. Si on oublie le `name`, la valeur du champ n'est pas envoyée, même s'il a un `id`.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : le menu se replie en dessous de 768 px. À 767 px, on voit le bouton à trois barres, et à 768 px les liens s'affichent normalement.
>
> C'est la classe `navbar-expand-md` qui fixe ce seuil : `md` correspond à 768 px dans Bootstrap. Avec `navbar-expand-lg`, le menu se replierait plus tôt, en dessous de 992 px.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : parties 3 et 4, niveau 2 (Bootstrap et responsive)
- **Essai seul avant le prompt** : ajout des `<link>` et du `<script>` de Bootstrap dans `formulaire.html`, mais mal placés (avant le `<!DOCTYPE html>` et entre `</head>` et `<body>`). Pour les captures, aucun essai : je ne connaissais pas la méthode.
- **Prompt envoyé** : le cahier des charges de la partie 3, puis la consigne de la partie 4 en demandant de faire les captures et les tests.
- **Réponse retenue** : habillage de `liste.html` et `formulaire.html` avec les composants Bootstrap, sans CSS personnalisé, balises remises à leur place et captures aux trois largeurs.
- **Réponse rejetée ou modifiée** : aucune. Une limite est acceptée : `text-bg-warning` donne un jaune orangé et non un vrai orange, car le corriger demandait du CSS personnalisé.
- **Vérification effectuée** : tests lancés par l'IA dans Chrome (menu replié à 767 px, déplié à 768 px, aucun débordement de la page) et validateur du W3C sans erreur.
- **Apprentissage** : Bootstrap part du mobile. Une classe comme `col-md-6` ou `navbar-expand-md` ne s'applique qu'à partir de 768 px, et en dessous c'est l'affichage mobile qui reste.

### Échange n° 2

- **Partie / niveau** : partie 5, niveau 2 (page détail)
- **Essai seul avant le prompt** : aucun code écrit, `detail.html` était vide.
- **Prompt envoyé** : la maquette de la page et la consigne sur les liens « Emprunter » et « Voir ».
- **Réponse retenue** : une carte Bootstrap (`card`) pour l'équipement, avec le titre et la pastille alignés par `d-flex` et `justify-content-between`, puis une liste pour l'historique.
- **Réponse rejetée ou modifiée** : aucune. Limite relevée : la page est statique, donc les quatre boutons « Voir » ouvrent la même fiche.
- **Vérification effectuée** : captures à 360, 768 et 1280 px et test des liens entre les pages, faits par l'IA.
- **Apprentissage** : une maquette se découpe d'abord en blocs, puis on cherche le composant qui correspond à chacun. Pour avoir une fiche par équipement, le HTML ne suffit plus, il faudra PHP.

### Échange n° 3

- **Partie / niveau** : partie 6, niveau 3 (défi A, thème sombre)
- **Essai seul avant le prompt** : aucun code écrit.
- **Prompt envoyé** : la liste des quatre défis, sans en choisir un. L'IA a proposé le A.
- **Réponse retenue** : un fichier `js/theme.js` commun aux trois pages, qui change `data-bs-theme` sur `<html>` et garde le choix dans `localStorage`.
- **Réponse rejetée ou modifiée** : aucune. Limite relevée : en thème sombre, le bouton « Voir » a un contraste de 3,43 pour 1, sous le minimum conseillé de 4,5.
- **Vérification effectuée** : test par l'IA de la bascule dans les deux sens et du thème conservé d'une page à l'autre.
- **Apprentissage** : Bootstrap utilise des variables CSS, donc un seul attribut suffit pour changer les couleurs de toute la page. Mais un thème qui fonctionne n'est pas forcément accessible, il faut aussi vérifier les contrastes.

**Autre usage de l'IA** : rédaction d'une partie du journal (réponses des parties 2 et 4, étapes, sections 3, 4, 5 et 7). Pour la section 6, elle a donné des pistes, puis relu mes réponses.

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Les `<link>` sont avant le `<!DOCTYPE html>` dans `formulaire.html` | Code Bootstrap collé tout en haut du fichier | `<link>` remis dans le `<head>` | Garder le `<!DOCTYPE html>` en première ligne et valider la page |
| Le `<script>` est entre `</head>` et `<body>` | Code collé au mauvais endroit | `<script>` remis juste avant `</body>` | Vérifier que tout est dans le `<head>` ou dans le `<body>` |
| À 360 px, le tableau est plus large que l'écran | Quatre colonnes ne tiennent pas sur un petit écran | Tableau placé dans un bloc `table-responsive` | Tester à 360 px dès qu'on ajoute un tableau |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A, thème sombre
- **Démarche suivie** : code brouillonné avec l'IA. Justification des choix :
  - `data-bs-theme` est placé sur `<html>` : Bootstrap change alors les couleurs de toute la page, sans règle dans `style.css`.
  - Le JavaScript est dans un seul fichier, `js/theme.js`, pour ne pas le recopier dans les trois pages.
  - Le script est chargé dans le `<head>` pour appliquer le thème avant l'affichage. Le bouton n'existe pas encore à ce moment-là, d'où `DOMContentLoaded`.
  - `localStorage` garde le thème choisi quand on change de page.
  - `border-bottom` est ajouté au menu, car il a la même couleur que le fond en thème sombre.
- **Résultat** (captures dans `journal/seance-01/captures/`) : le bouton change le thème et son texte, et le choix est conservé d'une page à l'autre. Captures : `defi-A-liste-sombre-1280.png`, `defi-A-formulaire-sombre-1280.png`, `defi-A-detail-sombre-1280.png` et `defi-A-liste-sombre-360.png`.
- **Limites constatées** : en thème sombre, le bleu du bouton « Voir » est peu contrasté (3,43 pour 1, alors que le minimum conseillé est 4,5). Le thème sombre réglé dans le système n'est pas pris en compte : la première visite est toujours en clair. Sans JavaScript, le bouton ne fait rien.

Pour le défi C (Tailwind), complétez la comparaison :

*Défi C non réalisé (défi A choisi). La colonne Tailwind est théorique, je n'ai pas fait la page.*

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | 61 au total, 39 différentes | Non mesuré, sans doute plus |
| Lisibilité du HTML | Bonne : `btn` ou `table` se comprennent vite | Moins bonne : beaucoup de petites classes par balise |
| Rapidité pour obtenir un premier résultat | Rapide, les composants sont prêts | Plus lent, il faut composer chaque élément |
| Liberté de personnalisation | Limitée, les sites se ressemblent | Grande, on choisit chaque détail |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> - `<header>` : c'est l'en-tête de la page.
> - `<nav>` : sert à mettre les liens de navigation.
> - `<main>` : contient le contenu principal.
> - `<footer>` : c'est le bas de la page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Pour que quand on clique sur le texte du label, le curseur va directement dans le champ. C'est aussi plus facile pour comprendre le formulaire.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, la colonne prend toute la largeur car elle est en dessous de 768 px.
>
> À 900 px, elle prend la moitié de la largeur, donc 50 %.

**4. Différence entre `container` et `container-fluid`**

> - `container` : la largeur est limitée et change selon la taille de l'écran.
> - `container-fluid` : prend toute la largeur de l'écran.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> C'est normalement le CSS qui est chargé en dernier qui prend la priorité, mais cela dépend aussi de la spécificité et de `!important`.

**6. Intérêt et coût d'un framework CSS**

> L'intérêt est de gagner du temps, avoir un design plus propre et rendre le site responsive.
>
> Le coût est qu'il faut apprendre à l'utiliser, il peut ajouter des fichiers et du poids au projet, et parfois on dépend trop de ses styles.

---

## 7. Bilan

- **Une notion maintenant claire** : la grille Bootstrap avec `col-md-6`. En dessous de 768 px la colonne prend toute la largeur, et au-dessus elle prend la moitié.
- **Une notion encore floue** : la priorité en CSS, surtout la spécificité. Je sais que l'ordre des fichiers compte, mais je n'ai pas encore écrit mes propres règles pour essayer.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `document.addEventListener('DOMContentLoaded', () => {` dans `js/theme.js`, ligne 5. Je sais qu'elle attend que la page soit chargée, mais je ne saurais pas l'écrire seule.
- **Part du travail assistée par l'IA** (estimation en %) :J’ai réalisé moi-même le HTML de départ des pages liste, formulaire et détail, ainsi que l’auto-évaluation (environ 35 %). L’IA m’a aidée pour les captures d’écran (Responsive) et une partie de la rédaction du journal.
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [x] Pages validées sans erreur
- [x] Numéro ETU renseigné en tête de journal
- [x] Journal placé dans `journal/seance-01/` du dépôt public
- [x] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [x] Sources placées dans `seance-01/`, commits poussés
- [x] Tag `seance-01` créé et poussé
