# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003331 |
| **Nom et prénom** | RANAIVOSON Miora Randie |
| **Date** | 27/12/2026 |
| **Durée réelle** | 4h |
| **Dépôt public** | https://github.com/randieranaivoson/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | seance 3 termine |
| **Système et version de PHP** | Windows (WSL) et PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☒ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☒ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☒ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☒ | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.


  1. Je ne peux pas importer uniquement une seule fonction d'un fichier qui m'est utile dans un autre fichier
  2. Les états Disponible, Prêté, en panne sont écrits en dur à plusieurs endroits: en renommer ou ajouter oblige à modifier chacun d'eux
  3. Requêtes, logique et affichage dans un même fichier, plus le projet grandit plus le code sera long
---
Comparaison avec le code actuel : les trois défauts sont encore présents, car seance-03 est pour l'instant une copie de seance-02 pour cette partie de mise en place.

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 08:30 | 1 | Partie 1.1 Observation de la requête: <br> - Création de public/index.php et visite de `/`, `/equipements`, `/equipements/3?q=cam` et `/n-importe-quoi` <br> - On constate que seul Méthode reste identique pour ces adresses, URI, Chemin, Requête changent. URI contient l'adresse demandée, Chemin contient uniquement la ressource (c'est à dire l'adresse sans les paramètres de la requête) et Requête correspond uniquement aux paramètres de la requête<br> Partie 1.2: complétion la fonction qui renvoie le chemin demandé sans paramètres ni barre finale grâce à rtrim <br> Partie 1.3 <br>- Declaration des constantes `RACINE`, `DB_FILE` et `NOM_APPLICATION` dans `src/config.php`<br>- Utilisation de variable static dans src/db.php pour que la connexion ne soit ouverte qu'une seule fois par requête  | | |
| 17:00 | 2 | - Complétion des trous dans src/routes.php et src/router.php <br> - Création de fonctions provisoires dans src/actions.php pour afficher leur nom et la valeur du paramètre reçu <br> - Test des routes : /, /equipements, /equipements/3, /equipements/abc, /prets/nouveau, et un POST vers /equipements avec curl -X POST localhost:8000/equipements | | |
| 18:30 | 3 | - Implémentation des fonctions e(), classe_etat(), url(), vue(), rediriger(), erreur(), chemin_courant() dans src/helpers.php <br> - Implémentation d'une fonction par route dans src/actions.php <br> - La mise en page commune est maintenant dans layout.php qui affiche directement la variable $contenu <br> - Création d'une fonction menu_classe_active pour determiner le menu actif à partir du chemin courant <br> - Déplacement du code page par page avec suppression des anciens fichiers, les verifications des liens et test des routes <br> - Rajout du bouton de retour de pret dans la page de detail <br> - Mise à jour de init.php pour utiliser src/config.php et src/db.php| | |
| 22:45 | 4 | Test des routeurs avec curl | Une mauvaise méthode donnait une erreur 404 et non 405 | Rajout de `exit;` dans la fonction erreur($code, $message), qui a été oublié, de ce fait le reste du script (la ligne `erreur(404, 'Page introuvable.');`) était encore executée  |
| 23:15 | 5 | Déplacement temporaire de `data/pret.sqlite` dans `public/` et changement de `DB_FILE`, relancement du serveur: le fichier `pret.sqlite` est alors téléchargé. <br> - Test de http://localhost:8000/src/db.php, http://localhost:8000/templates/layout.php et http://localhost:8000/data/pret.sqlite qui donnaient tous un code 404 <br> - Remise de la base dans `data/` et retablissement de `DB_FILE`| | |
| 06:15 | 6 | - Ecriture des routes sous la forme `/equipements/{id}` <br> - Création d'une fonction `construire_motif` dans helpers.php qui prend la route et remplace les expressions comme entre `{}` grace à preg_replace, puis retourne le motif en ajoutant les délimiteurs `"#^"` et `$#`. Cette fonction est ensuite appelée dans la fonction repartir(string $methode, string $chemin, array $routes) avant le preg_match | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : Avant rtrim `/equipements` et `/equipements/` sont considérés comme des chemins différents à cause du `/` à la fin. rtrim enlève `/` et les 2 sont considérés comme même chemin alors. <br> `public/` est passé en racine du serveur plutôt que `seance-03` car index.php s'y trouve maintenant

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : l'opérateur `...` décompose le tableau en arguments. <br> - On distingue 404 et 405 pour pouvoir distinguer si c'est la ressource qui n'existe pas ou la méthode qui n'est pas autorisée. <br> - L'intérêt de convertir les paramètres en int est de garantir que les valeurs transmises aux fonctions soient bien des nombres entiers et non des chaînes de caractères

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse : Seul index.php est accessible. <br> Chaque ancienne page répétait l'inclusion des fichiers communs, la connexion à la base, l'inclusion de la mise en page avec header et footer 

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse : Les fichiers de configuration, les mots de passe et les bases de données ne doivent jamais être exposés, ici hors du dossier public.

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | HTTP/1.1 200 OK, page d'accueil | Oui |
| `GET /equipements/` | HTTP/1.1 200 OK, page de liste des equipements | Oui |
| `GET /equipements/3?q=x` | HTTP/1.1 200 OK, page de detail de l'équipement avec id 3 | Oui |
| `GET /equipements/999` | HTTP/1.1 404 Not Found | Oui, pas d'équipement avec id 999 |
| `GET /equipements/abc` | HTTP/1.1 404 Not Found | Oui |
| `POST /equipements` | HTTP/1.1 404 Not Found | Non, devrait être 405 car un lien avec methode GET existe |
| `GET /prets/3/retour` | HTTP/1.1 404 Not Found | Non, doit être 405 |
| `POST /prets/3/retour` (prêt déjà rendu) | HTTP/1.1 409 Conflict | Oui |
| `GET /index.php` | HTTP/1.1 404 Not Found | Oui |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** : code 200, le navigateur telecharge le fichier
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** : 404 pour les 3 adresses
- **Explication du risque** : Un fichier placé dans `public/` (dossier exposé au navigateur) peut être téléchargé par n'importe qui. Ici, le déplacement de la base dans public/ a été testé, ce qui permet à une personne d'obtenir alors toutes les données en base directement sans passer par des vérifications ou contrôles.
- **Règle d'architecture retenue** : La configuration, les mots de passe, et les bases de données restent en dehors du dossier qui est exposé au navigateur.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 3 / Niveau 2
- **Essai seul avant le prompt (durée, résultat)** : 15 min, l'utilisation des fonctions de tampon ne m'était pas claire
- **Prompt envoyé** : Expliquez moi ce qu'est un tampon et à quoi servent les fonctions `ob_start` et `ob_get_clean` en php
- **Réponse retenue (résumé)** : En PHP, un tampon (buffer) est un espace de stockage temporaire en mémoire qui permet de conserver les contenus générés (HTML, texte, etc.) avant de les envoyer au navigateur. La fonction ob_start() permet de démarrer ce tampon afin de capturer les sorties PHP au lieu de les afficher immédiatement, tandis que ob_get_clean() permet de récupérer tout le contenu capturé dans une variable, puis de vider et fermer le tampon pour éviter de capturer involontairement d'autres contenus.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** : documentation: https://www.php.net/manual/fr/function.ob-start.php
- **Apprentissage (une phrase, avec vos mots)** : ob_start stocke le contenu en mémoire, ob_get_clean le recupère dans une variable puis vide la mémoire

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

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : - Écriture des routes de la forme `/equipements/{id}`. <br> - Création de la fonction `construire_motif()` dans `helpers.php`. Elle remplace `{id}` par `(\d+)`, et ajoute le début et la fin du motif (`#^` et `$#`). <br> - Appel de cette fonction dans `repartir()`, avant de comparer la route avec l'adresse demandée. 
- **Résultat** (captures dans `journal/seance-03/captures/`) : Le routeur construit automatiquement le motif à partir de la route (`/equipements/{id}` devient `#^/equipements/(\d+)$#`).
- **Limites constatées** : - Seuls les paramètres numériques sont acceptés : une route comme `/categories/{slug}` ne fonctionnerait pas avec du texte.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> Un point d'entrée unique signifie que toutes les requêtes passent par un seul fichier. En séance 2, chaque fichier php était exposé au navigateur, alors que maitenant tout passe par un point d'entrée unique et les fichiers qui se trouvent uniquement dans le dossier public sont exposés.

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> Parce que c'est ce qui est configuré via la commande `php -S localhost:8000 -t public`

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> `$_SERVER['REQUEST_URI']`  contient l'adresse demandé. Pour isoler le chemin, on utilise parse_url.

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> Une erreur 404 indique que l'adresse est vraiment introuvable tandis qu'une erreur 405 indique que l'adresse existe mais la méthode de la requpete n'est pas la bonne.

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> ob_start() démarre la mise en mémoire du tampon : le rendu est stocké an mémoire au lieu d'être envoyé directement au navigateur. ob_get_clean() récupère ce contenu qui peut être placé dans une variable, puis ferme le tampon.

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> - Les actions contiennent directement le SQL, en plus de lire la requête et de préparer la vue <br> - Les fonctions sont déclarées globalement 

---

## 9. Bilan

- **Une notion maintenant claire** : L'utilisation des expression regex
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 20
- **Trois limites de mon code actuel (pour la séance 4)** :
  1. Logique de traitement et d'accès aux données mélangés dans actions.php
  2. Les fonctions de l'application sont déclarées globalement dans plusieurs fichiers, qui peut rendre le code difficile à organiser et à faire évoluer.
  3. Absence de structure par objet : le code utilise principalement des fonctions au lieu de classes et d'objets, organisation et réutilisation du code plus difficile.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☒ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☒ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☒ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☒ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ . ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ . ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ . ] Numéro ETU renseigné en tête de journal
- [ . ] Journal placé dans `journal/seance-03/` du dépôt public
- [ . ] Captures dans `journal/seance-03/captures/`
- [ . ] Sources placées dans `seance-03/`, commits poussés
- [ . ] Tag `seance-03` créé et poussé
