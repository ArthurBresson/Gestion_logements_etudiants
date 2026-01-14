<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PhotoEspaceController extends AbstractController
{
    #[Route('/photo/espace', name: 'app_photo_espace')]
    public function index(): Response
    {
        return $this->render('photo_espace/index.html.twig', [
            'controller_name' => 'PhotoEspaceController',
        ]);
    }
}
