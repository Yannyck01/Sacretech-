# SAÉ 3.01 - Développement d’une application

Ce dépôt contient l'application **Sacretech**, une plateforme communautaire développée sous Symfony. Ce projet a pour objectif de centraliser la gestion d'événements, la visibilité des partenaires (sponsors) et les échanges entre membres via un espace de discussion dédié.

## Auteurs

**Maud KAUFFMANN**

**Selena TALIJAN**

**Yannyck DJO-DJOLO AYESSA**

**Islam MEHENNI MEGHRAOUI**

**Ethan SERVILLE**

## Sommaire
1. [Accès rapide](#accès-rapide-)
2. [Pré-requis](#pré-requis)
3. [Installation et Configuration](#installation--configuration)
4. [Serveur Web Symfony](#serveur-web-symfony)
5. [Scripts Composer](#scripts-composer)
6. [Utilisateurs de démonstration](#utilisateurs-de-démonstration)
7. [Fonctionnalités](#fonctionnalités)
8. [Tests](#tests)

## Accès rapide 

Nous avons déployé le site via une machine virtuelle, afin que vous puissiez y accéder sans avoir à installer quoi que ce soit.
Il suffit de taper l'URL suivant dans le navigateur après avoir activer le VPN : http://10.31.33.87/

## Pré-requis

Assurez-vous d'avoir installé les outils suivants sur votre ordinateur :

1. **PHP** (version 8.2 ou supérieure) : 
   * **Windows :** Téléchargez [Laragon](https://laragon.org/download/) ou [WampServer](https://www.wampserver.com/).
   * **Mac :** Utilisez [Herd](https://herd.laravel.com) ou via Homebrew (`brew install php`).
   * **Linux :** `sudo apt install php8.2`
2. **Composer** : [Télécharger ici](https://getcomposer.org/download/).
3. **Base de données** : 
   * **Windows :** Si vous utilisez **Laragon** ou **WampServer**, MySQL est déjà inclus.
   * **Mac :** Installez via Homebrew : `brew install mysql` puis `brew services start mysql`.
   * **Linux :** Installez via : `sudo apt install mysql-server`.
4. **Symfony CLI** (L'outil pour lancer le serveur) :
   * **Windows :** [Télécharger l'installeur (.exe)](https://get.symfony.com/cli/setup.exe)
   * **Mac (Homebrew) :** `brew install symfony-cli/tap/symfony-cli`
   * **Linux :** `curl -sS https://get.symfony.com/cli/installer | bash`

## Installation / Configuration
### Installation projet

1. Récupérer le projet avec la commande `git clone https://iut-info.univ-reims.fr/gitlab/serv0039/sacretech.git`

2. Lancer `composer install` pour installer [PHP Coding Standards Fixer](https://cs.symfony.com/) et le configurer dans PhpStorm (le fichier `.php-cs-fixer.php` contient les règles personnalisées basées sur la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html))

3. Configurer de la base de données  
Copiez le fichier .env en fichier .env.local, changer la ligne suivante :

```
DATABASE_URL="mysql://mon_utilisateur:mon_motdepasse@127.0.0.1:3306/mon_utilisateur_contact?serverVersion=mariadb-10.2.25"
```

`mon_utilisateur` → nom d’utilisateur de la base de données

`mon_motdepasse` → mot de passe de la base de données

`127.0.0.1` → à remplacer par mysql

`mon_utilisateur_contact` → nom de la base de données qu’on veut créer

4. Créer la base de données avec la commande `composer db`

### Configuration PhpStorm (Optionnel)

Pour que PhpStorm souligne les erreurs de style en rouge :

1. Allez dans Settings > PHP > Quality Tools.
2. Dépliez PHP CS Fixer.
3. Dans "Configuration", pointez vers le fichier : [Dossier du projet]/vendor/bin/php-cs-fixer.
4. Cochez "Custom configuration file" et sélectionnez le fichier .php-cs-fixer.php qui est à la racine du projet.

## Serveur Web Symfony

Lancez le serveur Web local avec cette commande après avoir activer le VPN:

```bash
composer start
```

### Accès au serveur Web

Naviguez alors à partir de cette adresse : <http://127.0.0.1:8000/> ou <http://localhost:8000/>


## Connexion avec les utilisateurs de démonstration

Pour tester l'application, connectez-vous avec ces comptes générés par les fixtures ou créer vous-même votre compte :

-   **Administrateur** :
    -   Email : `root@example.com`
    -   Mot de passe : `test01`
-   **Utilisateur** :
    -   Email : `user@example.com`
    -   Mot de passe : `test01`

## Scripts Composer

`start` : Démarre le serveur Web Symfony sur Linux :

```
composer start
```

`test:phpcs` : Teste le code PHP avec PHP CS Fixer sans corriger les fichiers :

```
composer test:phpcs
```

`fix:phpcs` : Corrige automatiquement le code PHP :

```
composer fix:phpcs
```

`test:twigcs` : Teste le code Twig avec Twig CS Fixer sans appliquer de corrections :

```
composer test:twigcs
```

`fix:twigcs` : Corrige automatiquement le code Twig avec Twig CS Fixer :

```
composer fix:twigcs
```

`test:codeception` : Nettoie le répertoire \_output, supprime puis recrée la base de données de test, recrée le schéma ensuite exécute l'ensemble des tests Codeception :

```
composer test:codeception
```

`test` : Exécute tous les tests (PHP CS Fixer, Twig CS Fixer et Codeception) :

```
composer test
```

`fix` : Corrige automatiquement le code PHP et Twig :

```
composer fix
```

`db` : Supprime puis recrée entièrement la base de données, applique toutes les migrations, génère les données factices (fixtures) :

```
composer db
```

## Fonctionnalités

### Page d'accueil
* La page d'accueil contient la présentation du site, deux liens vers des évènements déjà triés, et des liens (footer sur l'ensemble du site) permettant de rentrer en contact avec d'autres membres via d'autres plateformes (Discord, Linkedin...).
* On y trouve la barre d'info (navbar sur l'ensemble du site) avec des onglets menant vers les autres fonctionnalités du site, une barre de recherche sur les évènements et les sponsors, et le bouton Connexion qui mène vers la page de connexion.

### Gestion des Événements
* **Exploration dynamique** : Les utilisateurs peuvent parcourir les événements via une liste filtrable (Meetups / Apéros), un **calendrier interactif** ou une **carte géographique**.
* **Système d'inscription** : Inscription aux événements pour les membres connectés et gestion automatique des capacités.
* **Évaluation évènements** : Système de notation et de commentaires permettant de générer une moyenne de satisfaction par événement.
* **CRUD** : Possibilité d'ajouter, modifier et supprimer un événement pour un administrateur.

### Gestions des Sponsors
* **Exploration** : Les utilisateurs peuvent parcourir les sponsors.
* **CRUD** : Possibilité d'ajouter, modifier et supprimer un sponsor pour un administrateur.

### Espace Communautaire (Forum)
* **Forum de discussions** : Accès public aux discussions créées par des utilisateurs sans pouvoir y participer.
* **Interactivité** : Création de sujets et publication de réponses pour les membres authentifiés.
* **Modération** : Intégration d'un dispositif de signalement des contenus abusifs pour garantir la conformité aux règles de vie de la plateforme.

### Services de Support & Profils
* **Assistant Virtuel** : Un **chatbot** intégré accompagne l'utilisateur dans sa navigation et répond aux interrogations courantes.
* **Gestion du compte** : Espace personnel permettant la modification des données de profil, la **sécurisation du compte (changement de mot de passe)** et la suppression définitive du profil par son propriétaire.

### Administration & Pilotage
* **Back-office (EasyAdmin)** : Interface de gestion avancée (onglets Administration sur la barre de navigation) pour les administrateurs permettant la gestion des membres, des événements, des sponsors et le traitement des signalements.


## Jeux de données (Fixtures)
Comme indiquer précédemment `composer db` permet de recréer entièrement la base de données et de charger des données factices pour tester l’application :


Les fixtures génèrent automatiquement un ensemble complet de données permettant de tester toutes les fonctionnalités sans configuration supplémentaire.

* Membres  
  1 administrateur (root@example.com, test01)  
  1 utilisateur standard (user@example.com, test01)

Plusieurs membres supplémentaires générés automatiquement

* Événements  
  Plusieurs événements de type Meetup et Apéro  
  Chaque événement possède a un lieu, une date, une capacité, une description, un organisateur


* Inscriptions & Feedback   
  Il y a des inscriptions automatiques entre les membres et les événements  
  Il y a des évaluations (notes + commentaires) pour tester le calcul des moyennes, l’affichage des retours utilisateurs


* Sponsors  
  Il existe plusieurs sponsors avec nom, logo, description, lien externe


* Forum  
  Sujets de discussion pré-remplis avec des réponses associées et quelques signalements pour tester la modération

Ces données permettent de tester toutes les fonctionnalités sans rien créer manuellement.

## Tests

Pour garantir la qualité du code, le projet inclut des tests automatisés.

### Exécution des tests
Pour lancer la suite complète de tests (Linting + Tests fonctionnels Codeception), utilisez les commandes suivantes :
```bash
composer fix
```
puis
```bash
composer test
```
ou

`test:codeception` : Nettoie les sorties précédentes, réinitialise la base de données de test, et exécute la suite complète de tests Codeception (Unitaires et Fonctionnels) :
```bash
composer test:codeception
