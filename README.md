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
    -   Mot de passe : `test`
-   **Utilisateur** :
    -   Email : `user@example.com`
    -   Mot de passe : `test`
    - 
---

#  Prise en charge des Images Sponsors

Cette section détaille la configuration des uploads de logos pour l'entité `Sponsor`. **Important :** Les fichiers images sont stockés sur le système de fichiers du serveur (et non en base de données BLOB) pour des raisons de performance et de sécurité.

### 1. Prérequis de l'Environnement

Le bon fonctionnement de l'upload dépend d'une extension PHP critique :

* **Extension PHP :** L'extension PHP **`fileinfo`** doit être activée dans le `php.ini` du serveur web.
* **Action :** Dé-commenter la ligne suivante dans le `php.ini` et **redémarrer le serveur web** :

```ini
extension=fileinfo
```

  *(Sans cette extension, l'upload échouera avec une erreur de détection du type MIME.)*

### 2. Technologie d'Upload

Le processus d'upload est géré par la communauté Symfony :

* **Bundle utilisé :** `VichUploaderBundle`.
* **Rôle :** Automatiser le déplacement des fichiers, le nommage sécurisé, et la mise à jour des chemins dans l'entité.

### 3. Configuration du Mapping (VichUploader)

La configuration du mapping `sponsor_logo` se trouve dans `config/packages/vich_uploader.yaml`. Cette configuration lie l'entité à un dossier physique sur le serveur.

| Paramètre | Valeur | Description |
| :--- | :--- | :--- |
| `upload_destination` | `%kernel.project_dir%/public/uploads/logos` | Chemin physique sur le serveur où les logos sont stockés. |
| `uri_prefix` | `/uploads/logos` | Le chemin d'accès public utilisé par le navigateur pour charger l'image. |
| `namer` | `Vich\UploaderBundle\Naming\SmartUniqueNamer` | Service pour générer des noms de fichiers uniques et éviter les conflits. |
| `delete_on_remove` | `true` | Supprime le fichier du serveur quand l'entité `Sponsor` est supprimée de la base de données. |

```yaml
# config/packages/vich_uploader.yaml
vich_uploader:
    db_driver: orm
    mappings:
        sponsor_logo:
            upload_destination: '%kernel.project_dir%/public/uploads/logos'
            uri_prefix: /uploads/logos
            namer: Vich\UploaderBundle\Naming\SmartUniqueNamer
            delete_on_update: true
            delete_on_remove: true
```
### 4. Affichage dans les Vues (Twig)

Pour générer l'URL publique de l'image, vous devez utiliser la fonction Twig de VichUploader. Cela est crucial pour que le navigateur trouve l'image.

````twig
{% if sponsor.logoName %}
    {# Génère l'URL complète, ex: /uploads/logos/logo-xyz123.png #}
    {% set logo_path = vich_uploader_asset(sponsor, 'logoFile') %}
    
    <div class="mb-5 text-center">
        <img src="{{ logo_path }}" alt="Logo de {{ sponsor.name }}" class="img-fluid">
    </div>
{% endif %}
````
