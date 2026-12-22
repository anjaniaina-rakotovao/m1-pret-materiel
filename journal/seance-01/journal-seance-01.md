# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** | `ETU003160` | 
| **Nom et prénom** | `RAKOTOVAO Anjaniaina`| 
| **Date** | `22 Décembre 2026`|
| **Durée réelle** | 4h40 |
| **Dépôt public** | https://github.com/anjaniaina-rakotovao/m1-pret-materiel.git |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | séance 1, partie 6 |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | X | ☐ |
| Formulaire HTML | ☐ | ☐ | X | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | X | ☐ | ☐ |
| Grille Bootstrap | ☐ | X | ☐ | ☐ |
| Tests responsive | X | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
| 25 min | 1 | remplissage d'une structure d'une page html  | certains partie sont remplis automatiquement avant quand j'utilisais encore l'IA surtout dans les header, comme le lang et avant je ne savais même pas la vrai structure des pages html | lang comme langue des pages et suivre le structure header, footer, main, nav|
|10 min | 2 |remplis les types et name de certains partie vide, comme les type mails| | |
| 1h30min| 3 | bootstrap des pages |recherche de chaque css dans le documentations | |
| 15min | 4 | capture des écrans| | |
|1h | 5 | page détail.html| transferer les css classe du badge vers l'autre page|utiliser .classList |
|20| 6 |mode sombre | comment changer le theme le couleur de tout| bootstrap montre déja son thème donc on prend le theme actuel et le change à son oppsé et ça se repète apres |

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse : meta viewport sert à adapter la page html avec la taille de l'écran utilisé. Il faut séparer thead et tbody parce que dans l'affichage on pourrait mettre en évident les en tête, et le corps, si jamais la page est trop petite les header sont toujours visibles.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :name est utilisé pour associer le label à son formulaire tel que id est le id du contenu du input .id servira à php.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :la largeur se replie en dessous de 992px, c'est la classe navbar navbar-expand-lg

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : partie 1 niveau 1
- **Essai seul avant le prompt** (durée, résultat) : 10 min
- **Prompt envoyé** : c'est quoi le équivalent de header footer mais de body dans un structure html
- **Réponse retenue** (résumé) :  <main> <!-- Contenu principal de la page --> </main>
- **Réponse rejetée ou modifiée**, avec la raison :
- **Vérification effectuée** (documentation, test dans le navigateur, validateur) :
- **Apprentissage** (une phrase, avec vos mots) :

### Échange n° 2

- **Partie / niveau** : partie 1 niveau 1
- **Essai seul avant le prompt** : 3 min
- **Prompt envoyé** :c'est quoi les lang dans html, est ce que c'est anglais ou autre chose ?
- **Réponse retenue** : fr, en, mg 
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :on écrit en fonction de la language de la page

### Échange n° 3

- **Partie / niveau** : partie 1 niveau 1
- **Essai seul avant le prompt** : 13 min
- **Prompt envoyé** :si ce n'est pas une liste , mais qu'on va lister des liens, on met quoi avant et après les balises a ??
- **Réponse retenue** : nav, div en fonction de ce qu'on fait mais nav vu que que c'est un lieu de navigation
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :

### Échange n° 4

- **Partie / niveau** : partie 1 niveau 1
- **Essai seul avant le prompt** : 0 min
- **Prompt envoyé** :a quoi sert metaviewport
- **Réponse retenue** : adapte la page en fonction de la taille de l'écran utilisé
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :ne pas oublier de mettre meta viewport car la page peut va suivre la taille de celui ci selon l'écran

### Échange n° 5

- **Partie / niveau** : partie 3 niveau 2
- **Essai seul avant le prompt** : 6 min
- **Prompt envoyé** :que veut dire cette phrase Barre responsive avec marque, 2 liens, bouton de repli sur mobile, lien de la page courante visible
- **Réponse retenue** : responsive adapté pour chaque type d'ecran, marque c'est le logo
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :barre responsive = barre flexible

### Échange n° 6

