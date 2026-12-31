# Journal de la séance 3 : point d'entrée unique et routage

| | |
|---|---|
| **Numéro ETU** | ETU003160 |
| **Nom et prénom** | RAKOTOVAO Anjaniaina |
| **Date** | 28 Décembre 2026  |
| **Durée réelle** | |
| **Dépôt public** | https://github.com/anjaniaina-rakotovao/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-03/journal-seance-03.md` |
| **Dernier commit** | |
| **Système et version de PHP** | Mac OS - PHP 8.5.9 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | X | ☐ | ☐ |
| Écrire une expression régulière simple | X | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | X | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | X | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | X | ☐ | ☐ |

Notez aussi, en trois lignes, les trois défauts de la séance 2 que vous avez repérés à la fin du TP précédent.
- répétitions des requêtes dans les fichiers.
- la partie traitement des php est très lourd
- les URL et liens nécessitent de connaître les noms précis des fichiers associés.

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 40 min | 1 | arrangement des codes, et amélioration de la structure et de la sécurité du code| | |
| 1h 18 min| 2 | faire marcher les routes et les indexs | rempplir les champs | documentation sur internet |
| | 3 | | | |
| | 4 | | | |
| | 5 | | | |
| | 6 | | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `/equipements` et `/equipements/` avant et après `rtrim` ? Pourquoi `public/` est-il passé en racine du serveur plutôt que `seance-03/` ?**

> Réponse : La différence de comportement entre /equipements et /equipements/ avant et après rtrim est que on obtient les mêmes chaines de caractères après cette fonction. La fonction rtrim retire le dernier / pour celui qui en a. Vu que seance 03 est la racine du projet, on y met le dossier public. La raison est que le serveru qui va l'envoyer vers le navigateur pourra voir le dossier, tout en sachant que le dossier public est le seul qui peut être vu par le navigateur.Il est necessaire de le transformer en int parce que http_response_code va recevoir des int pour éviter les erreurs http.

**Partie 2 : que signifie l'opérateur `...` dans `$action(...)` ? Pourquoi distinguer 404 et 405 ? Quel est l'intérêt de convertir les paramètres en entiers à cet endroit ?**

> Réponse : ... dans actions signifie de repartir le tableau par colonne en plusieurs arguments, au lieu d'avoir une seule argument de une seule tableau. Il faut ditiquer 404 et 405 pour bien différenciers les erreurs par les regles de nomenclatures globales, car ce sont 2 erreurs différents.

**Partie 3 : combien de fichiers PHP sont accessibles directement depuis le navigateur ? Que contenait chaque ancienne page que vous avez désormais écrit une seule fois ?**

> Réponse :

**Partie 5 : quelle règle d'architecture déduisez-vous pour les fichiers de configuration, les mots de passe et les bases de données ?**

> Réponse :

---

## 3. Tests du routeur (partie 4)

| Test | Résultat observé | Conforme à l'attendu ? |
|---|---|---|
| `GET /` | | |
| `GET /equipements/` | | |
| `GET /equipements/3?q=x` | | |
| `GET /equipements/999` | | |
| `GET /equipements/abc` | | |
| `POST /equipements` | | |
| `GET /prets/3/retour` | | |
| `POST /prets/3/retour` (prêt déjà rendu) | | |
| `GET /index.php` | | |

---

## 4. Expérience de la partie 5 : exposer la base

- **Adresse testée et code obtenu pour `/pret.sqlite` avec la base dans `public/`** :
- **Codes obtenus pour `/src/db.php`, `/templates/layout.php`, `/data/pret.sqlite` avec la base remise dans `data/`** :
- **Explication du risque** :
- **Règle d'architecture retenue** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : Partie 1, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :7minutes
- **Prompt envoyé** :dans php, en quoi je dois parser les urls?
- **Réponse retenue (résumé)** :parseurl, ou parsestr pour les valiarbles (les requêtes)
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 2

- **Partie / niveau** :Partie 1, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :22 minutes
- **Prompt envoyé** :quels fonction comme parse url pour choisir entre deux?
return $chemin === '/' ? '/' : ___($chemin, '/')
- **Réponse retenue (résumé)** :rtrim, pour supprimer le contenu à droite
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :rtrim pour supprimer à droite, ltrim pour à gauche, trim pour les 2 côtés et il ne supprime pas seuelemnet 1 mais les consécutifs

### Échange n° 3

- **Partie / niveau** :Partie 1, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :5minutes
- **Prompt envoyé** :comment ouvrir et fermer une connexion PDO ? une seule fois dans la fonction de connexion pour que la connexion ne soit ouverte qu'une seule fois par requête
- **Réponse retenue (résumé)** mettre en null quand on ne l'utilise pas
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** : 

### Échange n° 4

