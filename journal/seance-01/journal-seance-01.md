# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | ETU003331 |
| **Nom et prénom** | RANAIVOSON Miora Randie |
| **Date** | 22/12/2026 |
| **Durée réelle** | 3h |
| **Dépôt public** | https://github.com/randieranaivoson/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | correction incoherence navbar |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 06:36 | 1 | Squelette `liste.html` complété, 3 équipements ajoutés, validateur html passé | erreur 503 renvoyé par validator.w3.org | J'ai utilisé `https://www.freeformatter.com/html-validator.html` |
| 06:53 | 2 | Attributs manquants (name, type) complétés, test de validation effectué (champ vide, e-mail non valide)| | |
| 08:10 | 3 | - Barre responsive avec 2 liens, bouton de repli sur mobile et lien de la page courante visible<br>- Tableau avec lignes rayées, survol, états des équipements affichés en couleur<br>- Bouton "Voir" avec contour bleu<br>- Formulaire de prêt suivant le style bootstrap avec les deux dates côte à côte et bouton "enregistrer le prêt" plein<br>- Footer centré et séparé du contenu | - Tous les éléments du navbar n'étaient pas affichés lorsque j'appuyais sur le bouton de repli | - Mauvaise structure html, j'avais 2 div avec class="collapse navbar-collapse" donc j'ai supprimé l'autre|
| 11:10 | 4 | - Capture des pages liste.html et formulaire.html à 360 px; 768 px et 1280 px<br>- Correction de débordement du tableau grâce à la classe `table-responsive` | | |
| 12:05 | 5 | - Construction de la page detail.html à partir de la maquette et redirection de "Emprunter" vers le formulaire, "Voir" vers detail.html | | |
| 13:20 | 6 | - Bouton de bascule JavaScript pour changer de thème (sombre ou clair), dont des explications étaient disponibles dans la section Color Mode de la documentation officielle de bootstrap | J'avais du mal à fixer le bouton de changement de thème dans le nav | Utilisation de la classe order-lg-last pour que le bouton reste en tant que dernier élément du conteneur|

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : La balise `meta viewport` sert à indiquer aux navigateurs mobiles d'afficher une page à la largeur réelle de l'appareil au lieu d'afficher la page de la même manière que sur desktop. On sépare `thead` et `tbody` pour distinguer l'en-tête et les données du tableau

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse : `id` sert à identifier un élément html tandis que `name` sert à identifier les données qui vont être envoyées ou récupérées lorsqu'on soumet un formulaire. C'est `name` qui servira à php.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse : Parmi les largeurs 360px, 768px et 1280px la navigation se replie pour 768px et 360px. <br> La classe qui commande ce seuil est navbar-expand-lg (seuil de 992px ici avec le breakpoint `lg` d'après la documentation officielle de bootstrap)
---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 / Niveau 2
- **Essai seul avant le prompt** (durée, résultat) : 15 min, je n'arrivais pas à trouver la cause pour laquelle tous les éléments du navbar n'étaient pas affichés lors de l'appui sur le bouton de repli
- **Prompt envoyé** : En bootstrap v5.3 qu'est ce qui cause le fait que l'appui sur le bouton de repli n'affiche pas tous les éléments de mon navbar mais uniquement le navbar-brand?
- **Réponse retenue** (résumé) : Lorsque tu appuies sur le bouton de repli (navbar-toggler), Bootstrap affiche uniquement le contenu qui se trouve dans l'élément ayant la classe collapse navbar-collapse. Vérifie la structure du navbar
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) : J'avais effectivement 2 div avec collapse navbar-collapse, le 2 ème a été supprimé et le tout testé dans le navigateur
- **Apprentissage** (une phrase, avec vos mots) : le bouton de repli affiche uniquement le contenu dans l'élément ayant comme classe collapse navbar-collapse

### Échange n° 2

- **Partie / niveau** : Partie 6 / niveau 3
- **Essai seul avant le prompt** : 10 min
- **Prompt envoyé** : Comment recuperer la balise html avec javascript?
- **Réponse retenue** : document.documentElement: document représente le document HTML chargé dans le navigateur et document.documentElement retourne l'élément racine du document, c'est-à-dire la balise <html>
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : un console.log(document.documentElement.getAttribute('lang')) me donne bien le html lang en console
- **Apprentissage** : documentElement retourne l'élément racine d'un document

### Échange n° 3

- **Partie / niveau** : Partie 6 / niveau 3
- **Essai seul avant le prompt** : 15 min
- **Prompt envoyé** : Comment fixer un bouton de changement de thème tout en haut à droite dans un nav avec bootstrap v5.3, même avec le bouton de repli pour les petits écrans?
- **Réponse retenue** : L'astuce consiste à placer le bouton de thème en dehors du .collapse, puis à changer son ordre sur grand écran avec order-lg-last.
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** : Le bouton reste en haut à droite même avec la responsivité et le repli
- **Apprentissage** : order-lg-last est une classe utilitaire qui place un élément en dernier dans son conteneur flex

---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : Stocker la valeur de data-bs-theme dans le localStorage et la changer lorsqu'on clique sur le bouton, puis modifier la valeur de data-bs-theme grâce à Javascript
- **Résultat** (captures dans `journal/seance-01/captures/`) : Bouton fonctionnel permettant de basculer entre le thème clair et le thème sombre.
- **Limites constatées** :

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

> 4 balises sémantiques de structure et leur rôle: <br>- header pour l'en-tête de la page <br>- main pour le contenu principal <br> - footer pour le pied de page <br>- nav pour le menu de navigation

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> Car `for` indique à quel champ le label est associé et `id` est nécessaire pour identifier l'élément label

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> à 500px un col-md-6 occupe toute la largeur de l'écran et à 900px un col-md-6 occupe la moitié

**4. Différence entre `container` et `container-fluid`**

> `container` possède une largeur maximale fixe selon les écrans et `container-fluid` occupe toujours la largeur à 100%

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Pour une même propriété, style.css est priorisé

**6. Intérêt et coût d'un framework CSS**

> Un framework css permet de réaliser une mise en page plus rapidement grâce à des classes qui sont déjà prédéfinies au lieu d'encore tout définir

---

## 7. Bilan

- **Une notion maintenant claire** : le repli de la barre de navigation avec Bootstrap. Seul le contenu placé dans l'élément collapse navbar-collapse est masqué puis affiché par le bouton de repli
- **Une notion encore floue** : gestion des colonnes bootstrap
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☒ | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☐ | ☒ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
