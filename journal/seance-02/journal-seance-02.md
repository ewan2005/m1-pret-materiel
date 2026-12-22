# Journal de la séance 2 : PHP à l'ancienne et SQLite

| | |
|---|---|
| **Numéro ETU** |ETU003389|
| **Nom et prénom** |TSARAZAKA Ewan Judio|
| **Date** |22/12/2026|
| **Durée réelle** | |
| **Dépôt public** |https://github.com/ewan2005/m1-pret-materiel|
| **Chemin de ce journal** | `journal/seance-02/journal-seance-02.md` |
| **Dernier commit** | |
| **Système et version de PHP** |PHP 8.2.12|

---

## 1. Avant de commencer (3 min)

Auto-évaluation de départ : cochez le niveau perçu, de 1 (jamais fait) à 4 (je pourrais l'enseigner).

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☒ | ☐ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☐ | ☒ |
| Échappement et failles XSS | ☒ | ☐ | ☐ | ☐ |

---

## 2. Journal des étapes

| Heure | Partie | Actions réalisées | Difficulté rencontrée | Solution trouvée |
|---|---|---|---|---|
|17:55 | 1 |j'ai creer le script dans schema.sql,la connexion au base de donnee dans db.php et ensuite le script d'installation dans init.php |ce que je devais remplir dans le init.php et dans db.php il y avait quelque notion dans php que je ne savais pas encore|j'ai du me documenter|
|18:25 | 2 |j'ai modifier la page de liste.php pour afficher les donnees dans la base de donnee sqlite au lieu de donnee statique et aussi la pastille de couleur selon l'état |-|-|
|20:12 | 3 |Factorisation de code dans formulaire.php en suivant le cahier de charge donnee |-|-|
|20:55| 4 |mise a jours du code de detail.php pour la page afficher le veritable detail si on veut voir un detail d'un equipement et aussi modification de redirection de page a la page detail.php apres un formulaire de pret enregistrer|-|-|
|21:15 | 5 |AJout de fichier header et footer afin d'importer leur contenu dans chaque page donc pas besoin de mettre de header et footer dans les page mais juste importer ces fichier dans les pages |-|-|
|21:30 | 6 |J’ai testé l’injection SQL et la faille XSS, puis remis les protections.|J’ai eu du mal à comprendre pourquoi les protections sont différentes.|J’ai utilisé une requête préparée pour SQL et e() pour l’affichage HTML.|
|21:40| 7 |Étendre la recherche de la liste : désignation et état, combinables, requête préparée|-|-|

### Questions posées par le TP

**Partie 1 : quelle différence de comportement entre `php init.php` lancé une première fois et une seconde fois ? Quel rôle joue `PDO::ERRMODE_EXCEPTION` ? Pourquoi le fichier `.sqlite` n'est-il pas versionné ?**

> Réponse :le comportement entre php init.php lancé une première fois et une seconde fois c'est que La première fois, le script crée la base. La deuxième fois, il la recrée et efface les anciennes données. PDO::ERRMODE_EXCEPTION signale les erreurs. Le fichier .sqlite n’est pas versionné, car il est recréé par le script.

**Partie 2 : quelle différence entre `<?= ... ?>` et `<?php echo ... ?>` ? Pourquoi `(int)` devant `$eq['id']` ?**

> Réponse :La différence entre `<?= ... ?>` et `<?php echo ... ?>` c'est que <?= ... ?> est une façon plus courte d’écrire <?php echo ... ?> : les deux affichent une valeur.`(int)` devant `$eq['id']` car (int) convertit l’identifiant en nombre entier avant de l’ajouter au lien.

**Partie 3 : que se passe-t-il à l'actualisation (F5) après un enregistrement ? Le résultat serait-il le même sans redirection ?**

> Réponse :A l'actualisation (F5) après un enregistrement c'est que  la redirection vers liste.php évite de renvoyer le formulaire quand j’appuie sur F5.Sans redirection, le navigateur pourrait renvoyer le POST et enregistrer le prêt une deuxième fois.

**Partie 5 : combien de lignes étaient identiques entre vos pages avant la factorisation ? Quelle différence entre `include` et `require` ? Qu'y a-t-il de fragile dans le partage de variables entre fichiers ?**

> Réponse :j’avais environ 39 lignes répétées dans l’en-tête, la navigation et le pied de page. include affiche un avertissement si le fichier manque, puis continue; require arrête le script. Le partage de variables est fragile, car les fichiers inclus dépendent de variables définies ailleurs : si elles sont absentes ou mal nommées, la page peut afficher un résultat incorrect.

**Partie 6 : une requête préparée suffit-elle à elle seule à protéger l'application ? L'échappement HTML et la requête préparée sont-ils interchangeables ?**

> Réponse :Une requête préparée protège les valeurs utilisées dans une requête SQL contre l’injection. htmlspecialchars protège les valeurs affichées dans une page HTML contre l’exécution de code, comme une attaque XSS. Ces protections servent à des endroits différents et ne sont donc pas interchangeables.

---

## 3. Tests du formulaire (partie 3)

| Test | Résultat observé | Conforme au cahier des charges ? |
|---|---|---|
| Formulaire vide | Le navigateur demande de remplir les champs obligatoires; aucun prêt n'est enregistré. | Oui |
| E-mail invalide | Le navigateur refuse l'adresse invalide; aucun prêt n'est enregistré. | Oui |
| Retour antérieur à la sortie | Le formulaire affiche une erreur; aucun prêt n'est enregistré. | Oui |
| Prêt valide : prêt enregistré, état de l'équipement modifié | Le prêt est enregistré, l'équipement passe à l'état « Prêté » et la page affiche son détail. | Oui |
| Actualisation (F5) après enregistrement | La page de détail s'actualise sans enregistrer un deuxième prêt. | Oui |
| Équipement déjà prêté, valeur du champ modifiée dans les outils de développement | Le serveur refuse le prêt car l'équipement n'est pas disponible; aucun prêt n'est ajouté. | Oui |

---

## 4. Expériences de sécurité (partie 6)

### Expérience A : injection SQL

- **Requête avec concaténation** (copiez la ligne de code) : `SELECT * FROM equipements WHERE designation = '$q' ORDER BY reference`
- **Recherche normale** (valeur saisie et résultat) : `Caméra` — l'équipement Caméra s'affiche.
- **Recherche `' OR '1'='1`** : requête obtenue, résultat affiché, explication : `SELECT * FROM equipements WHERE designation = '' OR '1'='1' ORDER BY reference`. La condition `'1'='1'` est toujours vraie, donc tous les équipements s'affichent.
- **Correction appliquée** (copiez la ligne de code) : `$requete = $pdo->prepare($sql); $requete->execute($parametres);`
- **Résultat après correction** : la saisie est traitée comme une valeur de recherche et non comme du SQL; aucune injection ne se produit.

### Expérience B : faille XSS

- **Ligne de code sans échappement** : `<?= $pret['emprunteur'] ?>`
- **Valeur enregistrée** : `<script>alert('XSS')</script>`
- **Comportement observé dans la page** : le navigateur exécute le script et affiche une alerte « XSS ».
- **Explication** : sans échappement, le navigateur interprète le texte saisi comme du code HTML/JavaScript.
- **Correction appliquée et résultat** : `<?= e($pret['emprunteur']) ?>` — le contenu est affiché comme du texte et le script ne s'exécute plus.

---

## 5. Journal IA

Un bloc par échange. Si aucune IA n'est utilisée, écrivez « aucun usage » et passez à la section suivante.

### Échange n° 1

- **Partie / niveau** : 3/2
- **Essai seul avant le prompt** (durée, résultat) : J’ai commencé le formulaire, mais je bloquais sur la validation et l’enregistrement sécurisé.
- **Prompt envoyé** : d'apres ce cahier de charge dis moi les etape a faire pour bien respecter les consigne du cahier de charge.
- **Réponse retenue** (résumé) : Les étapes pour valider les champs, vérifier la disponibilité, enregistrer avec une transaction et rediriger après le prêt.
- **Réponse rejetée ou modifiée**, avec la raison : J’ai demandé des exemples de code plus directs pour mieux les intégrer moi-même.
- **Vérification effectuée** (documentation PHP, test dans le navigateur, relecture du code) : J’ai vérifié la syntaxe PHP avec `php -l`; les tests du formulaire restent à confirmer dans le navigateur.
- **Apprentissage** (une phrase, avec vos mots) : Il faut vérifier les données côté serveur avant d’enregistrer un prêt.

### Échange n° 2

- **Partie / niveau** : 6/2
- **Essai seul avant le prompt** : J’avais lu les consignes, mais je ne comprenais pas bien la différence entre les deux protections.
- **Prompt envoyé** : Explique-moi comment tester l’injection SQL et la faille XSS localement, puis comment les corriger.
- **Réponse retenue** : J’ai testé une recherche vulnérable puis une requête préparée, et l’affichage d’un nom avec puis sans `e()`.
- **Réponse rejetée ou modifiée** : Pour le test XSS, j’ai utilisé `<script>alert('XSS')</script>`, car `alert('XSS')` seul ne déclenche pas d’alerte.
- **Vérification effectuée** : J’ai fait les essais en local et remis les protections après les tests.
- **Apprentissage** : La requête préparée protège les requêtes SQL; `e()` protège l’affichage HTML.


---

## 6. Erreurs et corrections

Message d'erreur PHP ou SQL copié exactement, avec le fichier et la ligne indiqués.

| Message d'erreur exact | Cause trouvée | Correction | Comment l'éviter |
|---|---|---|---|
| | | | |

---

## 7. Défi de niveau 3 (si réalisé)

- **Défi choisi** (A, B, C ou D) : B
- **Démarche suivie** : J’ai ajouté les filtres GET pour la désignation et l’état, puis préparé la requête pour combiner les critères remplis.
- **Résultat** (captures dans `journal/seance-02/captures/`) : La liste peut être filtrée par désignation, par état ou par les deux. Ajouter une capture du résultat dans le dossier indiqué.
- **Limites constatées** : La recherche par état accepte seulement les trois états prévus; sans filtre, tous les équipements s’affichent.

---

## 8. Auto-évaluation finale (sans IA, de mémoire)

**1. Différence entre GET et POST, avec un usage de chacun dans l'application**

> GET transmet des paramètres dans l’URL et convient à la recherche ou au filtrage de la liste des équipements. POST envoie les données dans le corps de la requête et convient à l’envoi du formulaire de prêt.

**2. Pourquoi une requête préparée plutôt qu'une concaténation ?**

> Une requête préparée sépare la commande SQL des valeurs saisies. Cela évite qu’une saisie soit interprétée comme du SQL et protège contre l’injection SQL.

**3. Rôle de `htmlspecialchars`, et faille évitée**

> `htmlspecialchars` transforme les caractères spéciaux en entités HTML avant l’affichage. Le navigateur affiche alors la saisie comme du texte au lieu de l’interpréter comme du code, ce qui évite notamment les failles XSS.

**4. Pourquoi rediriger après un POST réussi ?**

> La redirection évite que l’actualisation de la page renvoie le formulaire et enregistre une deuxième fois le prêt. C’est le principe « POST puis redirection puis GET ».

**5. Différence entre `include` et `require`**

> Si le fichier inclus est introuvable, `include` émet un avertissement et le script continue; `require` provoque une erreur fatale et arrête le script. On utilise donc `require` pour un fichier indispensable, comme la connexion à la base de données.

**6. Deux défauts de l'organisation actuelle du code (une page, un fichier)**

> Le code SQL, le traitement des formulaires et l’affichage sont mélangés dans les mêmes fichiers, ce qui complique les tests et les modifications. De plus, certaines parties communes ou logiques risquent d’être répétées entre les pages, ce qui rend la maintenance plus difficile.

---

## 9. Bilan

- **Une notion maintenant claire** : Les filtres GET peuvent être combinés dans une requête préparée pour rechercher les équipements selon plusieurs critères.
- **Une notion encore floue** : Le rôle de la transaction et de `rowCount()` dans la vérification de la disponibilité avant l'enregistrement d'un prêt.
- **Une ligne de code que je ne saurais pas expliquer** (fichier, ligne) : `seance-02/liste.php`, ligne 25 : `implode(' AND ', $conditions)` assemble les critères de recherche actifs.
- **Part du travail assistée par l'IA** (estimation en %) : Environ 50 %
- **Trois répétitions ou défauts repérés dans mon code actuel** (pour la séance 3) :
- **Question à poser en début de séance 3** :

### Niveau perçu après la séance

| Compétence | 1 | 2 | 3 | 4 |
|---|---|---|---|---|
| Écrire du SQL (CREATE, INSERT, SELECT) | ☐ | ☐ | ☐ | ☒ |
| Connexion et requêtes avec PDO | ☐ | ☐ | ☒ | ☐ |
| Requêtes préparées | ☐ | ☐ | ☒ | ☐ |
| Traitement d'un formulaire POST | ☐ | ☐ | ☒ | ☐ |
| Échappement et failles XSS | ☐ | ☐ | ☒ | ☐ |

---

## 10. Liste de contrôle avant rendu

- [ ] `php init.php` recrée la base sans erreur
- [ ] Numéro ETU renseigné en tête de journal
- [ ] Journal placé dans `journal/seance-02/` du dépôt public
- [ ] Captures dans `journal/seance-02/captures/`
- [ ] Sources placées dans `seance-02/`, fichier `.sqlite` non versionné, commits poussés
- [ ] Tag `seance-02` créé et poussé
