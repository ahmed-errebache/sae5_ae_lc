<?php

namespace App;

use Symfony\Bundle\FrameworkBundle\Kernel\MicroKernelTrait;
use Symfony\Component\HttpKernel\Kernel as BaseKernel;

/**
 * Le cœur de l'application : charge les bundles et la configuration du dossier config/.
 */
class Kernel extends BaseKernel
{
    use MicroKernelTrait;
}
