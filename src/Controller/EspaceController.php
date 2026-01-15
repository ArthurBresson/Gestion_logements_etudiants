<?php

namespace App\Controller;

use App\Entity\Espace;
use App\Repository\EspaceRepository;
use App\Repository\HousingRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class EspaceController extends AbstractController
{
    #[Route('/espace', name: 'app_espace')]
    public function index(
        EspaceRepository $espaceRepo,
        HousingRepository $housingRepo,
        #[MapQueryParameter] string $search = '',
        #[MapQueryParameter] int $page = 1
    ): Response
    {
        $limit = 18;
        $offset = ($page - 1) * $limit;

        $listEspace = $espaceRepo->search($search, $limit, $offset);
        $housings = $housingRepo->search($search, $limit, $offset);

        return $this->render('espace/index.html.twig', [
            'espaces' => $listEspace,
            'housings' => $housings,
            'page' => $page
        ]);
    }

    #[Route('/espace/{id}', name: 'espace', requirements: ['id' => '\d+'])]
    public function show(Espace $espace): Response
    {
        return $this->render('espace/show.html.twig', ['espace' => $espace]);
    }
}
