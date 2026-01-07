<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SpaceController extends AbstractController
{
    #[Route('/espace/proposer', name: 'app_space_create')]
    public function propose(): Response
    {
        return $this->render('space/propose.html.twig', [
            'controller_name' => 'SpaceController',
        ]);
    }
}

