Réponses — Formation Laravel (WishFlix)

Séance 1 — Installation et environnement (TP1)

Environnement de développement : WSL2 (Ubuntu) avec Docker et Laravel Sail.

Versions utilisées :

Laravel : 13.36.0

PHP : 8.5.14

Vérification de l'installation :

Démarrage des conteneurs avec ./vendor/bin/sail up -d.

La page d'accueil par défaut de Laravel est accessible sur http://localhost.

Migrations de la base de données exécutées avec succès via ./vendor/bin/sail artisan migrate (statut [1] Ran).

Versioning Git :

Dépôt GitHub privé configuré : ademarslan57000/wishflix.

Séance 2 — Sous le capot (TP2)

C1 — Ce que devient votre {{ ... }}

Question 1 — Retrouver la vue compilée

Chemin suivi : storage/framework/views/<hash>.php (fichier généré pour resources/views/home.blade.php).

Réponse : La ligne {{ $game['title'] }} est devenue :

<?php echo e($game['title']); ?>

Question 2 — Blade ou PHP ?

Chemin suivi : storage/framework/views/<hash>.php.

Réponse : Ce fichier compilé est du PHP pur (plus de Blade). La directive @forelse a été transformée en une boucle foreach PHP entourée d'une variable $__empty_1 = true; et d'un if ($__empty_1) pour gérer le cas @empty.

Question 3 — La fonction e(...)

Chemin suivi : vendor/laravel/framework/src/Illuminate/Support/helpers.php → fonction e.

Réponse : Elle termine son return par la fonction native PHP htmlspecialchars (htmlspecialchars($value ?? '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8', $doubleEncode)).

Question 4 — Expérience : {{ }} contre {!! !!}

Chemin suivi : app/Http/Controllers/GameController.php et resources/views/home.blade.php.

Réponse :

Avec {{ $game['title'] }} : le texte <script>alert('XSS')</script> s'affiche littéralement comme du texte brut dans la carte (car e() échappe < et >).

Avec {!! $game['title'] !!} : le navigateur exécute le JavaScript et ouvre une fenêtre d'alerte XSS (aucun échappement).

Différence : {{ }} protège contre les failles XSS en échappant le HTML, alors que {!! !!} affiche le contenu tel quel en brut.

Question 5 — Quand Laravel compile-t-il ?

Chemin suivi : ./vendor/bin/sail artisan view:clear, inspection de storage/framework/views/, rechargement de /.

Réponse : Après view:clear, le dossier storage/framework/views/ est vidé. Dès qu'on recharge la page d'accueil, les fichiers PHP compilés réapparaissent. Laravel compile donc les vues à la demande (au premier chargement de la page après une modification ou un view:clear).

C2 — Qui répond à ->whereNumber('id')

Question 6 — Un fichier qui n'est pas une classe

Chemin suivi : vendor/laravel/framework/src/Illuminate/Routing/CreatesRegularExpressionRouteConstraints.php → méthode whereNumber.

Réponse :

