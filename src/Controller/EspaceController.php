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

        $items = [];

        foreach ($housings as $h) {
            $items[] = [
                'title' => $h->getTitle(),
                'rent'  => $h->getRent(),
                'city'  => $h->getCity(),
                'cp'    => $h->getCp() ?? '',
                'img'   => null,
                'url'   => $this->generateUrl('app_housing_show', ['id' => $h->getId()]),
            ];
        }

        foreach ($listEspace as $e) {
            $img = null;

            foreach ($e->getPhotoEspaces() as $photo) {
                if ($photo !== null) {
                    $img = $photo->getBase64Img();
                    break;
                }
            }

            $items[] = [
                'title' => $e->getTitreEsp(),
                'rent'  => $e->getTarif()?->getTarif(),
                'city'  => $e->getVilleEsp(),
                'cp'    => $e->getCpEsp(),
                'img'   => $img,
                'url'   => $this->generateUrl('espace', ['id' => $e->getId()]),
            ];
        }

        return $this->render('espace/index.html.twig', [
            'items' => $items,
            'page' => $page
        ]);
    }

    #[Route('/espace/{id}', name: 'espace', requirements: ['id' => '\d+'])]
    public function show(Espace $espace): Response
    {
        return $this->render('espace/show.html.twig', ['espace' => $espace]);
    }
}
