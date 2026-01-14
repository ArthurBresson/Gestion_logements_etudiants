<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PhotoEspaceController extends AbstractController
{
    #[Route('/espace/{id}/ajouter-photo', name: 'app_photo_add')]
    public function add(): Response
    {
        return $this->render('photo_espace/add.html.twig', [
            'controller_name' => 'PhotoEspaceController',
        ]);
    }
}
