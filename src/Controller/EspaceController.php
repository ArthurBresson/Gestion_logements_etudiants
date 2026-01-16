<?php

namespace App\Controller;

use App\Entity\Espace;
use App\Form\EspaceType;
use App\Repository\EspaceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Attribute\MapQueryParameter;
use Symfony\Component\Routing\Attribute\Route;

final class EspaceController extends AbstractController
{
    #[Route('/espace', name: 'app_espace')]
    public function index(
        EspaceRepository $espaceRepo,
        #[MapQueryParameter] string $search = '',
        #[MapQueryParameter] int $page = 1
    ): Response
    {
        $limit = 18;
        $offset = ($page - 1) * $limit;

        $listEspace = $espaceRepo->search($search, $limit, $offset);

        return $this->render('espace/index.html.twig', [
            'espaces' => $listEspace,
            'page' => $page,
        ]);
    }

    #[Route('/espace/{id}', name: 'espace', requirements: ['id' => '\d+'])]
    public function show(Espace $espace): Response
    {
        return $this->render('espace/show.html.twig', ['espace' => $espace]);
    }
    #[Route('/espace/ajouter', name: 'app_espace_create')]
    public function create(Request $request, EntityManagerInterface $em): Response
    {
        $espace = new Espace();

        $espace->setDatePubliEsp(new \DateTime());

        $form = $this->createForm(EspaceType::class, $espace);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($espace);
            $em->flush();

            $this->addFlash('success', 'Votre logement a été ajouté avec succès !');

            return $this->redirectToRoute('espace', ['id' => $espace->getId()]);
        }

        return $this->render('espace/ajouter.html.twig', [
            'form' => $form->createView(),
        ]);
    }

    #[Route('/espace/{id}/modifier', name: 'app_espace_edit', requirements: ['id' => '\d+'])]
    public function edit(Espace $espace, Request $request, EntityManagerInterface $em): Response
    {
        $form = $this->createForm(EspaceType::class, $espace);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            $this->addFlash('success', 'Logement modifié avec succès !');

            return $this->redirectToRoute('espace', ['id' => $espace->getId()]);
        }

        return $this->render('espace/modifier.html.twig', ['form' => $form->createView(), 'espace' => $espace]);
    }
}