- **Partie / niveau** :Partie 1, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :0 minute
- **Prompt envoyé** :pourquoi les fichiers index sont placés dans le dossier public plutôt qu'à la racine du projet ?
- **Réponse retenue (résumé)** raison de sécurité , le dossier public est le seul que le navigateur peut voir
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 5

- **Partie / niveau** :Partie 2, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :6 minute
- **Prompt envoyé** :dans la déclaration d'une route en php, comment préciser que c'est integer ? dans du php brute
- **Réponse retenue (résumé)** [0-9]+ pour les chiffres
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 6

- **Partie / niveau** :Partie 2, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :12 minute
- **Prompt envoyé** :qu'est ce qui est attendu ici, que veut cette partie dire ?

if (___($motif, $chemin, $trouve) !== 1) {
            continue;
        }
- **Réponse retenue (résumé)** preg_match()
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :au lieu de créer sa popre fonction pour chercher une expression dans une liste, on peut utiliser  directement preg_match()

### Échange n° 7

- **Partie / niveau** :Partie 2, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :12 minute
- **Prompt envoyé** :que fait array_shift? et array_map?
- **Réponse retenue (résumé)** array_shift enlève le premiere élément d'un tableau, array_map applique une fonction à un contenu de tableau
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

### Échange n° 8

- **Partie / niveau** :Partie 2, Niveau 1
- **Essai seul avant le prompt (durée, résultat)** :5 minute
- **Prompt envoyé** :comments appeler des données déclarés dans un autre fichier qui ne retourne que ces données ?
- **Réponse retenue (résumé)** dans le require le mettre direcetement dans un variable.
- **Réponse rejetée ou modifiée, avec la raison** :
- **Vérification effectuée (documentation, test, relecture du code)** :
- **Apprentissage (une phrase, avec vos mots)** :

---

## 6. Erreurs et corrections

Message d'erreur copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Warning: require(/Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-03/public/src/router.php): Failed to open stream: No such file or directory in /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-03/public/index.php on line 3

Fatal error: Uncaught Error: Failed opening required '/Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-03/public/src/router.php' (include_path='.:/opt/homebrew/Cellar/php/8.5.9/share/php/pear') in /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-03/public/index.php:3 Stack trace: #0 {main} thrown in /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-03/public/index.php on line 3| j'ai utilisé _DIR_ alors que les dossiers ne sont pas dans public, donc on ne les voit pas| ajouter .. | |
|---|---|---|---|
|<br />
<b>Fatal error</b>:  Uncaught Error: Call to undefined function action_liste() in /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-03/src/router.php:17
Stack trace:
#0 /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-03/public/index.php(8): repartir('GET', '/equipements', Array)
#1 {main}
  thrown in <b>/Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-03/src/router.php</b> on line <b>17</b><br | la fonction repartir appelle les actions dans routes.php alors que les actions n'existenent pas encore| creer action.php ||

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) :
- **Démarche suivie** :
- **Résultat** (captures dans `journal/seance-03/captures/`) :
- **Limites constatées** :

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Définissez le point d'entrée unique et indiquez le problème de la séance 2 qu'il résout**

> 

**2. Pourquoi `public/` est-il le seul dossier exposé par le serveur ?**

> 

**3. Que contient `$_SERVER['REQUEST_URI']` et comment isole-t-on le chemin ?**

> 

**4. Quelle différence entre une erreur 404 et une erreur 405 ?**

> 

**5. Quel est le rôle de `ob_start()` et `ob_get_clean()` dans la fonction `vue()` ?**

> 

**6. Deux défauts de l'organisation actuelle (fonctions globales, SQL dans les actions...)**

> 

---

## 9. Bilan

- **Une notion maintenant claire** :
- **Une notion encore floue** :
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :
- **Trois limites de mon code actuel (pour la séance 4)** :
  1.
  2.
  3.
- **Question à poser en début de séance 4** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Lire une requête HTTP (méthode, chemin) | ☐ | ☐ | ☐ | ☐ |
| Écrire une expression régulière simple | ☐ | ☐ | ☐ | ☐ |
| Organiser du code en plusieurs fichiers | ☐ | ☐ | ☐ | ☐ |
| Utiliser les fonctions de mise en tampon (`ob_start`) | ☐ | ☐ | ☐ | ☐ |
| Notions de sécurité d'un serveur web | ☐ | ☐ | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base et `php -S localhost:8000 -t public` démarre l'application
- [ ] Aucun fichier PHP hors de `public/index.php` n'est accessible directement
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-03/` du dépôt public
- [ ] Captures dans `journal/seance-03/captures/`
- [ ] Sources placées dans `seance-03/`, commits poussés
- [ ] Tag `seance-03` créé et poussé

---

## 11. Notes perso
- Dans la partie 1
  1.1- pour toute lien, chemin et URI restent les mêmes. Quand on ajoute une variable, le variable se montre dans requête
