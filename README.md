# SAÉ 3.01 - Application SacréeTech

Bienvenue sur le dépôt du projet **SacréeTech**. Suivez ce guide étape par étape pour installer et lancer l'application sur votre machine.

## 👥 Auteurs

* **Maud KAUFFMANN**
* **Selena TALIJAN**
* **Yannyck DJO-DJOLO AYESSA**
* **Islam MEHENNI MEGHRAOUI**
* **Ethan SERVILLE**

---

## 🛠 1. Pré-requis (Avant de commencer)

Assurez-vous d'avoir installé les outils suivants sur votre ordinateur :

1. **PHP** (version 8.2 ou supérieure).
2. **Composer** : [Télécharger ici](https://getcomposer.org/download/).
3. **Base de données** : MySQL ou MariaDB (via WAMP, XAMPP, Laragon ou Docker).
4. **Symfony CLI** (L'outil pour lancer le serveur) :

| Système | Commande d'installation                                                    |
| --- |----------------------------------------------------------------------------|
| **Windows** | Télécharger l'exe : [Lien de téléchargement](https://symfony.com/download) |
| **Mac (Homebrew)** | ```brew install symfony-cli/tap/symfony-cli```                             |
| **Linux / Mac** | wget https://get.symfony.com/cli/installer -O                              |

---

## 🚀 2. Installation (Pas à pas)

Ouvrez votre terminal (ou PowerShell sur Windows) et lancez ces commandes une par une :

### Étape A : Récupérer le projet

```bash
git clone <URL_DE_VOTRE_DEPOT_GIT>
cd sacretech

```

### Étape B : Installer les librairies

Cette commande va télécharger tout ce dont Symfony a besoin (le dossier `vendor`).

```bash
composer install

```

### Étape C : Configurer la Base de Données

1. Dupliquez le fichier `.env` et renommez la copie en `.env.local`.
2. Ouvrez `.env.local` avec un éditeur de texte (Bloc-notes, VSCode, PhpStorm).
3. Cherchez la ligne `DATABASE_URL` et modifiez-la selon votre configuration :

**Exemple pour Windows (WAMP/Laragon) :**

```dotenv
DATABASE_URL="mysql://root:@127.0.0.1:3306/sacretech_db?serverVersion=mariadb-10.4.10"

```

*(Utilisateur `root`, pas de mot de passe)*

**Exemple pour Mac (MAMP) :**

```dotenv
DATABASE_URL="mysql://root:root@127.0.0.1:8889/sacretech_db?serverVersion=5.7"

```

*(Utilisateur `root`, mot de passe `root`, port souvent `8889`)*

### Étape D : Créer la base et les données

Nous avons créé une commande magique qui supprime l'ancienne base, crée la nouvelle et la remplit avec des fausses données :

```bash
composer db

```

> **⚠️ En cas d'erreur de mémoire** ("Allowed memory size exhausted") :
> Lancez plutôt cette commande :
> `php -d memory_limit=-1 bin/console doctrine:fixtures:load --no-interaction`

---

## 💻 3. Lancer le site

Une fois l'installation terminée, lancez le serveur web :

**Sur Linux / Mac :**

```bash
composer start

```

**Sur Windows :**

```bash
composer start

```

Ensuite, ouvrez votre navigateur et allez sur : **[http://127.0.0.1:8000](https://www.google.com/search?q=http://127.0.0.1:8000)**

---

## 🧪 4. Commandes utiles (Scripts)

Pour vérifier que le code est propre et que tout fonctionne, utilisez ces raccourcis :

| Commande | Action |
| --- | --- |
| `composer test` | **Lance TOUS les tests** (Qualité code + Fonctionnels). |
| `composer fix` | **Corrige automatiquement** les erreurs de style (PHP & Twig). |
| `composer db` | **Réinitialise la base de données** à zéro (Attention, supprime tout !). |
| `composer test:codeception` | Lance uniquement les tests de scénarios (Connexion, Forum, etc.). |
| `composer test:phpcs` | Vérifie la propreté du code PHP. |

---

## 👤 5. Utilisateurs de Démonstration

Pour tester l'application, connectez-vous avec ces comptes générés par les fixtures ou créer vous-même votre compte :

| Rôle | Email | Mot de passe |
| --- | --- | --- |
| **Administrateur** | `root@example.com` | `test01` |
| **Utilisateur** | `user@example.com` | `test01` |

---

## ⚙️ 6. Configuration PhpStorm (Optionnel)

Pour que PhpStorm souligne les erreurs de style en rouge :

1. Allez dans **Settings** > **PHP** > **Quality Tools**.
2. Dépliez **PHP CS Fixer**.
3. Dans "Configuration", pointez vers le fichier : `[Dossier du projet]/vendor/bin/php-cs-fixer`.
4. Cochez "Custom configuration file" et sélectionnez le fichier `.php-cs-fixer.php` qui est à la racine du projet.

---

## ⚠️ Attention Git (Ne pas commiter)

Si vous voyez ces fichiers dans votre liste de changements, **ne les envoyez pas sur Git** :

* `/vendor`
* `/var`
* `.env.local` (Contient vos mots de passe !)
* `tests/_support/_generated/` (Fichiers temporaires de test)
