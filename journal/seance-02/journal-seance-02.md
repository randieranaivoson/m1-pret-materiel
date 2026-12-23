# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003331 |
| **Nom et prénom** | RANAIVOSON Miora Randie |
| **Date** | 22/12/2026 |
| **Durée réelle** | 5h30 |
| **Dépôt public** | https://github.com/randieranaivoson/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | seance 2 termine |
| **Système et version de PHP** | Windows (WSL) - PHP 8.5.4 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☒ | ☐ | ☐ |
| Requêtes préparées | ☐ | ☒ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☒ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 19:50 | 1 | - Consultation de la documentation `https://www.php.net/manual/fr/pdo.setattribute.php` et complétion des trous des 3 fichiers <br> - Execution de php init.php avec message annonçant 4 équipements <br>- Verification de data/pret.sqlite non tracé par git <br>- Relancement de php init.php | | |
| 21:54 | 2 | - Remplacement du tableau statique de la séance 1 en tableau alimenté par la base <br> - Pastille de couleur pour les états <br>- Message lorsque la liste des equipements est vide | | |
| 06:30 | 3 | - Traitement de l'envoi du formulaire dans la même page formulaire.php <br>- Liste déroulante des équipements lue en base avec récuperation de ceux qui sont disponibles uniquement <br>- Préselection de l'equipement correspondant lorsque l'adresse inclu une variable equipement en get <br>- Validation des valeurs envoyées côté serveur lors de la soumission du formulaire (nom obligatoire, e-mail valide, deux dates obligatoires, retour prévu non antérieur à la sortie, équipement réellement disponible) <br>- Message d'alerte listant toutes les erreurs saisies que j'ai stocké en tableau et conservation des valeurs saisies dans le formulaire <br>- Enregistrement du prêt lorsque tout est valide et passage de l'equipement concerné à l'état Prêté <br>- Redirection vers `liste.php` lorsqu'un enregistrement a été effectué sans erreur <br>- Test effectué et message d'erreur affiché pour : Envoi du formulaire vide, puis avec un e-mail invalide, puis avec un retour antérieur à la sortie. <br>- Verification du changement d'état dans `liste.php` lorsque le prêt est valide <br>- Verification d'affichage de message d'erreur lorsque l'équipement n'est pas disponible en modifiant la valeur du champ `select` via `Inspecter (F12)` du navigateur | Temps consacré à la lecture et à la recherche dans les documentations pour rappel des notions. | |
| 10:09 | 4 | - Affichage des détails (reference, designation, etat) et des historiques (plus récent en premier) d'un équipement dans detail.php dont l'identifiant est envoyé via get avec l'url `detail.php?id=`. La date de retour effective d'un prêt est affichée dans l'historique lorsque celle-ci existe <br>- Affichage de message d'erreur et renvoie de code HTTP 404 pour un identifiant invalide ou inexistant <br>- Le bouton "Emprunter" n'est affiché que si l'équipement est disponible et redirige vers `formulaire.php` avec l'équipement correspondant présélectionné | | |
| 18:40 | 5 | - Création de inc/header.php et inc/footer.php que toutes les pages utilisent <br>- Titre de page et lien actif de la navigation selon la page sans dupliquer le fichier | | |
| 20: 02 | 6 | Expérience A: <br>-Ajout d'un champ de recherche d'equipement par designation dans liste.php , via méthode get <br>- Requête sql construite directement en concatenant la valeur <br> Expérience B: <br>- Retirer l'echappement pour l'affichage du nom de l'emprunteur dans detail.php <br>- Enregistrement d'un prêt via le formulaire dont le nom de l'emprunteur est `<script>alert('XSS')</script>` <br>- Ouverture de la page d'équipement qui m'a directement affiché une alerte Javascript <br>- Remise de l'échappement et rechargement de la page avec `<script>alert('XSS')</script>` considéré comme texte brut comme resultat| | |
| 22:40 | 7 | Affichage du nombre d'équipements par état à l'aide d'une seule requête de regroupement | Trouver une solution pour afficher tous les états même si nombre d'équipement = 0 | utiliser `VALUES` directement dans une sous-requête pour créer un ensemble fixe de valeur des 3 différents états actuels et effectuer une jointure de l'ensemble avec la table equipements |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse : - `php init.php` lancé la première fois crée le fichier sqlite qui n'existe pas encore et execute le script dans schema.sql . Lancé la deuxième fois, le fichier n'est plus recréé mais schema.sql supprime les tables d'abord puis recrée le tout <br> - `PDO::ERRMODE_EXCEPTION` sert à lever une exception PDOException si une erreur se produit <br> - Le fichier `.sqlite` n'est pas versionné à cause de la ligne `data/*.sqlite` qu'on a mis dans le gitignore

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse : `<?= ... ?>` affiche directement la valeur d'une variable sans necessité d'echo; `(int)` devant `$eq['id']` sert à caster l'id en int et s'assurer que la valeur passée est alors bien un entier.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse : Avec la redirection, l'actualisation de la page après un enregistrement nous donne un nouveau formulaire vide. Sans redirection, les dernières données soumises peuvent être renvoyées lors de l'actualisation de la page, ce qui peut entraîner des doublons

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse : 51 lignes (en-tête, navigation, pied de page avec script de changement de thème) sont répétées dans mes 3 fichiers (detail.php, formulaire.php, liste.php) <br> - La différence entre `include` et `require` est le fait qu'avec `include` si le fichier n'existe pas ou ne peut pas être chargé, PHP génère un avertissement et continue l'exécution du reste du code, tandis qu'avec `require` php génère une erreur et le code restant n'est pas executé <br> - header.php dépend de variables créées ailleurs, et rien ne garantit que chaque page les crée correctement.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : une requête préparée suffit pour protéger les requêtes SQL contre les injections SQL. En revanche, l'échappement HTML reste nécessaire lorsqu'on affiche des données provenant de l'utilisateur. Les deux protections ne sont pas interchangeables : elles répondent à deux problèmes de sécurité différents.
---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | En enlevant "required", un message d'erreurs indiquant les champs qui sont vides sont affichés, prêt non enregistré | Oui |
| E-mail invalide | Un message d'erreur "L'email ... est invalide" est affiché, prêt non enregistré | Oui |
| Retour antérieur à la sortie | Un message d'erreur "La date de retour prévue ne peut pas etre antérieure à la date de sortie" affiché, prêt non enregistré | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Prêt enregistré verifié via une requête en base "select * from prets;", état de l'équipement modifié verifié dans `liste.php` qui est bien "Prêté" | Oui |
| Actualisation (F5) après enregistrement | On est redirigé vers `liste.php` donc rien n'est conservé, un nouvel accès à `formulaire.php` nous donne un tout nouveau formulaire vide | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Message d'erreur "L'equipement n'est pas disponible" affiché, prêt non enregistré | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : $equipements = $pdo->query("SELECT * from equipements WHERE designation='".$q."'")->fetchAll();
- **Recherche normale** (valeur saisie et résultat) : la valeur saisie est "Caméra", resultat: une seule ligne correspondant à Caméra est affiché dans la liste
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : requête obtenue: "SELECT * from equipements WHERE designation='%' OR '1'='1'"
- **Correction appliquée** (copiez la ligne de code) : $stmt = $pdo->prepare("SELECT * from equipements WHERE designation=:q"); $stmt->execute(['q' => $q]); $equipements = $stmt->fetchAll();
- **Résultat après correction** : En recherchant ' OR '1'='1'", on obtient maintenant aucun équipement

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $h['emprunteur'] ?> · <?= e($h['date_sortie']) ?> <i class="bi bi-arrow-right"></i> <?= e($h['date_retour_prevue']) ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : Une alerte javascript est affichée dès qu'on accède à la page de détail de l'éauipement concerné
- **Explication** : sans l'échappement, `<script>alert('XSS')</script>` est considéré comme une vraie balise script et le code javascript à l'intérieur s'execute. L'échappement sert à transformer les caractères spéciaux HTML afin qu'ils soient affichés comme du texte
- **Correction appliquée et résultat** : L'échappement a été remis et le script n'est plus executé car `<script>alert('XSS')</script>` est maintenant affiché comme texte brut

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1 / Niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 10 min à cause de l'oubli des noms des fonctions disponibles
- **Prompt envoyé** : Donnez-moi la liste de fonctions de récupérations fetch en php avec pdo
- **Réponse retenue** (résumé) : fetch() : une ligne à la fois; fetchAll() : toutes les lignes ; fetchColumn() : une valeur dans une colonne ; fetchObject() : une ligne sous forme d'objet.
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : documentation php `https://www.php.net/manual/fr/class.pdostatement.php`
- **Apprentissage** (une phrase, avec vos mots) : les fonctions de récupérations de données sont fetch, fetchAll, fetchColumn, fetchObject

