<?php

namespace App\Controller;

use App\Entity\Espace;
use App\Entity\Utilisateur;
use App\Repository\TarifRepository;
use App\Repository\TypeEspaceRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SpaceController extends AbstractController
{
    #[Route('/espace/proposer', name: 'app_space_create')]
    public function propose(
        Request $request,
        EntityManagerInterface $em,
        TypeEspaceRepository $typeEspaceRepository,
        TarifRepository $tarifRepository
    ): Response {
        if ($request->isMethod('POST')) {

            $user = $this->getUser();
            if (!$user instanceof Utilisateur) {
                $this->addFlash('danger', 'Vous devez être connecté pour publier une annonce.');
                return $this->redirectToRoute('app_login');
            }

            $titre   = trim((string) $request->request->get('title', ''));
            $ville   = trim((string) $request->request->get('city', ''));
            $adresse = trim((string) $request->request->get('address', ''));
            $cp      = trim((string) $request->request->get('cp', ''));

            $typeEspaceId = (int) $request->request->get('type_espace_id', 0);
            $tarifId      = (int) $request->request->get('tarif_id', 0);

            $typeEspace = $typeEspaceId > 0 ? $typeEspaceRepository->find($typeEspaceId) : null;
            $tarif      = $tarifId > 0 ? $tarifRepository->find($tarifId) : null;

            if ($titre === '' || $ville === '' || $adresse === '' || $cp === '' || !$typeEspace || !$tarif) {
                $this->addFlash('danger', 'Veuillez remplir tous les champs obligatoires (dont Type et Tarif).');
                return $this->redirectToRoute('app_space_create');
            }

            $espace = new Espace();
            $espace->setTitreEsp($titre);
            $espace->setVilleEsp($ville);
            $espace->setAdresseEsp($adresse);
            $espace->setCpEsp($cp);
            $espace->setTypeEspace($typeEspace);
            $espace->setTarif($tarif);

            $user->addEspace($espace);

            $em->persist($espace);
            $em->persist($user);
            $em->flush();

            $this->addFlash('success', 'Annonce publiée avec succès.');
            return $this->redirectToRoute('app_space_create');
        }

        return $this->render('space/propose.html.twig');
    }
}

