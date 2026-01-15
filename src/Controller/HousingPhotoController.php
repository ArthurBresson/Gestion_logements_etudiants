<?php

namespace App\Controller;

use App\Entity\Housing;
use App\Entity\HousingPhoto;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HousingPhotoController extends AbstractController
{
    #[Route('/logement/{id}/photo/ajouter', name: 'app_housing_photo_add')]
    public function add(
        Housing $housing,
        Request $request,
        EntityManagerInterface $em
    ): Response
    {

        if ($housing->getOwner() !== $this->getUser()) {
            throw $this->createAccessDeniedException();
        }


        if ($request->isMethod('POST')) {
            $file = $request->files->get('photo');

            if ($file) {
                $photo = new HousingPhoto();
                $photo->setNom($file->getClientOriginalName());


                $photo->setImage(base64_encode(file_get_contents($file->getPathname())));


                $photo->setHousing($housing);
                $housing->addPhoto($photo);

                // 💾 persist + flush
                $em->persist($photo);
                $em->flush();

                $this->addFlash('success', 'Photo ajoutée avec succès.');

                return $this->redirectToRoute('app_housing_show', [
                    'id' => $housing->getId()
                ]);
            }
        }


        return $this->render('housing/photo_add.html.twig', [
            'housing' => $housing
        ]);
    }
}
