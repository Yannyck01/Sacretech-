# SAÉ 3.01 - Développement d’une application - SacréeTech

## Auteur(s)

Maud KAUFFMANN

Selena TALIJAN

Yannyck DJO-DJOLO AYESSA

Islam MEHENNI MEGHRAOUI

Ethan SERVILLE

## Installation / Configuration

### Installation avec `Composer`

Lancer `composer install` pour installer [PHP Coding Standards Fixer](https://cs.symfony.com/) et le configurer dans PhpStorm (le fichier `.php-cs-fixer.php` contient les règles personnalisées basées sur la recommandation [Symfony](https://symfony.com/doc/current/contributing/code/standards.html))

### Configurer PhpStorm

Configurer l'intégration de PHP Coding Standards Fixer dans PhpStorm en fixant le jeu de règles sur `Custom` et en désignant `.php-cs-fixer.php` comme fichier de configuration de règles de codage.

## Serveur Web Symfony

### Executable Symfony

Installez-le avec la commande :

```bash
wget https://get.symfony.com/cli/installer -O - | bash
```

### Sur Linux

Lancez le serveur Web local avec cette commande :

```bash
composer start
```

### Accès au serveur Web

Naviguez alors à partir de cette adresse : <https://127.0.0.1:8000/>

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

## Configuration de la base de données

Dans le fichier .env, changer la ligne suivante :

```
DATABASE_URL="mysql://mon_utilisateur:mon_motdepasse@127.0.0.1:3306/mon_utilisateur_contact?serverVersion=mariadb-10.2.25"
```

`mon_utilisateur` → nom d’utilisateur de la base de données

`mon_motdepasse` → mot de passe de la base de données

`127.0.0.1` → à remplacer par mysql

`mon_utilisateur_contact` → nom de la base de données qu’on veut créer

## Utilisateurs de démonstration

-   **Administrateur** :
    -   Email : `root@example.com`
    -   Mot de passe : `test01`
-   **Utilisateur** :
    -   Email : `user@example.com`
    -   Mot de passe : `test01`
    -

---
