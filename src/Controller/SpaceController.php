<?php

namespace App\Controller;

use App\Entity\Commodite;
use App\Entity\Housing;
use App\Repository\CommoditeRepository;
use App\Repository\HousingRepository;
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
        TypeEspaceRepository $typeEspaceRepo,
        TarifRepository $tarifRepo,
        CommoditeRepository $commoditeRepo,
    ): Response {
        if ($request->isMethod('POST')) {
            $user = $this->getUser();

            if (!$user instanceof \App\Entity\Utilisateur) {
                $this->addFlash('danger', 'Vous devez être connecté pour publier une annonce.');

                return $this->redirectToRoute('app_login');
            }

            $housing = new Housing();
            $housing->setOwner($user);

            $title = trim((string) $request->request->get('title', ''));
            $city = trim((string) $request->request->get('city', ''));
            $address = trim((string) $request->request->get('address', ''));
            $cp = trim((string) $request->request->get('cp', ''));
            $rent = (int) $request->request->get('rent', 0);
            $type = trim((string) $request->request->get('type', ''));
            $maxColoc = (int) $request->request->get('max_coloc', 1);
            $fromRaw = (string) $request->request->get('available_from', '');
            $toRaw = (string) $request->request->get('available_to', '');
            $description = trim((string) $request->request->get('description', ''));

            if ('' === $type) {
                $typeId = (int) $request->request->get('type_espace_id', 0);
                if ($typeId > 0) {
                    $typeEntity = $typeEspaceRepo->find($typeId);
                    if ($typeEntity) {
                        $type = (string) $typeEntity->getTpEspLib();
                    }
                }
            }

            $amenities = $request->request->all('amenities');

            if (!is_array($amenities) || 0 === count($amenities)) {
                $amenities = $request->request->all('commodites');
            }

            if (is_array($amenities)) {
                $amenities = array_values(array_filter(array_map('trim', $amenities)));
                $amenities = count($amenities) > 0 ? $amenities : null;
            } else {
                $amenities = null;
            }

            $fromDate = '' !== $fromRaw ? \DateTime::createFromFormat('Y-m-d', $fromRaw) : null;
            $toDate = '' !== $toRaw ? \DateTime::createFromFormat('Y-m-d', $toRaw) : null;

            $housing->setTitle($title);
            $housing->setCity($city);
            $housing->setAddress($address);
            $housing->setCp('' !== $cp ? $cp : null);
            $housing->setRent($rent);
            $housing->setType($type);
            $housing->setMaxColoc($maxColoc);

            $housing->setAvailableFrom($fromDate ?: new \DateTime());
            $housing->setAvailableTo($toDate ?: null);
            $housing->setDescription('' !== $description ? $description : null);
            $housing->setAmenities($amenities);

            $em->persist($housing);
            $em->flush();

            $this->addFlash('success', 'Annonce publiée avec succès.');

            return $this->redirectToRoute('app_space_create');
        }

        return $this->render('space/propose.html.twig', [
            'typeEspaces' => $typeEspaceRepo->findAll(),
            'tarifs' => $tarifRepo->findAll(),
            'commodites' => $commoditeRepo->findAll(),
            'commoditesFixed' => Commodite::LISTE,
        ]);
    }

    #[Route('/espace/mes-logements', name: 'app_space_manage')]
    public function manage(HousingRepository $housingRepo): Response
    {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Utilisateur) {
            $this->addFlash('danger', 'Vous devez être connecté pour accéder à cette page.');

            return $this->redirectToRoute('app_login');
        }

        $housings = $housingRepo->findBy(['owner' => $user], ['id' => 'DESC']);

        return $this->render('space/manage.html.twig', [
            'housings' => $housings,
        ]);
    }

    #[Route('/logement/{id}', name: 'app_housing_show', requirements: ['id' => '\d+'], methods: ['GET'])]
    public function showHousing(Housing $housing): Response
    {
        return $this->render('housing/show.html.twig', [
            'housing' => $housing,
        ]);
    }

        #[Route('/espace/modifier/{id}', name: 'app_space_edit', methods: ['GET', 'POST'])]
    public function edit(
        Request $request,
        EntityManagerInterface $em,
        Housing $housing,
        TypeEspaceRepository $typeEspaceRepo,
    ): Response {
        $user = $this->getUser();

        if ($housing->getOwner() !== $user && !$this->isGranted('ROLE_ADMIN')) {
            throw $this->createAccessDeniedException('Accès interdit.');
        }

        if (!$user instanceof \App\Entity\Utilisateur) {
            $this->addFlash('danger', 'Vous devez être connecté.');

            return $this->redirectToRoute('app_login');
        }

        if ($housing->getOwner() !== $user) {
            throw $this->createAccessDeniedException('Accès interdit.');
        }

        if ($request->isMethod('POST')) {
            $title = trim((string) $request->request->get('title', ''));
            $city = trim((string) $request->request->get('city', ''));
            $address = trim((string) $request->request->get('address', ''));
            $cp = trim((string) $request->request->get('cp', ''));
            $rent = (int) $request->request->get('rent', 0);
            $description = trim((string) $request->request->get('description', ''));

            // Type: on accepte soit "type" (string), soit "type_espace_id" (select)
            $type = trim((string) $request->request->get('type', ''));
            if ('' === $type) {
                $typeId = (int) $request->request->get('type_espace_id', 0);
                if ($typeId > 0) {
                    $typeEntity = $typeEspaceRepo->find($typeId);
                    if ($typeEntity) {
                        $type = (string) $typeEntity->getTpEspLib();
                    }
                }
            }

            $amenities = $request->request->all('amenities');
            if (!is_array($amenities) || 0 === count($amenities)) {
                $amenities = $request->request->all('commodites');
            }

            if (is_array($amenities)) {
                $amenities = array_values(array_filter(array_map('trim', $amenities)));
                $amenities = count($amenities) > 0 ? $amenities : null;
            } else {
                $amenities = null;
            }

            $housing->setTitle($title);
            $housing->setCity($city);
            $housing->setAddress($address);
            $housing->setCp('' !== $cp ? $cp : null);
            $housing->setRent($rent);
            $housing->setType($type);
            $housing->setAmenities($amenities);
            $housing->setDescription($description);

            $em->flush();

            $this->addFlash('success', 'Annonce modifiée avec succès.');

            return $this->redirectToRoute('app_space_manage');
        }

        return $this->render('space/propose.html.twig', [
            'housing' => $housing,
            'typeEspaces' => $typeEspaceRepo->findAll(),
            'commoditesFixed' => Commodite::LISTE,
        ]);
    }

    #[Route('/espace/supprimer/{id}', name: 'app_space_delete', methods: ['POST'])]
    public function delete(
        Request $request,
        EntityManagerInterface $em,
        Housing $housing,
    ): Response {
        $user = $this->getUser();

        if (!$user instanceof \App\Entity\Utilisateur) {
            $this->addFlash('danger', 'Vous devez être connecté.');

            return $this->redirectToRoute('app_login');
        }

        if ($housing->getOwner() !== $user) {
            throw $this->createAccessDeniedException('Accès interdit.');
        }

        $token = (string) $request->request->get('_token', '');
        if (!$this->isCsrfTokenValid('delete_housing_'.$housing->getId(), $token)) {
            $this->addFlash('danger', 'Token CSRF invalide.');

            return $this->redirectToRoute('app_space_manage');
        }

        $em->remove($housing);
        $em->flush();

        $this->addFlash('success', 'Annonce supprimée avec succès.');

        return $this->redirectToRoute('app_space_manage');
    }
}
