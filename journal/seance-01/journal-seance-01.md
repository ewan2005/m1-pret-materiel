# Journal de la séance 1 : HTML, CSS et Bootstrap

| | |
|---|---|
| **Numéro ETU** |ETU003389|
| **Nom et prénom** |TSARAZAKA Ewan Judio |
| **Date** |21/12/2026 |
| **Durée réelle** | |
| **Dépôt public** |https://github.com/ewan2005/m1-pret-materiel |
| **Chemin de ce journal** | `journal/seance-01/journal-seance-01.md` |
| **Dernier commit** | |

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☒ | ☐ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☒ | ☐ | ☐ |
| Grille Bootstrap | ☐ | ☒ | ☐ | ☐ |
| Tests responsive | ☐ | ☐ | ☒ | ☐ |

---

## 2. Journal des étapes

Une ligne par étape, remplie pendant le travail.

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|18:17 | 1 |j'ai commencer par completer les partie a completer dans l'exemple de page de liste et ensuite j'ai ajouter 3 ligne d'equipent dans la liste |-|-|
|18:40 | 2 |j'ai pris les contenu de la page liste.html et j'ai remplacer le contenu dans la balise main par l'exemple donner ensuite j'ai completer les parties a completer |-|-|
|19:15 | 3 |j'ai ajouter les dans les balises les class css de bootstrap et bien suivi le cahier de charge donnee |je savais peu de notion de l'usage de bootstrap je ne savais pas certains class utiliser|je me suis d'abord documenter avant de proceder a l'usage de bootstrap dans la page de formulaire et liste |
|19:55 | 4 |j'ai capturer les pages en format 360px,768px et 1280px |-|-|
|20:10 | 5 |j'ai creer une page detail.html a partir d'une maquette qui est donner |-|-|
|20:40 | 6 |j'ai redéfinis la couleur primaire de Bootstrap dans style.css|-|-|

### Questions posées par le TP

**Partie 1 : à quoi sert `meta viewport` ? Pourquoi séparer `thead` et `tbody` ?**

> Réponse :meta viewport indique au navigateur comment afficher la page sur les ecrans mobiles ou tablettes.On separe thread et tbody car ces balises separe clairement l'en-tete du contenu.

**Partie 2 : quelle différence entre `id` et `name` ? Laquelle servira à PHP ?**

> Réponse :La difference entre id et name : id elle sert identifier un element de maniere unique dans la page et name elle definit le nom de la donnee envoyee dans le formulaire. Ce qui servira a php sera name.

**Partie 4 : à quelle largeur la navigation se replie-t-elle ? Quelle classe commande ce seuil ?**

> Réponse :La navigation se replie sous 768 px.La classe navbar-expand-md commande ce seuil.

---

## 3. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 1 / 1
- **Essai seul avant le prompt** : J’ai essayé de compléter les emplacements de liste.html sans aide, pendant environ 15 minutes.
- **Prompt envoyé** :À quoi sert meta charset?
- **Réponse retenue** :J’ai retenu que meta charset=UTF-8 affiche correctement les caractères français.
- **Réponse rejetée ou modifiée** :Aucune réponse majeure n’a été rejetée
- **Vérification effectuée** : j'aitester sur un validateur et lancer la page dans un navigateur pour voir
- **Apprentissage** :’ai compris que UTF-8 permet d’afficher correctement les accents français

### Échange n° 2

- **Partie / niveau** :3/3
- **Essai seul avant le prompt** :J’ai essayé d’utiliser les classes Bootstrap dans la navigation et le tableau, avec difficulté.
- **Prompt envoyé** :Comment appliquer les classes Bootstrap pour la navigation, le tableau et le formulaire ?
- **Réponse retenue** :J’ai utilisé container, navbar, navbar-expand-md, table-striped, table-hover, form-control et les classes des dates.
- **Réponse rejetée ou modifiée** :j'ai verifier les classes utiliser et ajuster ensuite
- **Vérification effectuée** :J’ai testé les pages dans le navigateur à plusieurs tailles d’écran : environ 360, 768 et 1280 px.
- **Apprentissage** :J’ai appris que les classes Bootstrap permettent de modifier rapidement la présentation sans écrire beaucoup de CSS personnalisé.


---

## 4. Erreurs et corrections

| Symptôme ou message | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 5. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : A,Redéfinir la couleur primaire de Bootstrap dans style.css
- **Démarche suivie** :ajout de couleur primaire a utiliser dans style.css au lieu d'utiliser celle de bootstrap
- **Résultat** (captures dans `journal/seance-01/captures/`) :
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

> <header> : représente l’en-tête de la page. 
  <nav> : contient les liens de navigation. 
  <main> : contient le contenu principal unique. 
  <footer> : représente le pied de page.

**2. Pourquoi associer `label` et champ avec `for` et `id` ?**

> for doit contenir l’identifiant du champ placé dans id. Cette association permet de cliquer sur le texte du label pour sélectionner ou placer le curseur dans le champ.

**3. Effet de `col-md-6` à 500 px, puis à 900 px**

> À 500 px, l’écran est inférieur au point d’arrêt md fixé à 768 px. Les éléments prennent donc leur largeur normale, généralement la largeur complète. À 900 px, l’écran dépasse 768 px : chaque élément utilisant col-md-6 occupe 6 colonnes sur 12, soit environ la moitié de la largeur.

**4. Différence entre `container` et `container-fluid`**

> -container: centre le contenu et impose une largeur maximale selon la taille de l’écran. 
-container-fluid: occupe toute la largeur disponible, sans largeur maximale.

**5. Priorité entre `style.css` et Bootstrap pour une même propriété**

> Le fichier CSS chargé en dernier a généralement priorité sur Bootstrap, à condition que les deux règles aient une priorité CSS équivalente. Ainsi, style.css doit être placé après la feuille Bootstrap dans <head>.

**6. Intérêt et coût d'un framework CSS**

>Un framework comme Bootstrap permet de créer rapidement une interface responsive grâce à des composants et classes prêts à l’emploi. Son coût est l’apprentissage de ses conventions, la dépendance à sa structure et parfois l’écrasement ou la personnalisation de ses styles.

---

## 7. Bilan

- **Une notion maintenant claire** :l’utilité des balises sémantiques HTML, les attributs id et name.
- **Une notion encore floue** :l’application exacte des variables CSS avec les composants Bootstrap.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) :  dans formulaire.html, data-bs-toggle="collapse"
- **Part du travail assistée par l'IA** (estimation en %) :50%
- **Question à poser en début de séance 2** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Structure d'une page HTML | ☐ | ☐ | ☐ | ☒ |
| Formulaire HTML | ☐ | ☐ | ☐ | ☒ |
| CSS (sélecteurs, boîte, priorité) | ☐ | ☐ | ☒ | ☐ |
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
