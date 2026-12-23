<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Page « Commander un panier ».
 *
 * Elle affiche seulement le formulaire : les choix et le calcul du prix
 * sont gérés par le composant App\Twig\Components\CommandeForm.
 */
final class CommandeController extends AbstractController
{
    #[Route('/commande', name: 'app_commande')]
    public function index(): Response
    {
        return $this->render('commande/index.html.twig');
    }
}
