<?php

namespace App\Controller;

use App\Entity\Espace;
use App\Repository\EspaceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class EspaceController extends AbstractController
{
    #[Route('/espace', name: 'app_espace')]
    public function index(EspaceRepository $espaceRepo, #[MapQueryParameter] string $search = ''): Response
    {
        $listEspace = $espaceRepo->search($search);

        return $this->render('espace/index.html.twig', ['espaces' => $listEspace]);
    }

    #[Route('/espace/{id}', name: 'espace', requirements: ['id' => '\d+'])]
    public function show(Espace $espace): Response
    {
        return $this->render('espace/show.html.twig', ['espace' => $espace]);
    }
}
