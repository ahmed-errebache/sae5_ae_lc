<?php

namespace App\Controller;

use App\Entity\Jardin;
use App\Entity\PointDepot;
use App\Repository\JardinRepository;
use App\Repository\PointDepotRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

/**
 * Page « Points de dépôt » : les lieux de retrait des paniers, sur une carte et dans une liste.
 */
final class CarteController extends AbstractController
{
    #[Route('/carte', name: 'app_carte')]
    public function index(JardinRepository $jardinRepository, PointDepotRepository $pointDepotRepository): Response
    {
        $depots = [];

        // Un lieu sans position ne peut pas être placé sur la carte
        foreach ($jardinRepository->findAll() as $jardin) {
            if ($jardin->getLatitude() !== null && $jardin->getLongitude() !== null) {
                $depots[] = $this->decrireJardin($jardin);
            }
        }

        foreach ($pointDepotRepository->findPourLePublic() as $depot) {
            if ($depot->getLatitude() !== null && $depot->getLongitude() !== null) {
                $depots[] = $this->decrireDepot($depot);
            }
        }

        return $this->render('carte/index.html.twig', [
            'depots' => $depots,
        ]);
    }

    /*
     * Les deux méthodes suivantes choisissent les informations envoyées au navigateur.
     * Le reste (code d'accès, référent, notes internes…) ne doit pas quitter le serveur.
     */

    private function decrireJardin(Jardin $jardin): array
    {
        return [
            'nom' => $jardin->getNomCommercial(),
            'categorie' => 'jardin',
            'lat' => (float) $jardin->getLatitude(),
            'lng' => (float) $jardin->getLongitude(),
            'adresse' => $jardin->getAdresse().', '.$jardin->getVille(),
            'creneaux' => null,
            'mention' => null,
            'complet' => false,
        ];
    }

    private function decrireDepot(PointDepot $depot): array
    {
        return [
            'nom' => $depot->getNom(),
            'categorie' => $depot->getCategorie()->value,
            'lat' => (float) $depot->getLatitude(),
            'lng' => (float) $depot->getLongitude(),
            'adresse' => $depot->getAdresse().', '.$depot->getVille(),
            'creneaux' => $depot->getCreneaux(),
            'mention' => $depot->getMentionReservation(),
            'complet' => $depot->isComplet(),
        ];
    }
}
