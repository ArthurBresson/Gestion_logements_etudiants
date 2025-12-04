<?php

namespace App\Controller;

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
}
