<?php

namespace App\Controller;

use App\Entity\Housing;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class SpaceController extends AbstractController
{
    #[Route('/espace/proposer', name: 'app_space_create')]
    public function propose(Request $request, EntityManagerInterface $em): Response
    {
        if ($request->isMethod('POST')) {
            $housing = new Housing();

            $title       = trim((string) $request->request->get('title', ''));
            $city        = trim((string) $request->request->get('city', ''));
            $address     = trim((string) $request->request->get('address', ''));
            $rent        = (int) $request->request->get('rent', 0);
            $type        = trim((string) $request->request->get('type', ''));
            $maxColoc    = (int) $request->request->get('max_coloc', 1);
            $fromRaw     = (string) $request->request->get('available_from', '');
            $toRaw       = (string) $request->request->get('available_to', '');
            $description = trim((string) $request->request->get('description', ''));

            // amenities : si vous mettez des checkbox name="amenities[]"
            $amenities = $request->request->all('amenities');
            if (!is_array($amenities) || count($amenities) === 0) {
                $amenities = null;
            }

            $fromDate = $fromRaw !== '' ? \DateTime::createFromFormat('Y-m-d', $fromRaw) : null;
            $toDate   = $toRaw !== '' ? \DateTime::createFromFormat('Y-m-d', $toRaw) : null;

            $housing->setTitle($title);
            $housing->setCity($city);
            $housing->setAddress($address);
            $housing->setRent($rent);
            $housing->setType($type);
            $housing->setMaxColoc($maxColoc);

            // NOT NULL en BDD
            $housing->setAvailableFrom($fromDate ?: new \DateTime());

            $housing->setAvailableTo($toDate ?: null);
            $housing->setDescription($description !== '' ? $description : null);
            $housing->setAmenities($amenities);

            $em->persist($housing);
            $em->flush();

            $this->addFlash('success', 'Annonce publiée avec succès.');
            return $this->redirectToRoute('app_space_create');
        }

        return $this->render('space/propose.html.twig');
    }
}

