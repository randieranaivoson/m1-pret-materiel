# Journal de la séance 4 : MVC fait maison

| | |
|---|---|
| **Numéro ETU** | ETU003331 |
| **Nom et prénom** | RANAIVOSON Miora Randie |
| **Date** |  28/12/2026 |
| **Durée réelle** | 5h |
| **Dépôt public** | https://github.com/randieranaivoson/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-04/journal-seance-04.md` |
| **Dernier commit** | seance4-dernier-commit |
| **Système et version de PHP** | Windows (WSL) et PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☒ | ☐ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☒ | ☐ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

Notez aussi lesquelles des trois limites de la séance 3 la séance 4 doit traiter.

La limite: Logique de traitement et d'accès aux données mélangés dans actions.php, va être traitée
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:35 | 1 | -Complétion des trous de `app/Core/Database.php` et `app/Models/Equipement.php` <br> - Implémentation des méthodes `tous(string $recherche = '')`, `disponibles()`, `estDisponible(int $id)`, `decompte()` dans `app/Models/Equipement.php` | | |
| 09:00 | 2 | - Complétion des trous dans  `app/autoload.php` et `public/index.php` et déplacement de `config.php` dans `config/` <br> - Ecriture d'un script essai.php qui appelle `Equipement::tous()` et affiche le resultat avec `print_r` <br> - Correction de ma fonction tous(), mon bloc else contenait encore la condition `WHERE designation LIKE :recherche` <br> - Adaptation des chemins des imports dans `init.php` <br> - Lancement de init.php puis essai.php qui affiche bien la liste des équipements, suppression de essai.php  | | |
| 16:45 | 3 | - Implémentation des fonctions `methode()`, `chemin()`, `get($cle)`, `post($cle)` dans app/Core/Request.php <br> - Implémentation des fonctions `vue()`, `rediriger()`, `erreur()`dans app/Core/Controller.php <br> - Implémentation de `repartir($request)` dans app/Core/Router.php avec la classe qui a comme attribut la table des routes <br> - Declaration de la table des routes dans `config/routes.php` <br> - Création de AccueilController avec la méthode index() <br> - Création de EquipementController avec les méthodes liste(), detail($id) <br> - Création de app/Models/Pret avec les méthode `deEquipement($id)`, `valider($valeurs)`, `enregistrer($valeurs)`, `rendre($id)` <br> - Création de PretController avec les méthodes formulaire(), enregistrer(), retour($id) <br> - Le déplacement des fichiers depuis `templates/` vers `app/Views` a été fait petit à petit lors du test de chaque route, puis le dossier a été supprimé. <br> - `src/` a également été supprimé, le contenu de helpers a été adapté et placé dans `app/helpers.php` | | |
| 22:00 | 4 | Ecriture du script dans `tests/modeles.php`: - définition de `DB_FILE` vers un fichier temporaire avant d'inclure config.php <br> - Creation de la base avec schema.sql <br> - Definition de la fonction `verifier(bool $condition, string $message)` qui affiche OK ou ÉCHEC <br> - Verification des comportements: tous avec et sans recherche, trouver d'un identifiant existant et inexistant, disponibles, valider avec un cas valide, un e-mail invalide et un équipement déjà prêté, enregistrer suivi du changement d'état, rendre suivi du retour à « Disponible » <br> - Rajout de code pour suppression de la base temporaire et code de sortie | | |
| 09:50 | 5 | - Expérience A: rajout de verificaton de la différence entre `date_sortie` et `date_retour` qui ne doit pas dépasser 14jours dans la fonction `valider()` dans app/Models/Pret.php <br> - Expérience B: execution des commandes de verification avec `grep` et tests de quelques url avec `curl` pour verifier les codes http rendus  | | |
| 10:50 | 6 | - Implémentation d'une fonction `enRetard()` dans `app/Models/Pret` pour récupérer la liste des prêts en retards (prêts non rendus dont la date de retour prévue est dépassée) <br> - Rajout d'une route pour `/prets/retards` dans `config/routes.php` <br> - Rajout de la fonction `enRetard()` dans `PretController` <br> - Création de la page dans `Views/retards.php`   | | |

### Questions posées par le TP

**Partie 1 : que signifie `static` devant une méthode ? Pourquoi la connexion est-elle conservée dans une propriété statique ? Quelle différence entre `self::` et `$this->` ?**

