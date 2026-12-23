<?php

// Point d'entrée unique de l'application : nginx envoie ici toutes les demandes de pages.
// Ce fichier démarre Symfony, qui cherche ensuite le contrôleur correspondant à l'adresse.

use App\Kernel;

require_once dirname(__DIR__).'/vendor/autoload_runtime.php';

return static function (array $context) {
    return new Kernel($context['APP_ENV'], (bool) $context['APP_DEBUG']);
};
