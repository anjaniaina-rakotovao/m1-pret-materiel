# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** | ETU003160 |
| **Nom et prénom** | RAKOTOVAO Anjaniaina|
| **Date** | 28 Décembre 2026 |
| **Durée réelle** | 5h55min |
| **Dépôt public** | https://github.com/anjaniaina-rakotovao/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | git commit -m "Séance 2 : bilan  |
| **Système et version de PHP** | Mac OS - PHP 8.5.9|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | X | ☐ | ☐ |
| Connexion et requêtes avec PDO | ☐ | X | ☐ | ☐ |
| Requêtes préparées | X | ☐ | ☐ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | X | ☐ |
| Échappement et failles XSS | X | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 30 min | 1 | remplissage des cases vides |completer les parties vides du PDO | documentation sur PDO |
| 25 min| 2 | utilisation du boucle et condition dans l'affichage des listes | | |
|3h | 3 | réalisation du cahier de charge de fromulaire | | |
|1h 2 min | 4 | ralisation du cahier de charge pour details.php| | |
|17 min | 5 |éviter les répétitions en insérant require des deux nouveaux fichier header et footer, spécialement pour les parties répétitifs | | |
| 33min | 6 | faire les champs de recherche| | |
|10min | 7 | faire les recherches multicritères | | |

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :la difference c'est que dans la deuxième pfp init les contenus de la base a été réecris mais ce n'est pas la première initialisation, c'est à dire que le premier php init écrit dans la base, et les autres effacent et réécris. le pdo errmode sert à montrer les erreurs dans les requêtes lancées.Le fichier .sqlite n'est pas versionné parce que c'est la base elle même, elle peut changer à chaque fois, c'est aussi une histoire de confidentialité .A la place on enregistre .sql

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :<?= ... ?> et <?php echo ... ?> sont les mêmes car ils fassent toute echo des contenus du php, on met int avant id car les contenus reçu sont par défauts des chaînes d'articles 

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :A l'actualisation apres un enregistrement, la page de liste s'actualise juste mais rien ne se passe en parallele, sans redirection, le formulaire redemandera de valider de renvoyer le formulaire, c'est à dire de faire une double enregistrement

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :Il y avait 31 lignes identiques dans les fichiers. La différence c'est que pour include, la page s'insère mais dans le cas ou si le fichier est introuvable, la page se recharge mais avec une erreur sur la partie introuvable, dans le cas require, la page ne s'affiche même pas car le fichier est réquis et est necessaire, la page ne se charge même pas. Il est fragile car les variables ne sont pas accessibles partout.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse : On peut dire que la requête préparé arrive déjà a proteger ce qu'il peut protegere, sutout les injections sql. Non, l'échappement html sert a protéger les données affichés mais les requêtes prépares protègent ce quit entrent. 

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | demander de remplir les cases obligatoires avant de soumettre| oui |
| E-mail invalide | demander de ressaisir l'email | oui |
| Retour antérieur à la sortie | erreur disant que la date de retour doit être supérieur | oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | création d'une nouvelle prêté et statut vers prêté| oui |
| Actualisation (F5) après enregistrement | l'enregistrement ne de se refait pas grâce au header | oui|
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | 0 erreurs , le changement de statut se refait même si il a déjà été fait| non |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) :
- **Recherche normale** (valeur saisie et résultat) :
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication :
- **Correction appliquée** (copiez la ligne de code) :
- **Résultat après correction** :

### Expérience B : faille XSS

- **Ligne de code sans échappement** :
- **Valeur enregistrée** :
- **Comportement observé dans la page** :
- **Explication** :
- **Correction appliquée et résultat** :

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** :Partie 1 , niveau 1
- **Essai seul avant le prompt** : 6, reference sans S
- **Prompt envoyé** :comment appliquer le foreign key dans une base ?
- **Réponse retenue** :REFERENCES + la colonne et table associé
- **Réponse rejetée ou modifiée**:
- **Vérification effectuée** :
- **Apprentissage**  : references pour associer les clés étrangères