> Réponse : `static` devant une méthode sert à préciser que la fonction est statique, c'est à dire que la fonction est propre à la classe et peut être appelée sans créer un objet. <br> - La connexion est conservée dans une propriété statique pour avoir qu'une seule connexion par requête peu importe le nombre d'appel à la fonction. <br> - `self::` sert à appeler une fonction ou attribut statique et `$this->` sert à appeler une fonction ou attribut propre à un objet

**Partie 2 : quand PHP appelle-t-il la fonction du chargeur ? Que se passe-t-il si le nom du fichier ne correspond pas au nom de la classe ?**

> Réponse : La fonction du chargeur est appelée lorsqu'une classe est utiliséé sans avoir été chargée. <br> - Si le nom du fichier ne correspond pas au nom de la classe, le fichier sera introuvable avec la ligne `is_file($chemin)` qui retournera false donc la classe ne sera pas chargée 

**Partie 3 : pourquoi la méthode `erreur()` du contrôleur de base est-elle publique ? Que gagne-t-on à regrouper la validation dans le modèle ?**

> Réponse : La méthode `erreur()` du contrôleur de base est publique car Router.php dans la fonction repartir doit l'appeler pour les erreurs 404 et 405. <br> - Regrouper la validation dans le modèle permet de garder des contrôleurs courts et de placer les règles métier à un seul endroit.

**Partie 4 : quelles parties de l'application restent impossibles à tester ainsi, et pourquoi ?**

> Réponse : - Les vues: on ne peut pas verifier le rendu visuel des pages <br> - Les redirections dans les controllers

**Partie 5 : combien de fichiers la règle des 14 jours a-t-elle demandé de modifier, et lesquels ? Comment se compare l'effort avec celui de la séance 2 ?**

> Réponse : La règle des 14 jours n'a demandé de modifier qu'un seul fichier de l'application : `app/Models/Pret.php`, dans la méthode `valider()`. En séance 2, un seul fichier aurait aussi suffi : `formulaire.php`, dans `validateData()`.

---

## 3. Résultats de `php tests/modeles.php` et audit des dépendances (partie 5)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| Nombre de vérifications écrites et nombre réussies | 11 écrites, 11 réussies | Oui |
| `grep -rn "Database" app/Controllers app/Views` | Aucune ligne affichée | Oui |
| `grep -rnE "echo\|<html\|<div" app/Models` | Aucune ligne affichée | Oui |
| `grep -rnE '\$_(GET\|POST)' app/Models app/Views` | Aucune ligne affichée | Oui |
| Routes de la séance 3 conservées (codes 200, 404, 405, 302) | `GET /`: 200; `GET /equipements/`: 200;  `GET /equipements/3?q=x`:200; `GET /equipements/999`:200; `GET /equipements/abc`: 404;  `POST /equipements`:405; `GET /prets/3/retour`:405; `POST /prets/3/retour`:409;     | Non, le renvoi d'erreur 404 a été oublié dans EquipementController lorsque l'équipement est introuvable, de ce fait a été ajouté |

---

## 4. Expérience A de la partie 5 : modifier une règle de gestion

