<?php

class Autoloader
{
    public static function register()
    {
        spl_autoload_register(function ($class) {
            $file = __DIR__ . '/' . str_replace('\\', '/', $class) . '.php';

            if (file_exists($file)) {
                require $file;
            }
        });
    }
}

/*class Autoloader
{
    public static function register()
    {
        spl_autoload_register([__CLASS__, 'autoload']);
    }

    public static function autoload($class)
    {
        $class = str_replace(__NAMESPACE__ . '\\', '', $class);
        $class = str_replace('\\', '/', $class);

        $file = __DIR__ . '/' . $class . '.php';

        if (file_exists($file)) {
            require $file;
        }
    }
}*/


/*Ton autoloader fait :

enlève applicationMVC\
→ Controllers\HomeController

remplace \ par /
→ Controllers/HomeController

ajoute .php + racine
→ application-MVC/Controllers/HomeController.php

👉 C’est EXACTEMENT ton fichier.
👉 Donc : autoload OK ✅*/