- **Partie / niveau** : partie 3 niveau 2
- **Essai seul avant le prompt** : 6 min
- **Prompt envoyé** :si j'ai deux type de navbar, comment je dit au code html pour un mobile je veut utiliser cela et pour desktop cela ?
- **Réponse retenue** : avoir 2 navbar, associer selon le css
- **Réponse rejetée ou modifiée** : ce réponse car on ne peut uiliser deux navbar, bootstrap gère déja cela
- **Vérification effectuée** :
- **Apprentissage** :navbar navbar-expand-lg  vérifie déjà cette utilisation mais pas besoin de deux navbar, si l'écran diminue l'affichage utilise la vesrion mobile par défaut

### Échange n° 7

- **Partie / niveau** : partie 5 niveau 2
- **Essai seul avant le prompt** : 9 min
- **Prompt envoyé** :comment transmettre des données sur html dans un autre page et comment les recevoir ?
- **Réponse retenue** : get et javasript / post et php / via localstorage
- **Réponse rejetée ou modifiée** :
- **Vérification effectuée** :
- **Apprentissage** :les données sont souvent envoyés via des post pour être plus pratique, necessitant un php

### Échange n° 8

- **Partie / niveau** : partie 6 niveau 3
- **Essai seul avant le prompt** : 0 min
- **Prompt envoyé** :comment savoir le theme actuel d'un fichier html, et est ce que les couleurs se basculent automatiquement?
- **Réponse retenue** : get et javasript / post et php / via localstorage
- **Réponse rejetée ou modifiée** : getAttribute("data-bs-theme")
- **Vérification effectuée** :
- **Apprentissage** :pas besoin de réécrire tout les couleurs des composant, bootstrap a déjà son thème et les coulurs se basculent automatiquement
---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A
- **Démarche suivie** : prendre le theme actuele de la page, changer ensuite avec son opposé, et de même dans le cas contraire, se base toujours du theme actuel
- **Résultat** (captures dans `journal/seance-01/captures/`) :
- **Limites constatées** : pour certains couleurs qui ne proviennent pas du boostrap, ou les couleurs qu'on veut personnaliser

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

> leurs rôles je peux dire que leurs comportements ne change pas, mais c'est une manière d'organiser le code et ne pas se perdre
header: limiter les en têtes
main:limiter le contenu principal
footer:limiter les piedns de pages
nav:limiter les pages de navigations

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> pou savoir quel champ est associé à celui ci, jsute en touchant le label, si jamais la page est désorganisé. id est surtout pour les contenus internes, label pour le champ

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> l'espacement entre les colonnes ne marche pas encore avant 500px, seuelemnt apres 900 que l'espacement entre les colonnes s'applique

**4. Différence entre `container` et `container-fluid`**

> container permet de décaler avec des marges, container-fluid commence du début gauche de la page.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> bootsrap passe avant car il se charge de l'affichage mais c'est après qu'on choisi les vrais personnalisation

**6. Intérêt et coût d'un framework CSS**

> intéret , c'est que les affichages sont nettes, faciles à utiliser pour facilter les affichages responsives, par contre difficulté de personnalisation

---

## 7. Bilan

- **Une notion maintenant claire** :structure des pages et utilisation de bootstrap déjà existant
- **Une notion encore floue** :javascript
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :
- **Part du travail assistée par l'IA** (estimation en %) :75%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | X |
| Formulaire HTML | ☐ | ☐ | X | ☐ |
| CSS (sélecteurs, boîte, priorité) | ☐ | X | ☐ | ☐ |
| Grille Bootstrap | ☐ | X | ☐ | ☐ |
| Tests responsive | ☐ | X | ☐ | ☐ |

---

## 8. Liste de contrôle avant rendu

- [ ] Pages validées sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-01/` du dépôt public
- [ ] Captures à 360, 768 et 1280 px dans `journal/seance-01/captures/`
- [ ] Sources placées dans `seance-01/`, commits poussés
- [ ] Tag `seance-01` créé et poussé