Mot-clé utilisé : trait (ce n'est pas une class).

Expression régulière associée : [0-9]+.

Question 7 — La délégation

Chemin suivi : vendor/laravel/framework/src/Illuminate/Routing/CreatesRegularExpressionRouteConstraints.php → méthode assignExpressionToParameters.

Réponse : Elle appelle $this->where(...) en lui passant un tableau associatif ['id' => '[0-9]+'].

Question 8 — Le branchement du trait

Chemin suivi : vendor/laravel/framework/src/Illuminate/Routing/Route.php.

Réponse : Le use CreatesRegularExpressionRouteConstraints; se trouve en haut du corps de la classe Route.

Question 9 — Le rangement de la contrainte

Chemin suivi : vendor/laravel/framework/src/Illuminate/Routing/Route.php → méthode where.

Réponse : Elle range la contrainte dans la propriété $this->wheres ($this->wheres[$name] = $expression;).

Question 10 — Les voisines de whereNumber

Chemin suivi : vendor/laravel/framework/src/Illuminate/Routing/CreatesRegularExpressionRouteConstraints.php.

Réponse :

whereAlpha : regex [a-zA-Z]+ (ex. /game/zelda).

whereAlphaNumeric : regex [a-zA-Z0-9]+ (ex. /game/halo3).

whereUuid et whereIn suivent le même principe de contrainte par regex via assignExpressionToParameters.

Question 11 — Expérience : la regex à la main

Chemin suivi : routes/web.php.

Réponse : /game/1 fonctionne toujours et /game/abc renvoie toujours une 404. On en conclut que whereNumber('id') n'est qu'un raccourci lisible (sucre syntaxique) qui fait exactement la même chose que ->where('id', '[0-9]+').

C3 — De abort(404) à votre page 404

Question 12 — La fonction globale abort

Chemin suivi : vendor/laravel/framework/src/Illuminate/Foundation/helpers.php → fonction abort.

Réponse : Elle appelle app()->abort($code, $message, $headers) sur l'instance de l'application (Illuminate\Foundation\Application).

Question 13 — Ce qui est lancé

Chemin suivi : vendor/laravel/framework/src/Illuminate/Foundation/Application.php → méthode abort.

Réponse :

Quand le code vaut 404 : elle lance (throw) une NotFoundHttpException.

Quand le code est différent de 404 : elle lance (throw) une HttpException.

Question 14 — Le gestionnaire d'erreurs

Chemin suivi : vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php → renderHttpException puis getHttpExceptionView.

Réponse : Avant de produire la réponse, Laravel enregistre les chemins des vues d'erreur et recherche une vue correspondant au code HTTP. Pour un 404, le nom de vue construit est errors::404.

Question 15 — Le plan B

Chemin suivi : vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/Handler.php → getHttpExceptionView.

Réponse : Si errors::404 n'existe pas, Laravel essaie une vue générique de la famille du code HTTP (ex. errors::4xx). Si celle-là n'existe pas non plus, il retourne la réponse par défaut de Symfony/Laravel.

Question 16 — Les dossiers errors::

Chemin suivi : vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/RegisterErrorViewPaths.php → __invoke.

Réponse : Le namespace errors:: pointe d'abord vers resources/views/errors (le dossier du projet), puis vers le dossier interne de Laravel (vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/views). Notre resources/views/errors/404.blade.php l'emporte car il est cherché en premier.

Question 17 — L'URL sans route

Chemin suivi : vendor/laravel/framework/src/Illuminate/Routing/AbstractRouteCollection.php → méthode handleMatchedRoute.

Réponse : C'est AbstractRouteCollection::handleMatchedRoute qui lance une NotFoundHttpException lorsqu'aucune route ne correspond à l'URL.

Question 18 — Expérience : abort(403) (facultatif)

Chemin suivi : app/Http/Controllers/GameController.php et vendor/laravel/framework/src/Illuminate/Foundation/Exceptions/views/403.blade.php.

Réponse : C'est la page 403 par défaut de Laravel qui s'affiche, car nous n'avons pas créé resources/views/errors/403.blade.php : Laravel a donc pris la vue errors::403 dans son dossier interne.

Question 19 — Synthèse Lorsque l'application appelle abort(404) (via helpers.php → Application::abort) ou lorsqu'une URL ne correspond à aucune route (AbstractRouteCollection::handleMatchedRoute), Laravel lance une NotFoundHttpException. Cette exception est rattrapée par Handler::renderHttpException, qui appelle getHttpExceptionView pour construire le nom de vue errors::404. Grâce à RegisterErrorViewPaths::__invoke, Laravel cherche d'abord dans resources/views/errors/ avant son propre dossier interne, et affiche donc notre resources/views/errors/404.blade.php.

## Séance 3 — Sous le capot

### 1. Pourquoi utiliser `migrate:fresh --seed` plutôt que modifier directement la base ?
`migrate:fresh --seed` garantit que toute l'équipe et l'environnement de production partagent exactement le même schéma et les mêmes données de test de manière reproductible. Les migrations versionnent la structure de la base dans Git, et les seeders/factories permettent de repartir d'une base propre à tout moment.

### 2. Quelle est la différence entre une relation `BelongsTo` et `BelongsToMany` ?
- **`BelongsTo`** (plusieurs-à-un) : un jeu appartient à **une seule** catégorie (`games.category_id` référence `categories.id`).
- **`BelongsToMany`** (plusieurs-à-plusieurs) : un jeu peut être disponible sur **plusieurs** plateformes et une plateforme accueille **plusieurs** jeux. Cela nécessite une table pivot intermédiaire (`game_platform`) contenant `game_id` et `platform_id`.

### 3. À quoi sert `Game::findOrFail($id)` dans le contrôleur ?
`findOrFail($id)` recherche l'enregistrement correspondant à la clé primaire `$id`. Si le jeu n'existe pas en base de données (ex. `/game/999`), Eloquent lève automatiquement une `ModelNotFoundException` que Laravel transforme en réponse HTTP **404** (page d'erreur WishFlix).

### 4. Pourquoi doit-on remplacer `$game['title']` par `$game->title` dans Blade ?
Contrairement à un tableau PHP associatif, Eloquent retourne des **objets** (instances du modèle `App\Models\Game`) ou des `Collection` d'objets. On accède donc à leurs colonnes et à leurs relations comme des propriétés d'objet (`$game->title`, `$game->category->name`, `$game->platforms`).

### 5. Quel est l'intérêt de `recycle($categories)` dans `GameSeeder` ?
Sans `recycle()`, chaque appel à `Game::factory()` créerait une nouvelle catégorie aléatoire via `CategoryFactory`. `recycle($categories)` indique à la factory de réutiliser les catégories déjà créées par `CategorySeeder`.
