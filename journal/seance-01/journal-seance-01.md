# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | 002632 |
| **Nom et prénom** | RAZAKAMANANA Henintsoa Stephanie |
| **Date** | 22/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/StephanieHenintsoa/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |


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
| 13:59 | 1 | Création du dépôt et des dossiers, puis page `liste.html` avec le tableau des équipements | | |
| 14:13 | 2 | Page `formulaire.html` : champs du nouveau prêt, chacun avec son `label` | | |
| 14:31 | 3 | Ajout de Bootstrap dans la liste et le formulaire,  : menu, tableau, pastilles, champs, boutons, pied de page | Dans `formulaire.html`, les `<link>` étaient avant le `<!DOCTYPE html>` et le `<script>` entre `</head>` et `<body>` | `<link>` remis dans le `<head>` et `<script>` juste avant `</body>` |
| 15:03 | 4 | Captures de la liste et du formulaire à 360, 768 et 1280 px, faites avec l'aide de l'IA, et test du menu mobile | À 360 px, le tableau (395 px) est plus large que la place disponible (336 px) | Le bloc `table-responsive` fait défiler le tableau seul, sans faire déborder la page |
| 15:13 | 5 | Page `detail.html` d'après la maquette: carte de l'équipement, bouton « Emprunter » vers le formulaire, historique des prêts | | |
| 15:25 | 6 | Défi A : bouton de thème sombre sur les trois pages | | |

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

- **Partie / niveau** :
- **Essai seul avant le prompt** (durée, résultat) :
- **Prompt envoyé** :
- **Réponse retenue** (résumé) :
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt** :
- **Prompt envoyé** :
- **Réponse retenue** :
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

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

| Critère | Bootstrap | Tailwind |
|---|---|---|
| Nombre de classes sur la page liste | | |
| Lisibilité du HTML | | |
| Rapidité pour obtenir un premier résultat | | |
| Liberté de personnalisation | | |

---

## 6. Auto-évaluation finale (sans IA, de mémoire)

**1. Quatre balises sémantiques de structure et leur rôle**

> 

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> 

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> 

**4. Différence entre `container` et `container-fluid`**

> 

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> 

**6. Intérêt et coût d'un framework CSS**

> 

---

## 7. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