### Échange n° 2

- **Partie / niveau** : Partie 7 / niveau 3
- **Essai seul avant le prompt** : 10 min
- **Prompt envoyé** : Comment définir un ensemble de valeurs fixes directement dans une requête SQL sqlite pour pouvoir l'utiliser comme une table et effectuer une jointure avec une table existante
- **Réponse retenue** : placer VALUES directement dans une sous-requête. SQLite  nomme les colonnes column1, column2, etc selon le nombre de colonne  de VALUES
- **Réponse rejetée ou modifiée** : l'utilisation de CTE m'a également été proposée mais cette notion et la syntaxe m'est encore un peu floue
- **Vérification effectuée** : `RIGHT JOIN(VALUES('Disponible'), ('En panne'), ('Prêté')) AS temp` a été utilisé dans la requête et ces états sont maintenant tous affichés peu importe le nombre d'équipements 
- **Apprentissage** : On peut directement utiliser VALUES dans une sous-requête pour pouvoir simuler un ensemble fixe

*(Dupliquez le bloc autant de fois que nécessaire.)*

---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| `GET /favicon.ico - Uncaught PDOException: SQLSTATE[HY000]: General error: 1 no such column: temp.etat in /home/randie/projets/m1-pret-materiel/seance-02/index.php:10`<br>`Stack trace:`<br>`#0 /home/randie/projets/m1-pret-materiel/seance-02/index.php(10): PDO->query()`<br>`#1 /home/randie/projets/m1-pret-materiel/seance-02/index.php(14): getNbEqParEtat()`<br>`#2 {main}`<br>`thrown in /home/randie/projets/m1-pret-materiel/seance-02/index.php on line 10` | `temp` est un ensemble créé dans une sous-requête avec `VALUES`. J'ai utilisé l'alias `temp(etat)`, car je pensais que ça indiquerait le nom de colonne en tant que `etat`, mais SQLite ne prend pas en charge cet alias | Utiliser `temp.column1`, car la colonne ne peut pas être renommée de cette manière dans cette sous-requête | Avec SQLite, utiliser `columnN` sans alias de colonne sur une sous-requête `VALUES` |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : D
- **Démarche suivie** : - Requête pour récupérer les etats avec le nombre d'équipement: utilisation de VALUES pour créer un ensemble temporaire que j'ai nommé temp contenant les 3 états; jointure de l'ensemble avec equipements (RIGHT JOIN) pour pouvoir obtenir tous les états même si nombre d'équipement de l'etat = 0; COUNT(id) utilisé pour le comptage; GROUP By temp.column1 pour grouper par tous les états. <br> - Affichage : Bouclage de la liste obtenue par la requête
- **Résultat** (captures dans `journal/seance-02/captures/`) : Chaque état est affiché avec le nombre d'équipement correspondant
- **Limites constatées** : Les états sont écrits en dur, si on ajoute un autre état, il faut également modifier la requête

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> Avec GET, les données sont visibles et envoyées dans l'URL tandis qu'avec POST les données sont envoyées dans le corps de la requête

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée plutôt qu'une concaténation permet d'éviter les injections SQL

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` permet d'afficher les caractères spéciaux et d'interpreter le html en tant que texte brut, ce qui permet d'éviter une faille XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> Rediriger après un POST réussi pour pouvoir éviter une possiblité de nouvelle soumission des mêmes données qui viennent d'être insérées, donc éviter des doublons

**5. Différence entre `include` et `require`**

> `include` donne seulement un avertissement et continue d'executer le reste du code lorsque le fichier concerné est inexistant ou ne peut être chargé, tandis que `require` renvoit une erreur fatale et arrête l'execution du code

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> - L'organisation actuelle du code entraîne certaines duplications <br> - Traitement et métier non séparés de l'affichage

---

## 9. Bilan

- **Une notion maintenant claire** : Nécessité de htmlspecialchars et les failles XSS
- **Une notion encore floue** : 
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 30
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1. Je ne peux pas importer uniquement une fonction d'un fichier qui m'est utile dans un autre fichier
  2. Les états Disponible, Prêté, en panne sont écrits en dur à plusieurs endroits: en renommer ou ajouter oblige à modifier chacun d'eux
  3. Requêtes, logique et affichage dans un même fichier, plus le projet grandit plus le code sera long
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒  | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒  | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | ☒  |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒  | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒  | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ . ] `php init.php` recrée la base sans erreur
- [ . ] Numéro ETU renseigné en tête de journal
- [ . ] Journal placé dans `journal/seance-02/` du dépôt public
- [ . ] Captures dans `journal/seance-02/captures/`
- [ . ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ . ] Tag `seance-02` créé et poussé