### Échange n° 2

- **Partie / niveau** :Partie 1 , niveau 1
- **Essai seul avant le prompt** :8min
- **Prompt envoyé** : comment initialiser un pdo? pour un dbfile déjà existant ?
- **Réponse retenue** :on indique dedans le type de base où l'on veut connecter
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :quand on crée le pdo, on insere la base et le fichier de la base associé si psqlite

### Échange n° 3

- **Partie / niveau** :Partie 1 , niveau 1
- **Essai seul avant le prompt** :8min
- **Prompt envoyé** : comment initialiser un pdo? pour un dbfile déjà existant ?
- **Réponse retenue** :on indique dedans le type de base où l'on veut connecter
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :quand on crée le pdo, on insere la base et le fichier de la base associé si psqlite

### Échange n° 4

- **Partie / niveau** :Partie 1 , niveau 1
- **Essai seul avant le prompt** :8min
- **Prompt envoyé** : quand on initialise la base pdo, avant les requête, et qu'on a un fichier .sql avec les prompts, comment obtenir le contenu de ce fichier .sql
- **Réponse retenue** :exec, pour excuter ce qu'il y a dedans
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :
---

### Échange n° 5

- **Partie / niveau** :Partie 2 , niveau 1
- **Essai seul avant le prompt** :10min
- **Prompt envoyé** : comment montrer dans un html le contenu obtenu via php avant la variable?
- **Réponse retenue** :le type de retour qu'on veut adapter selon les réponses
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

### Échange n° 6

- **Partie / niveau** :Partie 2 , niveau 1
- **Essai seul avant le prompt** :10min
- **Prompt envoyé** : comment écrire des condition dans php?
- **Réponse retenue** :direct dnas le php
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :if se tremine avec endif, il peut être écrit diremnect en dehors des balises

### Échange n° 7

- **Partie / niveau** :Partie 2 , niveau 1
- **Essai seul avant le prompt** :20min
- **Prompt envoyé** : comment teste une page direct de php si je n'utilise pas xampp?
- **Réponse retenue** :lancer sur le port 8000 et sur le lien y insérer directement le nom du fichier
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :on peut le mettre directement apres l'url pour le sphp lancé directement dans le terminal

### Échange n° 7

- **Partie / niveau** :Partie 2 , niveau 2
- **Essai seul avant le prompt** :19min
- **Prompt envoyé** : comment faire un query pdo selon un variable comme parametre ?
- **Réponse retenue** : utiliser pdo prepare et c'est dans execute que l'on insere le parametre
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :difference entre query; prepare


### Échange n° 8

- **Partie / niveau** :Partie 3 , niveau 2
- **Essai seul avant le prompt** :
- **Prompt envoyé** : comment stocker les valeurs anciennes valeurs d'une formulaire dans php  seulement pour une condition?
- **Réponse retenue** : ajouter les conditions directement dans le value, de cette manière dans le input <?= $condition ? $ancienneValeur : '' ?>
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : les conditions ne sont pas à mettre dans le moteru mais peuvent être inséré direcemtent dans le input


### Échange n° 9

- **Partie / niveau** :Partie 3 , niveau 2
- **Essai seul avant le prompt** :25
- **Prompt envoyé** : comment garder les valeurs d'un select du coup de cette même maniere ? et de text area?
- **Réponse retenue** : pour un selct utuliser selected et pour text area directement dans la balise
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : la mnière de mettre les value ne sont pas les même pour toutes les types de champs

### Échange n° 10

- **Partie / niveau** :Partie 3 , niveau 2
- **Essai seul avant le prompt** :24min
- **Prompt envoyé** : comment faire des transaction en php
- **Réponse retenue** : beginTransaction(), commit(), rollback()
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : 

### Échange n° 11

