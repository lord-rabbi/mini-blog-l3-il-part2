# Évaluation — Mini Blog Laravel / Blade — Partie 2

**Module :** Développement Web avec Laravel
**Niveau :** L3 — Informatique et Logiciels
**Dépôt GitHub :** [Dr-Lab1/mini-blog-l3-il-part2](https://github.com/Dr-Lab1/mini-blog-l3-il-part2)

---

## Mise en place du projet

Avant de commencer l'évaluation, effectuez les étapes suivantes dans l'ordre :

```bash
# 1. Cloner le dépôt GitHub
git clone https://github.com/Dr-Lab1/mini-blog-l3-il-part2.git

# 2. Se déplacer dans le répertoire du projet
cd mini-blog-l3-il-part2

# 3. Installer les dépendances PHP
composer install

# 4. Copier le fichier d'environnement
cp .env.example .env

# 5. Générer la clé de l'application
php artisan key:generate

# 6. Configurer la base de données dans le fichier .env
# puis exécuter les migrations et les seeders
php artisan migrate --seed

# 7. Exécuter cette commande pour install Laravel Breeze
composer require laravel/breeze --dev
```

> Assurez-vous d'avoir un **PHP 8+**, **Composer** et **Laravel** compatibles installés sur votre machine avant de commencer.

---

## Travail à réaliser

> **Note préliminaire :** Créez vos propres relations Eloquent entre les modèles si vous les jugez nécessaires pour réaliser les tâches ci-dessous.

---

### Question 1 — Page d'accueil

Dynamisez la page d'accueil en récupérant les données réelles depuis la base de données.

**Tâches :**

1. Afficher les **3 derniers articles** dans la section des articles mis en avant.

   ```php
   $articles = Post::limit(3)->orderByDesc('id')->get();
   // Récupère les 3 derniers articles dans l'ordre décroissant
   ```

2. Afficher **5 catégories** dans la section des catégories.

   ```php
   $categories = Category::limit(5)->get();
   // Récupère les 5 premières catégories dans l'ordre croissant
   ```

3. Afficher les **statistiques réelles** (nombre total d'articles, de catégories et de commentaires) dans la section des stats de la page d'accueil.

**Questions :**

1. Comment passe-t-on plusieurs variables à une vue depuis un contrôleur en une seule instruction ?

Pour transmettre les données à la vue, nous utilisons soit la méthode view() accompagnée d’un tableau quiu contiens contenant les variables à afficher, soit la fonction compact(), qui permet de créer automatiquement ce tableau à partir des variables définies dans le contrôleur

2. Dans la vue Blade, comment affiche-t-on la valeur d'une variable avec protection contre les failles XSS ?

L’affichage des données dans les vues se fait à l’aide des doubles accolades {{ }}. Cette notation assure un échappement automatique du contenu HTML avant son rendu à l’écran


3. Qu'est-ce que la directive `@foreach` en Blade et comment l'utilise-t-on pour afficher une liste d'articles ?

@foreach est utilisée pour itérer sur une collection de données et générer dynamiquement un contenu pour chacun de ses éléments, plus utiliser pour l affichege des element de la bdd comme dans notre cas present

---

### Question 2 — Page Articles (publique)

Dynamisez la page de liste des articles.

**Tâches :**

1. N'afficher que les **10 derniers articles** dans la liste.

   ```php
   $articles = Post::limit(10)->orderByDesc('id')->get();
   ```

2. Remplacer le texte statique *"50 articles publiés dans 5 catégories"* par les **chiffres réels** issus de la base de données.

3. Afficher le **nombre total d'articles** et le **nombre total de catégories** dans la barre de statistiques de la page.

4. Dynamiser la section d'affichage des **catégories dans la sidebar** ou le filtre de la page.

**Questions :**

1. Quelle est la différence entre `Post::all()` et `Post::limit(10)->orderByDesc('id')->get()` ? Quand préfère-t-on l'une ou l'autre ?

La méthode Post::all() permet de récupérer tous les articles de la base de données. Elle est adaptée lorsque l’application doit afficher ou traiter l’ensemble des données, mais peut devenir moins performante si le nombre d’articles est élevé

Post::limit(10)->orderByDesc('id')->get() récupère uniquement les dix articles les plus récents. Cette approche est plus rapide car elle limite la quantité de données chargées depuis la base de données

Post::all() est généralement utilisé pour les pages d’administration, tandis que Post::limit(10)->orderByDesc('id')->get() convient davantage aux pages affichant les articles récents, comme la page d’accueil


2. Comment compte-t-on le nombre total d'enregistrements d'un modèle en Eloquent ?

En utilisant un Post::count(); car ne charge aucun article en mémoire et aussi beaucoup plus rapide pour des milliers d'enregistrements


3. Comment utilise-t-on `@forelse` en Blade et en quoi est-il plus pratique que `@foreach` lorsqu'une collection peut être vide ?


@forelse est une version améliorée de @foreach qui permet de parcourir une collection tout en gérant automatiquement le cas où celle-ci est vide; avec @foreach, il est souvent nécessaire d’ajouter une condition supplémentaire pour vérifier si des données sont disponibles avant de les afficher; en revanche, @forelse regroupe ces deux opérations dans une seule directive grâce au bloc @empty et cette fonctionnalité rend le code plus simple, plus lisible et plus facile à maintenir
---

### Question 3 — Page Catégories (publique)

Dynamisez la page des catégories.

**Tâches :**

1. Afficher **toutes les catégories** avec, pour chacune, son **nombre d'articles** associés.

**Questions :**

1. Comment définit-on une relation `hasMany` entre un modèle `Category` et un modèle `Post` en Eloquent ?

La relation hasMany permet d’indiquer qu’une catégorie peut contenir plusieurs articles;en déclarant hasMany(Post::class) dans le modèle category, laravel associe automatiquement chaque article à sa catégorie grâce à la clé étrangère category_id présente dans la table posts

2. Comment accède-t-on au nombre d'articles d'une catégorie dans une vue Blade — quelle est la différence entre `$category->posts->count()` et `$category->posts()->count()` ?

La méthode $category->posts->count() compte les articles après les avoir chargés dans la  mémoire alors que  $category->posts()->count() effectue directement le comptage dans la base de données sans charger les articles. Cette dernière méthode est donc plus performante


3. Qu'est-ce que le **chargement eager** (`with()`) et pourquoi est-il important pour éviter le problème des requêtes N+1 lors de l'affichage des catégories avec leur nombre d'articles ?

Le chargement eager consiste à charger les relations dès la récupération des données afin d’éviter des requêtes supplémentaires inutiles,sans cette technique, laravel exécute une requête pour récupérer les catégories puis une autre pour chaque catégorie afin d’obtenir ses articles, ce qui crée le problème dit N+1 et peut dégrader les performances de l’application

---

### Question 4 — Page À propos (publique)

Dynamisez la page à propos.

**Tâches :**

1. Afficher les **statistiques réelles** (nombre total d'articles, de catégories, d'utilisateurs ou de commentaires) dans la section statistiques.

2. Lister **tous les utilisateurs** dans la section équipe.

   ```php
   $users = User::all();
   ```

**Questions :**

1. Le modèle `User` existe déjà par défaut dans Laravel — dans quel fichier se trouve-t-il et quels attributs contient-il par défaut ?
Le modèle User, situé dans le fichier app/Models/User.php, représente les utilisateurs de l’application;par défaut, il contient des attributs tels que le nom, l’email, le mot de passe, le jeton de connexion ainsi que les dates de création et de mise à jour du compte

2. Comment affiche-t-on conditionnellement un élément dans Blade — par exemple, n'afficher la liste des utilisateurs que si elle n'est pas vide ?

Dans Blade, l’affichage conditionnel se fait à l’aide de la directive @if elle permet d’afficher un contenu uniquement lorsque la condition spécifiée est vraie et  La directive @else peut être utilisée pour définir un contenu alternatif lorsque la condition n’est pas satisfaite

3. Qu'est-ce que la directive `@empty` en Blade ?

@empty permet de vérifier si une variable ne contient aucune valeur;si la variable est vide, le contenu placé à l’intérieur du bloc @empty est automatiquement affiché

---

### Question 5 — Dashboard — Page Index

Dynamisez la page principale du tableau de bord.

**Tâches :**

1. Afficher les **statistiques réelles** dans les 4 cartes de statistiques (nombre d'articles, commentaires, utilisateurs, catégories).

2. Afficher les **7 derniers articles** dans le tableau de la section "Articles récents".

**Questions :**

1. Comment récupérer les 7 derniers articles insérés en base de données avec Eloquent ?

La récupération des sept articles les plus récents peut être effectuée en triant les enregistrements par ordre décroissant et en limitant le nombre de résultats à sept. Cette approche permet d'afficher uniquement les dernières publications enregistrées dans la base de données

2. Comment accède-t-on à une colonne spécifique d'un objet Eloquent dans une vue Blade — par exemple le titre d'un article ?

Pour accéder à une colonne spécifique d’un objet Eloquent dans une vue Blade, on utilise l’opérateur -> suivi du nom de l’attribut,cette syntaxe permet d’afficher facilement les données d’un objet ou d’une relation directement dans la vue

3. Qu'est-ce que `$article->created_at` et comment le formater dans une vue Blade pour afficher une date lisible ?

L’attribut `$article->created_at` représente la date de création de l’article;dans Laravel, cette valeur est automatiquement convertie en objet Carbon d apres mes recherche c'est une bibliothèque qui gere les dates et heures, ce qui permet de la manipuler et de la formater facilement pour l’affichage dans une vue Blade.


---

### Question 6 — Dashboard — Articles

Dynamisez la page de gestion des articles dans le dashboard.

**Tâches :**

1. Afficher les **10 derniers articles** dans le tableau, avec pour chaque article : son titre, sa catégorie, son statut (publié ou brouillon), sa date de publication et son auteur.

**Questions :**

1. Comment récupérer les articles **avec leur catégorie associée** en une seule requête Eloquent (sans faire de requête supplémentaire pour chaque article) ?

Pour récupérer les articles avec leur catégorie associée en une seule requête en Eloquent, on utilise le **chargement anticipé (eager loading)** avec la méthode `with()`;cela permet de charger les relations en même temps que les articles, ce qui évite les requêtes multiples et améliore les performances de l’application

2. Comment affiche-t-on le nom de la catégorie d'un article dans Blade si la relation `belongsTo` est définie sur le modèle `Post` ?

Lorsque la relation belongsTo est définie dans le modèle Post, on peut accéder au nom de la catégorie directement dans blade en utilisant la relation suivie de l’attribut;par exemple, on affiche le nom de la catégorie avec {{ $post->category->name }}

3. Qu'est-ce qu'un **accesseur** (`get...Attribute`) en Eloquent et dans quel cas pourrait-il être utile ici ?

Un accesseur en Eloquent est une méthode spéciale qui permet de modifier ou transformer la valeur d’un attribut lorsqu’on y accède;il est défini dans le modèle avec une méthode commençant par get et se terminant par attribute

---

### Question 7 — Dashboard — Catégories, Commentaires & Utilisateurs

Dynamisez les trois pages de gestion restantes du dashboard.

**Tâches :**

1. **Catégories** — Afficher toutes les catégories dans le tableau.
2. **Commentaires** — Afficher tous les commentaires dans la liste, avec pour chacun : son auteur, le titre de l'article concerné et sa date.
3. **Utilisateurs** — Afficher tous les utilisateurs dans le tableau.

**Questions :**

1. Comment définit-on une relation `belongsTo` entre un commentaire et un article en Eloquent ?

Pour définir une relation belongsTo entre un commentaire et un article en eloquent, on ajoute dans le modèle comment une méthode qui retourne belongsTo(Post::class) ;cette relation indique qu’un commentaire appartient à un seul article

2. Dans la page des commentaires, comment affiche-t-on le titre de l'article auquel appartient un commentaire, en supposant que la relation est correctement définie ?

Pour afficher le titre de l’article associé à un commentaire dans Blade, on utilise la relation définie entre comment et Post;cela permet d’accéder directement à l’article lié au commentaire, puis à son attribut title en utilisant {{ $comment->post->title }}

3. Quelle méthode Eloquent utilise-t-on pour récupérer **tous** les enregistrements d'une table sans condition ?

Pour récupérer tous les enregistrements d’une table avec Eloquent, on utilise la méthode all();elle permet de charger l’ensemble des données sans condition, par exemple Category::all(), Comment::all(), User::all() ou Post::all()

---

## Structure de fichiers concernés

Les fichiers que vous serez principalement amenés à modifier :

```
app/
├── Models/
│   ├── Post.php          ← Ajouter les relations si nécessaire
│   ├── Category.php      ← Ajouter les relations si nécessaire
│   ├── Comment.php       ← Ajouter les relations si nécessaire
│   └── User.php          ← Modèle existant
└── Http/
    └── Controllers/
        ├── MainController.php       ← Passer les données aux vues publiques
        └── DashboardController.php  ← Passer les données aux vues du dashboard

resources/views/
├── public/
│   ├── index.blade.php        ← Dynamiser
│   ├── articles.blade.php     ← Dynamiser
│   ├── categories.blade.php   ← Dynamiser
│   └── about.blade.php        ← Dynamiser
└── dashboard/
    ├── index.blade.php        ← Dynamiser
    ├── articles.blade.php     ← Dynamiser
    ├── categories.blade.php   ← Dynamiser
    ├── comments.blade.php     ← Dynamiser
    └── users.blade.php        ← Dynamiser
```

---

## Critères d'évaluation

| Critère | Points |
|---|---|
| Page d'accueil dynamisée (articles, catégories, stats) | 1.5 pt |
| Page articles dynamisée (liste, stats, catégories) | 1.5 pt |
| Page catégories dynamisée (liste + nombre d'articles) | 1 pt |
| Page à propos dynamisée (stats + utilisateurs) | 1 pt |
| Dashboard — Index dynamisé (stats + 7 derniers articles) | 1.5 pt |
| Dashboard — Articles dynamisé (10 derniers) | 1 pt |
| Dashboard — Catégories, Commentaires, Utilisateurs dynamisés | 1 pt |
| Réponses aux questions théoriques | 1.5 pt |
| **Total** | **10 pts** |

---

## Consignes générales

- Le travail est **individuel**.
- Soumettez votre travail en poussant votre code sur un dépôt GitHub **personnel** et en partageant le lien.
- Le dépôt doit contenir un fichier `.env.example` à jour mais **jamais** le fichier `.env` lui-même.
- Toute ressemblance de code entre deux rendus entraînera un **zéro** pour les deux parties concernées.
- Les réponses aux questions théoriques sont à rédiger directement dans ce fichier `README.md`, sous chaque question.

**Bonne évaluation !**