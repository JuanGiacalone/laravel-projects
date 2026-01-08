composer create-project laravel/laravel my-laravel

php artisan serve

php artisan make:Controller UserController

php artisan make:Model Teacher

php artisan db:seed

php artisan db:seed --class=Course

php artisan migrate

php artisan make:migration demo

php artisan migrate:refresh

php artisan make:resource room

php artisan make:controller BookController --resource --model=Book

php artisan route:list

php artisan route:list –path=api/account


Laravel Structure: An Overview:

Laravel follows a well-structured architecture that makes it easy to organize your code. The key components include:

    App Directory: This directory houses your application's code, including controllers, models, and views.

    Bootstrap Directory: Contains the framework initialization and configuration files.

    Config Directory: Configuration files for various components of your application, such as database connections and services.

    Database Directory: Includes database migrations and seeds.

    Public Directory: The web server serves the contents of this directory. It typically contains assets like CSS, JavaScript, and image files.

    Resources Directory: Holds views, language files, and other resources.

    Routes Directory: Defines the routes for your application, specifying URLs and their corresponding controllers and actions.

    Storage Directory: Laravel stores generated files, logs, and other runtime data here.

    Tests Directory: This directory is where you can write and run your application's tests.

    Vendor Directory: Composer manages your project's dependencies, and they are stored in this directory.