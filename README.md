# GeEvent Info

## Raccourcis

- **[Ennoncé](https://cours.univ-reims.fr/pluginfile.php/153357/mod_resource/content/6/SAE25-26Sujet.pdf)**

- **[Consignes](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html)**

- **[Commits logs](https://iut-info.univ-reims.fr/gitlab/buff0030/sae-si-geevent/-/commits/dev)**

- **[Répartition des taches](https://planner.cloud.microsoft/webui/plan/Tvky_9yKJkmCsQMkt96cRpYAGi7r/view/board?tid=95f889ab-c4c6-4cd0-8aab-0944d5545450)**

## Énnoncé

**<https://cours.univ-reims.fr/pluginfile.php/153357/mod_resource/content/6/SAE25-26Sujet.pdf>**

Ge’Event
Ge’Event est une application web de gestion des événements de l’association Sacrée Tech.
L’application doit permettre notamment :

- de mettre en ligne les événements à venir,
- de gérer les inscriptions des participants,
- de faciliter la communication avec la communauté.

Sacrée Tech est une association de fait qui anime la communauté tech rémoise à travers des
événements réguliers. Ces événements prennent deux formes :

- Les “Apéros” : rencontres informelles organisées dans des bars pour permettre aux mem-
bres d’échanger dans un cadre convivial.
- Les “Meetups” : événements plus structurés, organisés dans des entreprises ou écoles
rémoises, incluant des conférences suivies d’un moment de networking.

Actuellement, l’association utilise la plateforme meetup.com pour gérer la publicationdes
événements et les inscriptions.
Il existe deux types d’utilisateurs : les utilisateurs classiques (participants), et les membres
de l’équipe d’organisation.
Les membres de l’équipe ont accès à une interface d’administration leur permettant :

- de créer, modifier ou supprimer des événements,
- de créer, modifier ou supprimer des sponsors,
- de gérer les utilisateurs,
- de modifier les contenus de la partie publique,
- de communiquer auprès de l’ensemble des membres de l’association

## Consignes

**<https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html>**

```markdown
# SAÉ 3.01 - Développement d’une application

Navigation

1. [Accueil](https://iut-info.univ-reims.fr/users/cutrona/intranet/index.html)
2. [Programmation Web S3](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/index.html)
3. [Apprentissages critiques](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#apprentissages-critiques)
4. [Introduction](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#introduction)
5. [Versionnage du projet](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#versionnage-du-projet)
6. [Mise en place du projet](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#mise-en-place-du-projet)
7. [Base de données](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees)
    1. [Introduction](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-introduction)
    2. [Comment rendre `Doctrine` compatible avec un MCD](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd)
        1. [Entité](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd-entite)
        2. [Association « `n,m` » porteuse d'attributs](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd-association-n-m-porteuse-d-attributs)
        3. [Héritage](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd-heritage)
        4. [Lien identifiant](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd-lien-identifiant)
    3. [Conclusion](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-conclusion)
8. [Réalisations demandées et progression suggérée](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree)
    1. [Méthode de travail : agile](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-methode-de-travail-agile)
    2. [Contraintes de réalisation](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-contraintes-de-realisation)
    3. [Réalisations demandées](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-realisations-demandees)
    4. [Échéances](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-echeances)
    5. [Évaluation](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-evaluation)

## Apprentissages critiques [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#apprentissages-critiques "Lien vers ce paragraphe")

- Élaborer et implémenter les spécifications fonctionnelles et non fonctionnelles à partir des exigences
- Appliquer des principes d’accessibilité et d’ergonomie
- Adopter de bonnes pratiques de conception et de programmation
- Choisir des structures de données complexes adaptées au problème
- Concevoir et développer des applications communicantes
- Utiliser des serveurs et des services réseaux virtualisés
- Organiser la restitution de données à travers la programmation et la visualisation
- Manipuler des données hétérogènes
- Formaliser les besoins du client et de l'utilisateur
- Identifier les critères de faisabilité d’un projet informatique
- Définir et mettre en œuvre une démarche de suivi de projet
- Appliquer une démarche pour intégrer une équipe informatique au sein d’une organisation
- Mobiliser les compétences interpersonnelles pour travailler dans une équipe informatique
- Rendre compte de son activité professionnelle

## Introduction [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#introduction "Lien vers ce paragraphe")

Cette SAÉ demande, après avoir collecté et formalisé les besoins d'un client, de développer une application de qualité répondant à ces besoins. L'application devra s'appuyer sur une base de données et sur un serveur. Le volume de travail par étudiant est fixé à 125 heures en dehors des séances de TP/TD.

Vous avez réalisé, en vous appuyant sur la ressource « R3.10 - Management des systèmes d'information », un cahier des charges et tous les documents d'analyse nécessaires à la réalisation concrète du projet que vous avez choisi. Nous estimons que cette partie représente environ 45 heures de travail personnel hors TP/TD.

La présente partie de la SAÉ vous donne la méthodologie de travail à respecter et les grandes étapes à réaliser. La réalisation de l'application s'appuie sur la ressource « R3.04 - Qualité de développement » et c'est donc votre intervenant de TP qui sera votre référent. Vous devriez y consacrer environ 80 heures de travail personnel, soit 10 heures par étudiant et par semaine.

## Versionnage du projet [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#versionnage-du-projet "Lien vers ce paragraphe")

Vous travaillerez en équipe de 4 à 5. L'un des membres aura la charge de créer le dépôt `GitLab` qui sera nommé « `sae3-01` ». La [collaboration entre les membres du groupe suivra les mêmes règles que celles présentées dans le TP « Collaboration avec Gitlab »](https://iut-info.univ-reims.fr/users/nourrit/restricted/cours/git/tp03.html) :

- Un fichier « `README.md` » présentera le nom, prénom et login des membres du groupe ainsi que les grandes lignes du projet et de sa mise en place
- La branche principale sera protégée, aucun `commit` direct ne sera autorisé
- Vos productions seront faites sous forme de branches qui seront soumises à la revue de code de vos partenaires et fusionnées lorsqu'elles sont considérées admissibles

  Information

  Veillez à [rebaser votre branche](https://git-scm.com/book/fr/v2/Les-branches-avec-Git-Rebaser-Rebasing) avant de la soumettre à la fusion (« merge request ») afin de limiter les conflits.

- L'équilibre entre les contributions des membres du groupe sera considéré

  Remarque importante

  La note de chacun des partenaires sera proportionnelle à la quantité et la qualité de ses contributions.

- Chaque `commit` sera le plus ciblé possible

  Remarque importante

  Tout `commit` qui ne respecte pas les règles, car il apporte trop de fichiers et/ou trop de nouveautés en une seule fois, sera sanctionné.

  En dehors de la mise en place du projet et de l'ajout des classes fournies, un `commit` doit introduire en une fois un seul des éléments suivants :
  - Une installation de bundle
  - Une modification de configuration
  - Une entité
  - Un jeu d'essai (« fixtures », forge)
  - Un jeu de tests
  - La création d'un contrôleur et de la vue associée
  - Une fonctionnalités particulière
  - …

  L'[interface de gestion de versions `PhpStorm`](https://www.jetbrains.com/help/phpstorm/commit-and-push-changes.html) propose d'[effectuer un `commit` sur une partie des fichiers modifiés](https://www.jetbrains.com/help/phpstorm/commit-and-push-changes.html#partial_commit). Utilisez cette fonctionnalité pour structurer vos `commits`.

- Chaque message de `commit` sera clair et explicite
- Vous veillerez à ce que vos nom et prénom réels et mail universitaire [soient configurés dans `git`](https://iut-info.univ-reims.fr/users/nourrit/restricted/cours/git/tp01.html#configuration) de façon identique à l'IUT et sur votre ordinateur personnel

## Mise en place du projet [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#mise-en-place-du-projet "Lien vers ce paragraphe")

Tout [comme en TP](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/symfony-contacts/index.html), vous utiliserez `Symfony` pour réaliser votre projet.

Vous documenterez systématiquement les fonctionnalités, programmes, scripts `Composer` ou autres fichiers de configuration dans le fichier « `README.md` ».

## Base de données [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees "Lien vers ce paragraphe")

Votre application va interagir avec une base de données `MySQL`. Cette base de données sera gérée automatiquement par `Doctrine`. Pour cela, vous devez transposer votre MCD en entités et relations `Doctrine`. Cette étape va demander [quelques adaptations de votre MCD qui ont été décrites par Mme Prévost](https://iut-info.univ-reims.fr/users/prevost/restricted/AnalyseMerise/Methodologie/fichesMerise.php#Merise_MCD_Doctriniser) et qui sont reprises ci-après.

### Introduction [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-introduction "Lien vers ce paragraphe")

Après la conception d'un MCD (Modèle Conceptuel de Données), plusieurs solutions pour générer la structure de la BD s'offrent à nous. Nous pouvons utiliser la solution classique de la génération du script SQL à exécuter sur le SGBD choisi. Cependant, depuis quelques années, une nouvelle option est née : l'utilisation d'un _ORM (« Object Relational Mapper »)_, comme [Doctrine](https://www.doctrine-project.org/projects/orm.html). Toutefois l'emploi d'un mapper peut impliquer de devoir s'écarter des règles et des normes d'une bonne modélisation et d'altérer le MCD. En effet, L'ORM ne permet pas de transposer immédiatement l'ensemble des possibilités offertes dans les MCD et quelques modifications s'imposent, pour adapter le MCD à la gestion et la compréhension de certains types d'associations du « mapper ».

La suite de ce document se concentre uniquement sur l'utilisation de l'ORM `Doctrine`.

`Doctrine` est un ORM très utilisé lors de développement de site web en `PHP`. L'un de ses intérêts est son intégration dans `Symfony` qui propose un générateur d'entités (via le « `[MarkerBundle](https://symfony.com/doc/5.4/Doctrine.html#creating-an-entity-class)` »), qui comme son nom l'indique permet de générer simplement une classe en `PHP` représentant une entité (niveau conceptuel) et liée à une table (niveau physique dans la BD). En complément, pour éviter de devoir créer les relations à la main et éviter une écriture d'instructions trop complexe, le MCD a besoin d'être simplifié. Ainsi, tout type influençant les clefs primaires lors de leur traduction en MLD doit être simplifié, cela comprend les héritages, les associations « n,m » avec attributs et les liens identifiants. Nous allons donc étudier comment _adapter un MCD pour le rendre compatible avec `Doctrine`_.

### Comment rendre `Doctrine` compatible avec un MCD [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd "Lien vers ce paragraphe")

#### Entité [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd-entite "Lien vers ce paragraphe")

`Doctrine` est conçu pour gérer la persistance d'entités. Les entités sont des objets `PHP` qui peuvent être identifiés de manière unique par un identifiant (ou une clef primaire dans la table correspondante). Dans le cas d'utilisation courant du « `[MakerBundle](https://symfony.com/doc/5.4/Doctrine.html#creating-an-entity-class)` » pour générer les entités, leur identifiant est construit automatiquement et s'appelle « `id` ».

Étudions, à présent, un à un les types de relations à adapter.

#### Association « `n,m` » porteuse d'attributs [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd-association-n-m-porteuse-d-attributs "Lien vers ce paragraphe")

Toute association n,m porteuse d'attributs devra être transformée en entité, dans laquelle un identifiant interne sera ajouté. Les attributs portés se retrouveront alors dans la nouvelle entité. Les pattes d'association seront transformées en association de type « `1,n` » avec le « `1` » du côté de l'association devenue entité. Ces propos sont illustrés avec le MCD de la [figure 1](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figAssoNM) et de sa version adaptée à `Doctrine` en [figure 2](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figAssoNM_Doctrine).

![Association n,m avec un attribut entre deux entités A et B. L'association nommée Asso_AB porte l'attribut att.](SA%C3%89%203.01%20-%20D%C3%A9veloppement%20d%E2%80%99une%20application_fichiers/AssoNM.png)

MCD avec une association « `n,m` » porteuse d'attributs.

![MCD avec 3 entités. A, B et Asso_AB. L'entité Asso_AB est identifiée par id et décrit par att. Elle est reliée à A avec une association de type 1,n (1 coté Asso_AB). Elle est aussi reliée à B avec une association de type 1,n (1 coté Asso_AB).](SA%C3%89%203.01%20-%20D%C3%A9veloppement%20d%E2%80%99une%20application_fichiers/AssoNM_doctrine.png)

MCD de la [figure 1](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figAssoNM) adapté à `Doctrine`.

#### Héritage [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd-heritage "Lien vers ce paragraphe")

Dans le cas d'un héritage, des 4 types de passage en MLD existants, seuls 2 sont compatibles : génération uniquement des entités filles et génération uniquement de l'entité parente. Comme à l'accoutumée, le choix entre ces 2 types se doit d'être guidé par le contexte de votre modélisation/application et des traitements que vous devrez réaliser.

- Dans le cas de la traduction _« génération uniquement des entités filles »_, n'oubliez pas de gérer correctement les relations en lien avec le parent.
- Dans le cas de la traduction _« génération uniquement de l'entité parente »_, n'oubliez pas de gérer correctement les relations en lien avec les filles, sans omettre l'évolution des cardinalités minimum et les contraintes null/notNull des attributs.

Par exemple, si la [figure 3](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figHeritage1) représente MCD original alors la version adaptée par la traduction « génération uniquement de l'entité parente » donnerait le MCD de la [figure 4](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figHeritageParent), tandis que la version modifiée par la traduction « génération uniquement des entités filles » donnerait le MCD de la [figure 5](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figHeritageFille).

![Héritage entre 3 entités. A le parent, B et C les filles. A a pour identifiant id et est décrit avec attA. B et C sont décrits respectivement avec les attributs attB et attC.](SA%C3%89%203.01%20-%20D%C3%A9veloppement%20d%E2%80%99une%20application_fichiers/HeritageABC.png)

MCD avec un Héritage.

![Héritage entre 3 entités. A le parent, B et C les filles. A a pour identifiant id et est décrit avec attA. B et C sont décrits respectivement avec les attributs attB et attC.](SA%C3%89%203.01%20-%20D%C3%A9veloppement%20d%E2%80%99une%20application_fichiers/HeritageABC_Hparent.png)

MCD adapté à `Doctrine` de la [figure 3](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figHeritage1) avec génération uniquement de l'entité parente.

![Héritage entre 3 entités. A le parent, B et C les filles. A a pour identifiant id et est décrit avec attA. B et C sont décrits respectivement avec les attributs attB et attC.](SA%C3%89%203.01%20-%20D%C3%A9veloppement%20d%E2%80%99une%20application_fichiers/HeritageABC_Hfilles.png)

MCD adapté à `Doctrine` de la [figure 3](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figHeritage1) avec génération uniquement des entités filles.

Puisqu'il est assez probable de rencontrer de l'héritage dans la gestion des utilisateurs, une [preuve de concept liant héritage d'utilisateurs et authentification vous est proposée sous forme d'un dépôt `GitLab`](https://iut-info.univ-reims.fr/gitlab/cutron01/doctrine-inheritance). Vous trouverez tous les détails dans la [documentation de `Doctrine` dédiée à l'héritage](https://www.doctrine-project.org/projects/doctrine-orm/en/3.5/reference/inheritance-mapping.html).

#### Lien identifiant [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-comment-rendre-doctrine-compatible-avec-un-mcd-lien-identifiant "Lien vers ce paragraphe")

Dans le cas d'un lien identifiant, l'entité dépendante recevra un identifiant interne, tandis que les attributs qui étaient des identifiants explicites deviennent de simples attributs. L'association LI devient alors une simple relation de type « `1,n` ». Ces propos sont illustrés avec l'évolution de _idB_ et de l'association _LI_ dans l'exemple de la [figure 6](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figAssoLI) et de son MCD adapté à `Doctrine` en [figure 7](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figAssoLI_Doctrine). De plus, un index unique devra être créé sur la clef primaire de l'entité dépendante avant adaptation, dans notre exemple « `(idA, idB)` ».

![Association LI entre deux entités A et B. B est dépendante de A. A contient idA comme identifiant et attA comme attribut. B contient idB comme identifiant explicite et attB comme attribut.](SA%C3%89%203.01%20-%20D%C3%A9veloppement%20d%E2%80%99une%20application_fichiers/AssoLI.png)

MCD avec une association LI.

![MCD avec 2 entités. A, B. L'entité B est identifiée par id et décrit par idB et attB. Elle est reliée à A avec une association de type 1,n (1 côté Asso_AB).](SA%C3%89%203.01%20-%20D%C3%A9veloppement%20d%E2%80%99une%20application_fichiers/AssoLI_doctrine.png)

MCD de la [figure 6](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#figAssoLI) adapté à `Doctrine`.

### Conclusion [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#base-de-donnees-conclusion "Lien vers ce paragraphe")

Même si la solution de facilité serait de générer dès le début un MCD compatible `Doctrine`, ce dernier ne respecterait pas les bonnes règles de conception et vous iriez à l'encontre de la philosophie d'une bonne conception à savoir : _Au niveau conceptuel, faire complètement abstraction de l'aspect technologique afin de pouvoir rester stable face à son évolution._ Aussi, transformer un MCD pour le rendre compatible avec `Doctrine` est bien une dénormalisation en soi et doit impérativement être réalisé après la conception d'un MCD respectant les règles de l'art.

## Réalisations demandées et progression suggérée [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree "Lien vers ce paragraphe")

Vous devez réaliser l'application décrite dans votre cahier des charges.

### Méthode de travail : agile [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-methode-de-travail-agile "Lien vers ce paragraphe")

Vous mettrez en pratique la méthode agile pour la gestion de votre projet. Vous effectuerez la planification dans `[Microsoft Planner](https://www.microsoft.com/fr-fr/microsoft-365/business/task-management-software)` avec une suggestion forte pour cette organisation :

- Un à deux sprints par semaine
- Une à deux réunions de sprint par semaine (une heure) pour définir les objectifs et éventuellement faire un bilan du sprint précédent
- Daily (une réunion par jour comme son nom l'indique) pendant laquelle chaque membre présente :
  - Travail effectué
  - Travail à faire
  - Problèmes rencontrés
- Proposition de découpage des états du Kanban :
  - « Backlog »
  - À faire
  - En cours
  - « Merge request »
  - Revue de code en cours
  - Fait

Afin de leur permettre de suivre votre avancement, vous ajouterez les enseignants de la SAÉ dans votre planification `Microsoft Planner` dès le début du projet.

### Contraintes de réalisation [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-contraintes-de-realisation "Lien vers ce paragraphe")

Vous devrez impérativement respecter les contraintes de réalisation suivantes :

- Votre application sera basée sur `Symfony` et respectera les bonnes pratiques vues en TP
- Vous utiliserez une base de données `MySQL`
- Votre projet comportera des données, factices ou non, sous formes de « fixtures »
- Les mises en forme `CSS` devront obligatoirement utiliser « `flexbox` », être pensées « mobile first » et faire usage des « media queries » pour proposer un affichage correct quelle que soit la largeur d'affichage
- Des tests permettront de vérifier a minima le bon fonctionnement de certaines parties de l'application

### Réalisations demandées [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-realisations-demandees "Lien vers ce paragraphe")

Les tâches proposées ci-dessous sont globalement triées par ordre chronologique de réalisation. Il est cependant tout à fait possible de mener un grand nombre d'entre elles en parallèle. Une bonne répartition des tâches vous permettra d'avancer rapidement sans engendrer de conflits dans l'édition des fichiers.

- Finalisation du MCD
- Adaptation du MCD pour pouvoir utiliser `Doctrine` facilement
- Création des entités avec le « `MakerBundle` »

  Information

  La construction des entités engendre possiblement des incohérences de versions de la base de données si elle est réalisée par plusieurs personnes. Utilisez méticuleusement les migrations pour éviter ces problèmes en faisant en sorte que la base de données soit toujours à jour.

- Construction de « fixtures » permettant le remplissage initial de la base de données
- Création du modèle de page (« template ») général de l'application
- Création de la feuille de style générale de l'application
- Création des modèles des pages spécifiques
- Mise en œuvre des fonctionnalités du cahier des charges
- Mise en place du « back-office »
- Mise en place de tests vérifiant sommairement certaines fonctionnalités
- Mise en production de l'application sur un [serveur Web/BD configuré par vos soins](https://iut-info.univ-reims.fr/users/cutrona/intranet/installation-configuration/ubuntu-opennebula/index.html)

### Échéances [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-echeances "Lien vers ce paragraphe")

La précédente liste de réalisations constitue presque les livrables successifs. L'échéance principale est la soutenance du projet.

- Point hebdomadaire avec votre intervenant de « R3.04 - Qualité de développement » lors de la séance de TP
- Semaine numéro 2 : soutenance des projets par groupe de TD

### Évaluation [¶](https://iut-info.univ-reims.fr/users/cutrona/intranet/but/s3/sae3-01/index.html#realisations-demandees-et-progression-suggeree-evaluation "Lien vers ce paragraphe")

La réalisation générale conduira à une note qui sera évidemment individualisée en fonction des contributions de chacun. La qualité du travail et le respect des consignes de réalisation sont tout aussi importants que la réalisation en elle-même.

Information

Pour vous évaluer, nous devons cloner votre dépôt `GitLab`, installer les dépendances, créer la base de données, charger les « fixtures » puis lancer les tests et démarrer le serveur Web. Veillez donc à ce que votre dépôt soit accessible et que les instructions pour installer et lancer votre application soient claires et précises. De plus, nous devons savoir ce que propose votre application. Ainsi, sans un minimum d'instructions sur les fonctionnalités présentes, sur les identifiants de connexion, sur les jeux de données disponibles et les procédures à réaliser, nous ne pourrons pas évaluer votre travail. _Toutes ces informations doivent figurer clairement dans le fichier « `README.md` »_.

Testez la mise en route de votre application : clonez votre dépôt dans un répertoire vide, installez les dépendances, créez la base de données, chargez les « fixtures » puis lancez les tests et démarrez le serveur Web. Si tout fonctionne, vous avez de grandes chances d'être évalué dans de bonnes conditions.

Dernière modification le 20/11/2025 - 10:34:54
```

## Commit logs (dev branch) (19/12/2025-12:08)

**<https://iut-info.univ-reims.fr/gitlab/buff0030/sae-si-geevent/-/commits/dev>**

```text
un petit coup  de php csfixer
correction base.html.ywig dans le lien vers la page des events avec un affichage de carte
amélioration récupération query string dans app_events a l'aide de MapQueryParameter
Ajout barre de recherche dans base.html.twig
Modification betterFindAll dans EventsRepository
Fix conflicts
Finalisation cgu
Ajout header cgu
Ajout boutton inscription dans base.html.twig et modification dans cgu.html.twig
lien cgu dans footer
Ajout page cgu et route /cgu
Added README.md
lien cgu dans footer
Ajout page cgu et route /cgu
utilisation de la méthode dans EventsController et events/index.html.twig
Ajout méthode betterFindAll a l'aide d'un querybuilder
Faute orthographe index.html.twig
Desormais seul les personnes ayany un email vérifié peuvent rejoindre un event
Modification message de confirmation de vérification de l'adresse mail
Fix bugs état de verification email qui n'étais pas a jour après l'avoir supposément vérifié
Modification dans le UserFactory vis a vis des emails vérifié et message poussant l'utilisateur a cliquer sur le lien du mail a été ajouté si il n'as pas vérifié son email
Supression import dans AppAuthenticator
a
Finalisation de la fonctionnalité d'envoi de mails de vérification
Ajout structure html dans email.html.twig et modification de UserFactory et UserFixture
Mechanisme de vérification de mail fonctionnel
Envoi d'un mail lorsqu'une peresonne va dans la page d'acceuil. Et ça marche plutot bieen !
Ajout d'un model de dsn dans le .env
Création de l'interface de création de compte et changements dans EventsFactiry et UserFactory
Changement dans a créationd e routes easyAdmin
Lors de la création d'un event. les organisateurs peuvent mettre en forme le text a l'aide de balises html. Ils seront rendu dans templates/events/show.html.twig et non dans templates/events/index.html.twig
Supreesison du conetenu de assets/styles/app.css, Tentative d'affichage avec easyAdmin. Création d'une route (/sponsors/id/logo) permettant de récupérer le logo d'un sponsor. Modification de templatees afin qu'ils s'adaptent au changement de Sponsorset création de templates/sponsors/index.html.twig
Création du DashBoardController EasyAdmin et changment dans base.html.twig
Supression de l'entité Participation au profit d'une assosiation ManyToMany entre Event et User ce qui est mieux. Et modification des entités User, Event et du factory EventsFactory afin d'adapter lees changements du a la supression de Participation. Plus Modification mineeurs dans events/catre.html.twig, index.html.twig, show.html.twig afin que tout remarche
Ajout du bundle easyadmin dans le composer.json. Supression de tout ce qui est en rapport avec AdminController afin d'utiliser EeasyAdmin a l'avenir. Plus modification de templatees/events/show.html.twig et carte.html.twig afin de régleer des problèmes de mise en page
Affichage des evenements, avec carte leaflet, possibilite de rejoindre et quitter des evenements avant qu'ils ne ferment. Modification du EventFactory afin qu'il utilise l'api de OpenStreetMap afin de transformet des coordonées en adresse. Modification du basee.html.twig afin d'afficher un menu d'option qui s'adapte ene fonction du role de l'utilisateur et ajout des carte.html.twig qui affiche une carte montrant tout les events disponible a reims, index.html.twig qui affiche tout lees events, show.html.twig qui affiche les détails d'un event en plus de ses sponsors. Plus la pagee login.html.twig qui a été refaite afin que se soit beau
Tentative d'affichag de l'avatar d'un utilisateur dans sa page profile (/profile)
Le SponsorsFactory et UserFactory utilisent désormais des imagees qui ont été ajouté dans /src/Factory/image. Un User a désormais un Avatar
Fixtures fonctionnels. Changements mineurs dans les Fixtures et Factory et dans l'Entité User
Création des fixtures suivantes : Annonces, Events, Participation, Sponsors et User. Plus modifications mineurs dans les Entités Annonces, Events, Sponsors. Et Ajout des FActory suivantes : Annonces, Events, Participants, Sponsors  et Useer
Création de la classe User et du système d'authentification a l'aide de symfony, du Controller AdminController et UserController avec la route /profile. Création des UserFixture
Ajout logo GeEevent + modification composer.json avec ajout des commandes start, fix, test et db + Création des contoller AnnoncesController, EventsController, HomeController + Création des entités Annonces, Events, Participants, Sponsors et User ET des Enums Target et Type. De plus le base.html.twig a été modifié afin de servir de base a l'avenir
Add initial set of files
```

## Répartition détaillée des tâches (19/12/2025-13:15)

**<https://planner.cloud.microsoft/webui/plan/Tvky_9yKJkmCsQMkt96cRpYAGi7r/view/board?tid=95f889ab-c4c6-4cd0-8aab-0944d5545450>**

**DataBase:**

- Faire la base de donnée Doctrine :
  - vérifier la cohérence du schéma (MCD) avec les entités actuelles
  - générer et exécuter une migration finale pour s'assurer que la BDD est synchro (`make migration`)
  - vérifier les index sur les clés étrangères et champs de recherche (email)

- Faire les factory :
  - configurer `UserFactory` pour générer des emails et avatars aléatoires
  - configurer `EventFactory` pour générer des dates cohérentes et des coordonnées GPS réelles
  - utiliser Faker pour générer du texte latin dans les descriptions

- Faire les datafixtures :
  - compléter `UserFixtures` (Admin, Users classiques, Users non vérifiés)
  - compléter `EventFixtures` (Événements passés, futurs, avec et sans participants)
  - compléter `SponsorFixtures` avec des images placeholders
  - lier les données entre elles via les méthodes `dependentFixtureInterface`

- Faire la page d'édition utilisateur (/profile) :
  - créer le formulaire Symfony (`UserType`) permettant la modification (Pseudo, Email)
  - ajouter le champ d'upload pour l'avatar
  - ajouter un formulaire séparé pour la modification du mot de passe
  - gérer le traitement des formulaires dans le `UserController`
  - mettre en forme la vue avec CSS/Flexbox (mobile first)

- Optimiser les requêtes faites à la base de donnée :
  - utiliser le `Symfony Profiler` pour détecter les requêtes N+1
  - ajouter des `join` ou `select` spécifiques dans les Repository
  - optimiser le chargement des événements sur la page d'accueil (ne charger que les champs nécessaires)

**Utilisateurs:**

- Page profile utilisateur :
  - récupérer les informations de l'utilisateur connecté (app.user)
  - afficher l'avatar et les informations personnelles
  - récupérer et lister les événements futurs auxquels l'utilisateur est inscrit
  - récupérer et lister l'historique des événements passés
  - ajouter un bouton pour se désinscrire d'un événement à venir directement depuis le profil

- Gestion des utilisateurs (easyadmin) :
  - configurer le CRUD pour l'entité `User` dans le Dashboard EasyAdmin
  - afficher les colonnes pertinentes (Email, Roles, IsVerified, etc...)
  - permettre la modification des rôles (ROLE_USER, ROLE_ADMIN)
  - ajouter un filtre pour trier les utilisateurs par statut (vérifié/non vérifié)
  - empêcher la suppression de son propre compte administrateur

- Test applicatifs et fonctionnel (utilisateurs) :
  - créer un test unitaire pour l'entité User (validation des champs email, password)
  - créer un test fonctionnel pour l'inscription (formulaire + envoi mail)
  - créer un test fonctionnel pour la connexion (Login)
  - créer un test fonctionnel vérifiant l'accès restreint à l'administration

- Faire la documentation (utilisateurs) :
  - rédiger la section "Compte utilisateur" dans le README ou un fichier doc
  - expliquer la procédure d'inscription et de vérification d'email
  - documenter comment un utilisateur peut gérer ses inscriptions aux événements

**Sponsors:**

- Page des sponsors :
  - créer le contrôleur `SponsorsController` et la route `/sponsors`
  - récupérer la liste de tous les sponsors via le repository
  - créer la vue `sponsors/index.html.twig`
  - afficher les logos et les liens vers les sites des sponsors
  - intégrer le design responsive (grille de logos)

- Gestion des sponsors (easyadmin) :
  - configurer le CRUD pour l'entité `Sponsor`
  - ajouter le champ d'upload d'image pour le logo dans le formulaire EasyAdmin
  - configurer l'affichage de l'image (logo) dans la liste des sponsors
  - gérer les champs texte (Nom, URL du site web)

- Test applicatifs et fonctionnel (sponsors) :
  - créer un test unitaire pour valider les données de l'entité Sponsor (URL valide, nom non vide)
  - créer un test fonctionnel vérifiant l'affichage de la page publique des sponsors
  - créer un test fonctionnel pour l'ajout d'un sponsor via le back-office (admin)

- Faire la documentation (sponsors) :
  - expliquer comment ajouter/modifier un sponsor dans l'interface admin
  - spécifier les contraintes pour les logos (taille, format)

**Annonces:**

- Gestion des annonces (easyadmin) :
  - configurer le CRUD pour l'entité `Annonce`
  - configurer les champs (Titre, Contenu, Date, Publique Ciblé)
  - permettre le filtrage des annonces par cible (Membres, Tous, etc.)

- Test applicatifs et fonctionnel (annonces) :
  - vérifier que les annonces s'affichent bien sur la page d'accueil ou le dashboard user
  - tester que les utilisateurs non-connectés ne voient pas les annonces privées (si applicable)
  - tester la création d'une annonce par l'administrateur

- Faire la documentation (annonces) :
  - documenter les différents types de cibles (Target Enum)
  - expliquer où les annonces seront visibles sur le site

**Events:**

- Interface d'administration CRUD des events (easyadmin)
  - modifier les events (date de début / fin, titre, description, localisation etc...)
  - modifier les utilisateurs (username, mdp, email, roles et participations aux events)
  - modifier les sponsors (logo, url site, nom)
  - modifier les annonces (titre, contenu, target)

- Test applicatifs et fonctionnel (events) :
  - tester la création d'un événement avec tous les champs (y compris coordonnées GPS)
  - tester l'inscription d'un utilisateur à un événement
  - tester la désinscription
  - tester l'interdiction de s'inscrire à un événement passé

- Faire la documentation (events) :
  - expliquer le cycle de vie d'un événement (création, publication, déroulement, archivage)
  - documenter l'utilisation de la fonctionnalité de géolocalisation pour les administrateurs

- (Optional) Carte interactive des évènements :
  - intégrer la bibliothèque Leaflet dans la page `/events?display=c`
  - récupérer la liste des événements futurs via une API interne ou sérialisation dans Twig
  - ajouter les marqueurs sur la carte avec des popups (Titre, Date, Lien)
  - centrer la carte par défaut sur Reims

- Fetch barre recherche Ajax :
  - Modifier le betterFindAll afin d'y inclure une position de début et de fin
  - Créer la route /events/search qui permet de récupérer les 5 premiers events d'après la recherche
  - Modifier la vue base.html.twig afin d'afficher la zone des resultats a la reception de /events/search à l'aide d'un scrupt js
  - Faire le script js qui permet de faire une requette fetch a /events/search et d'ainsi modifier le code html de base.html.twig

**Uncategorized Pages:**

- Page d'accueil :
  - mettre en avant les prochain événements à venir
  - afficher les dernières annonces publiques
  - intégrer un appel à l'action (Bouton "S'inscrire" ou "Nous rejoindre")
  - vérifier le responsive design sur mobile et tablette

- (Optional) Condition général d'utilisation (CGU) :
  - relire et valider le contenu de la page `/cgu` existante
  - s'assurer que l'utilisateur accepte les CGU lors de l'inscription (case à cocher)

- (Optional) Mentions légales :
  - créer une route et une vue statique `/mentions-legales`
  - rédiger le contenu obligatoire (éditeur, hébergeur, contacts)
  - ajouter le lien dans le footer

- (Optional) Politique de confidentialité (RGPD) :
  - créer une route et une vue statique `/privacy`
  - détailler la collecte des données (email, nom) et leur usage
  - ajouter le lien dans le footer

- (Optional) Politique en matière de cookies :
  - créer une vue explicative sur l'usage des cookies (session, authentification)
  - (Optionnel) ajouter un bandeau de consentement cookie via JS

**Virtualisation:**

- Setup de la VM :
  - configurer le serveur web (Apache/Nginx) sur l'instance Ubuntu
  - installer PHP et les extensions requises (intl, pdo, mysql, etc.)
  - configurer la base de données MySQL et l'utilisateur associé
  - cloner le dépôt git et configurer le fichier `.env.local`
  - exécuter les migrations et charger les fixtures

- (Optional) Faire une image docker :
  - créer le `Dockerfile` pour l'application (PHP + Apache/FPM)
  - créer le `docker-compose.yml` incluant les services `db` (MySQL) et `app`
  - configurer les volumes pour la persistance des données
  - tester le déploiement avec `docker compose up`

**Others:**

- Faire le README.md