- **Partie / niveau** :Partie 3 , niveau 2
- **Essai seul avant le prompt** :0
- **Prompt envoyé** : comment faire des redirections vers une page dans php?
- **Réponse retenue** : header('Location: fichier')
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : 

### Échange n° 12

- **Partie / niveau** :Partie 4 , niveau 2
- **Essai seul avant le prompt** :37min
- **Prompt envoyé** : comment renvoyer le code http 404 ? dans du php/html
- **Réponse retenue** : http_response_code(404);
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : 

### Échange n° 13

- **Partie / niveau** :Partie 5 , niveau 2
- **Essai seul avant le prompt** :8min
- **Prompt envoyé** : comment inclure des pages php dans un autre php ?
- **Réponse retenue** : via inclure ou require
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** : pour le class actif savoir d'abord quel est la page utilisé actuellement

### Échange n° 14

- **Partie / niveau** :Partie 6 , niveau 2
- **Essai seul avant le prompt** :7min
- **Prompt envoyé** : dans un requete sql, comment mettre les pourcentage pour faire les recherche s?
- **Réponse retenue** : dans le execute et mettre dans les deux sens, c'est à dire à la fin et au début
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :

--- 


## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| Fatal error: Uncaught PDOException: SQLSTATE[HY000]: General error: 25 column index out of range in /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-02/formulaire.php:47 Stack trace: #0 /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-02/formulaire.php(47): PDOStatement->execute(Array) #1 {main} thrown in /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-02/formulaire.php on line 47|faute de frappe dans les execute storie au lieur de sortie | changer en sortie | toujours vérifier |
|Fatal error: Uncaught TypeError: Cannot access offset of type string on string in /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-02/detail.php:70 Stack trace: #0 {main} thrown in /Users/zoelisoaanjaniaina/Documents/anjaniaina/master/sceance/m1-pret-materiel/seance-02/detail.php on line 70|fetch ne prends qu'une seule ligne|fetchAll|utiliser fetch pour une seule ligne et fetchAll pour plusieurs lignes|

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : ajouter avec OR pour les autres colonnes dans la requête de recherche
- **Résultat** (captures dans `journal/seance-02/captures/`) :
- **Limites constatées** :dans le cas où il y a plusieurs colonnes

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> POST pour les données envoyés via les formulaire, et GET pour les données déjà existant que ce soit par URL ou lors du chargement de la page

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Pour éviter les injéctions SQL mais preparer les valeurs que l'on veut introduire pour qu'il ne construit pas la requête, mais qu'il l'insère comme valeur dans la requête. 

**3. Rôle de `htmlspecialchars`, et faille évitée**

> Je ne sais pas vraiment encore.

**4. Pourquoi rediriger après un POST réussi ?**

> Pour ec=viter de renvoyer le formulaire et d'enregistrer deux fois les données.

**5. Différence entre `include` et `require`**

> Require pour les fichiers vraiment requis obligatoire pour faire marcher la page, include reste optionnelle si les fichiers sont intouvables.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> toutes les requêtes alourdissent la partie php du fichier

---

## 9. Bilan

- **Une notion maintenant claire** :include et require 
- **Une notion encore floue** : l'échappement html
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) : 60%
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
  1.Les requetes de partout
  2.redirection entre page différents certains href
  3.les rendu des fromulaires dans le même fichier
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | X | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | X | ☐ |
| Requêtes préparées | ☐ | ☐ | ☐ | X |
| Traitement d'un formulaire POST | ☐ | X | ☐ | ☐ |
| Échappement et failles XSS | ☐ | X | ☐ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ X ] `php init.php` recrée la base sans erreur
- [ X ] Numéro ETU renseigné en tête de journal
- [ X ] Journal placé dans `journal/seance-02/` du dépôt public
- [ X ] Captures dans `journal/seance-02/captures/`
- [ X ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ X ] Tag `seance-02` créé et poussé
