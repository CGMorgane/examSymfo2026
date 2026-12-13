<?php

namespace App\Controller;

use App\Entity\Voiture;
use App\Repository\VoitureRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Form\VoitureType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Component\HttpFoundation\File\Exception\FileException;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\String\Slugger\SluggerInterface;
use App\Entity\Image;
use Symfony\Component\HttpFoundation\File\UploadedFile;

final class VoitureController extends AbstractController
{
    /**
     * Affiche la liste des voitures à vendre
     *
     * @param VoitureRepository $voitureRepository
     * @return Response
     */
    #[Route('/vente', name: 'app_vente')]
    public function index(VoitureRepository $voitureRepository): Response
    {
        $voitures = $voitureRepository->findAll();
        return $this->render('voiture/index.html.twig', [
            
            'voitures' => $voitures,
        ]);
    }
    /**
     * Affiche les détails d'une voiture avec sa galerie
     * La voiture est automatiquement récupérée grâce à l'id du l'URL
     *
     * @param Voiture $voiture
     * @return Response
     */
    #[Route('/vente/{id}', name: 'app_voiture_show', requirements: ['id' => '\d+'])]
    public function show(Voiture $voiture): Response
    {
        return $this->render('voiture/show.html.twig', [
            'voiture' => $voiture,
        ]);
    }

    /**
     * Affiche et traite le formulaire d'ajout d'une voiture.
     * Enregistre l'image de couverture, les images de la galerie ouis la voiture.
     *
     * @param Request $request
     * @param EntityManagerInterface $manager
     * @param SluggerInterface $slugger
     * @return Response
     */
    #[Route('/vente/nouvelle', name: 'app_voiture_new')]
    public function new(Request $request, EntityManagerInterface $manager, SluggerInterface $slugger): Response
    {
        $voiture = new Voiture();
        $form = $this->createForm(VoitureType::class, $voiture);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            try {
                // 1. L'image de couverture
                $couverture = $form->get('imageCouverture')->getData();
                $voiture->setImageCouverture($this->uploaderImage($couverture, $slugger));

                // 2. Les images de la galerie (une par une)
                $fichiersGalerie = $form->get('galerie')->getData();

                foreach ($fichiersGalerie as $fichierGalerie) {
                    $image = new Image();
                    $image->setUrl($this->uploaderImage($fichierGalerie, $slugger));
                    $voiture->addImage($image);
                    $manager->persist($image);
                }
            } catch (FileException $e) {
                $this->addFlash('danger', "Une image n'a pas pu être enregistrée.");
                return $this->redirectToRoute('app_voiture_new');
            }

            // 3. On enregistre la voiture
            $manager->persist($voiture);
            $manager->flush();

            $this->addFlash('success', "La voiture {$voiture->getMarque()} {$voiture->getModele()} a bien été ajoutée.");

            return $this->redirectToRoute('app_voiture_show', ['id' => $voiture->getId()]);
        }

        return $this->render('voiture/new.html.twig', [
            'form' => $form,
        ]);
    }

    /**
     * Enregistre une image envoyée dans public/uploads/voitures
     * avec nom propre unique
     *
     * @param UploadedFile $fichier
     * @param SluggerInterface $slugger
     * @return string
     */
    private function uploaderImage(UploadedFile $fichier, SluggerInterface $slugger): string
    {
        $nomOriginal = pathinfo($fichier->getClientOriginalName(), PATHINFO_FILENAME);
        $nomPropre = $slugger->slug($nomOriginal)->lower();
        $nouveauNom = $nomPropre . '-' . uniqid() . '.' . $fichier->guessExtension();

        $fichier->move($this->getParameter('voitures_directory'), $nouveauNom);

        return $nouveauNom;
    }
}
