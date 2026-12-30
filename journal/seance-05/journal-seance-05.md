# Journal de la séance 5 : Flight PHP

| | |
|---|---|
| **Numéro ETU** | ETU003331 |
| **Nom et prénom** | RANAIVOSON Miora Randie |
| **Date** | 29/12/2026 |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/randieranaivoson/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-05/journal-seance-05.md` |
| **Dernier commit** | |
| **Système et version de Composer et PHP** | Windows(WSL); Composer version 2.9.2; PHP version 8.5.4  |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☒ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☒ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☒ | ☐ |
| Lire le code source d'une bibliothèque | ☒ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☒ | ☐ | ☐ |

Rappelez les trois éléments de code écrits à la main que vous aviez notés à la fin de la séance 4.
  1. Le routage (`app/Core/Router.php`)
  2. La lecture de la requête
  3. Le rendu des vues
---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 21:45 | 1 | - Complétion de la section autoload de composer.json <br> - Suppression de `app/autoload.php` et remplacement des inclusions par `require __DIR__ . '/../vendor/autoload.php'` <br> - Lancement de `php tests/modeles.php` avec les tests qui passent | | |
| 06:20 | 2 | - Complétion de `public/index.php` <br> - Remplacement de la table de la séance 4 par des déclarations Flight tout en complétant les trous dans `config/routes.php` <br> - Lecture du paramètre de recherche avec l'objet de requête Flight <br> - Suppression de `app/Core/Router.php`, `app/Core/Request.php` et la classe de base `Controller` <br> Transformation des contrôleurs en classes simples sans héritage et déplacement des fonctions qui était dans `app/Core/Controller` en fonctions d'aides dans `helpers.php` <br> - Test de `/`, `/equipements`, `/equipements/2`, `/equipements/abc`. | | |
| 08:50 | 3 | - Rajout des routes manquants dans `routes.php` <br> - Lecture des données de formulaire avec les propriétés `query` et `data` de Flight <br> - Utilisation de `Flight::render()` et fonction `afficher($gabarit, $donnees, $titre)` qui l'affiche <br> - Utilisation de `Flight::map('notFound', ...)` pour page introuvable <br> - Utilisation de `Flight::redirect()` pour la redirection <br> - Correction de `formulaire.php`, dans la séance j'ai oublié un nom de variable en tant que $get_eq_id qui n'existait pas  | | |
| 22:00 | 4 | -Complétion du tableau de comparaison et conclusion | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : que contient `composer.lock` et pourquoi le versionne-t-on ? Quelle différence entre `composer install` et `composer update` ?**

> Réponse : composer.lock contient les dépendances de l'application, on le versionne pour garantir que chaque développeur et chaque serveur installe le même code. <br> - `composer install` installe exactement les versions inscrites dans `composer.lock` et `composer update` regarde le contenu de `composer.json`, telecharge et installe les versions les plus récentes et met à jour `composer.lock`

**Partie 2 : qui crée l'objet contrôleur : votre code ou Flight ? Que se passe-t-il si une méthode de contrôleur déclare un paramètre `int $id` ? Notez le message d'erreur exact et son explication.**

> Réponse : C'est Flight qui crée l'objet contrôleur. Si une méthode de contrôleur déclare un paramètre `int $id`, on a erreur 500 car la méthode attend alors un int alors que le paramètre reste en string car aucune partie de code ne l'a converti.

**Partie 4 : quelle conclusion tirez-vous du tableau de comparaison : fonctions prises en charge par le micro-framework, et éléments restant à votre charge ?**

> Réponse :Flight remplace la classe `Router` et `Request` de la séance 4, simplifie le rendu et les redirections. Les éléments restant à ma charge sont: les modèles qui interagissent avec la base, la validation vérifie le formulaire, les gabarits affichent les pages et les règles de gestion comme un prêt qui ne dépasse pas 14j.

**Partie 5 : quelle différence de comportement avec votre routeur de la séance 4 ? Qu'apporte la lecture du code source par rapport à la documentation ?**

> Réponse :

---

## 3. Vérifications des routes avec Flight

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | code 200, page d'accueil affichée| Oui |
| `GET /equipements/2` | code 200, page de detail | Oui |
| `GET /equipements/abc` | code 404 | Oui |
| `GET /equipements/999` | code 404 | Oui |
| `POST /prets/nouveau` avec des données invalides | code 200 (erreurs sous forme de tableau renvoyé à /prets/nouveau) | oui |
| `POST /prets/nouveau` avec des données valides (code de redirection) | code 303| 302 à la séance 4 |
| `GET /prets/3/retour` (route déclarée en POST seulement) | code 405 | oui |
| `php tests/modeles.php` | toutes les verifications passent | oui |


| Fonction | Séance 4 (code écrit par vous) | Séance 5 (Flight) | Lignes de code supprimées (estimation) |
|---|---|---|---|
| Lecture de la méthode et du chemin | `methode()` et `chemin()` de Request, à partir de `$_SERVER` (parse_url, rtrim) | `Flight::request()->url` | 7 lignes |
| Correspondance des routes | `repartir()` parcourt la table avec foreach, compare le chemin avec preg_match, puis vérifie la méthode | `Flight::route()` déclare chaque route et `Flight::start()` cherche directement celle qui correspond | 17 |
| Paramètres d'URL | mon routeur utilisait `preg_match ` pour trouver l'identifiant dans l'URL puis intval le convertissait en nombre |  `@id:\d+` dans la route, qui n'accepte que des chiffres.| 3 |
| Lecture de GET et POST | `$this->requete->get() et post()` dans `Controller`| `Flight::request()->query` et `->data` | 8 |
| Rendu des vues | Méthode vue() qui gère le tampon | fonction `afficher` utilisant `Flight::render` directement| 7 |
| Réponses 404 et 405 | appel `erreur(405, 'Méthode non autorisée pour cette adresse.');`| Geré directement par Flight, Flight::map pour 404 | 6 |
| Redirection | fonction `rediriger()` dans `Controller`| Utilisation de `Flight::redirect`| 7 |
| Chargement des classes | `app/autoload.php` avec `spl_autoload_register`| section autoload de `composer.json` | 12 |


---

## 4. Expérience de la partie 5 : lire le code de Flight

- **Fichier et ligne où `@id:[0-9]+` devient une expression régulière** :
- **Code obtenu pour `GET /prets/3/retour` et endroit du code source qui le décide** :
- **Code de redirection par défaut de Flight, comparé à celui de la séance 4** :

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
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-05/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Apport de Composer à un projet PHP**

> 

**2. Pourquoi versionner `composer.lock` mais pas `vendor/` ?**

> 

**3. Comment Flight associe-t-il une route à une méthode de contrôleur ?**

> 

**4. Un comportement de Flight qui a différé de votre routeur de la séance 4**

> 

**5. Deux éléments que Flight ne fournit pas et que l'application doit toujours écrire**

> 

**6. Une raison d'utiliser un micro-framework et une raison de s'en passer**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Résultat de l'installation de Docker (pour la séance 6)** :
  1.
  2.
  3.
- **Question à poser en début de séance 6** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Utiliser Composer (`require`, `install`, `dump-autoload`) | ☐ | ☐ | ☐ | ☐ |
| Déclarer des routes avec contraintes | ☐ | ☐ | ☐ | ☐ |
| Lire et produire une requête et une réponse HTTP avec un framework | ☐ | ☐ | ☐ | ☐ |
| Lire le code source d'une bibliothèque | ☐ | ☐ | ☐ | ☐ |
| Comparer code maison et framework | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `composer install`, `php init.php`, `php tests/modeles.php` et `php -S localhost:8000 -t public` fonctionnent
- [ ] `composer.json` et `composer.lock` versionnés, `vendor/` ignoré
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-05/` du dépôt public
- [ ] Captures dans `journal/seance-05/captures/`
- [ ] Sources placées dans `seance-05/`, commits poussés
- [ ] Tag `seance-05` créé et poussé