- **Règle ajoutée (durée maximale de 14 jours) et fichiers modifiés**: j'ai ajouté le contrôle dans `Pret::valider()` : la date de retour prévue ne peut pas dépasser la date de sortie de plus de 14 jours. Un seul fichier de l'application est modifié : `app/Models/Pret.php`.
- **Même modification dans la séance 2 : fichiers concernés** : un seul fichier également, `formulaire.php`, dans ma fonction `validateData()`.
- **Conclusion sur la séparation des responsabilités** : ici, la séparation ne réduit pas le nombre de fichiers à modifier. Mais la règle se trouve dans le modèle, séparée du HTML, de `$_POST` et des redirections. Elle est plus facile à retrouver, réutilisable et testable avec `tests/modeles.php`, sans navigateur.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :
- **Essai seul avant le prompt (durée, résultat)** :
- **Prompt envoyé** :
- **Réponse retenue (résumé)** :
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `127.0.0.1:55442 [500]: GET /equipements`<br>`Uncaught Error: Call to undefined method App\Models\Equipement::liste()` | La méthode s'appelle `tous()` et non `liste()`. | Remplacer `liste()` par `tous()`. | Vérifier les noms des méthodes dans les modèles. |
| `127.0.0.1:54880 [500]: POST /prets/nouveau`<br>`Uncaught Error: Call to protected method App\Models\Pret::valider()` | La méthode était `protected` alors qu'elle est appelée depuis `PretController`. | Déclarer la méthode `valider()` en `public`. | Vérifier la visibilité des méthodes appelées depuis d'autres classes. |
| `127.0.0.1:55011 [500]: GET /equipements/4`<br>`Uncaught TypeError: App\Models\Pret::deEquipement(): Return value must be of type array\|false, none returned`<br>`in /home/randie/projets/m1-pret-materiel/seance-04/app/Models/Pret.php:42` | La méthode `deEquipement()` ne retournait aucune valeur. | Ajouter `return $historiques;` après `fetchAll()`. | Vérifier que toutes les méthodes ayant un type de retour déclaré retournent bien une valeur. |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : Implémentation d'une fonction `enRetard()` dans `app/Models/Pret` pour récupérer la liste des prêts en retards; rajout d'une route pour `/prets/retards` dans `config/routes.php`; rajout de la fonction `enRetard()` dans `PretController`; Création de la page dans `Views/retards.php` et rajout d'un menu "Prêts en retard" dans le navbar
- **Résultat** (captures dans `journal/seance-04/captures/`) : La liste des prêts en retards affichés s'il y en a
- **Limites constatées** : affiche uniquement les prêts actuellement en retard, sans possibilité de filtrer les résultats par date ou par emprunteur. <br> - gestion des pénalités de retard

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Rôle du modèle, de la vue et du contrôleur, en une phrase chacun**

> Le modèle contient les logiques métiers et la récupération des données ou les intéractions avec la base de données. La vue concerne l'affichage des pages et données à l'utilisateur. Le contrôleur est responsable de la verification et redirection de chaque requête

**2. Deux règles de dépendance entre modèle, vue et contrôleur**

> Les vues ne récupèrent pas les données GET et POST; pas d'intéraction avec la base de données directement dans les controllers

**3. Rôle du chargeur automatique et association d'une classe à un fichier**

> Le chargeur automatique permet de charger une classe utilisée sans avoir à utiliser `require` ou `include` à chaque fois. Chaque classe est définie dans un fichier avec le même nom.

**4. Pourquoi tester un modèle sans passer par le navigateur ?**

> Tester un modèle sans passer par le navigateur permet de verifier directement la logique métier et les interactions avec la base sans dépendre de l'interface

**5. Différence entre une méthode `static` et une méthode d'instance, avec un exemple de chaque dans l'application**

> Une méthode static appartient directement à la classe et peut être appelée sans créer un objet de cette classe. Une méthode d'instance appartient à un objet créé à partir d'une classe.

**6. Deux limites de ce MVC fait maison**

> - L'adresse ne fonctionnera pas dans le cas où le paramètre sera un string et non un int avec la fonction `intval` dans la fonction `repartir()`<br> -  Pas de système de migration pour la base de données

---

## 9. Bilan

- **Une notion maintenant claire** : Le chargeur automatique
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois éléments de code écrits à la main qu'une bibliothèque pourrait fournir (pour la séance 5)** :
  1. Le routage (`app/Core/Router.php`)
  2. La lecture de la requête
  3. Le rendu des vues
- **Question à poser en début de séance 5** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire une classe PHP (méthodes, propriétés, `static`) | ☐ | ☐ | ☒ | ☐ |
| Utiliser les espaces de noms et le chargement automatique | ☐ | ☐ | ☒ | ☐ |
| Séparer modèle, vue et contrôleur | ☐ | ☐ | ☐ | ☒ |
| Écrire un test automatisé simple | ☐ | ☐ | ☒ | ☐ |
| Expliquer une règle de dépendance entre couches | ☐ | ☒ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ . ] `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ . ] Aucune requête SQL dans les contrôleurs et les vues, aucun HTML dans les modèles
- [ . ] Numéro ETU renseigné en tête de journal
- [ . ] Journal placé dans `journal/seance-04/` du dépôt public
- [ . ] Captures dans `journal/seance-04/captures/`
- [ . ] Sources placées dans `seance-04/`, commits poussés
- [ . ] Tag `seance-04` créé et poussé
