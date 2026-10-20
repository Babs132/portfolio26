<?php

namespace App\Controller;

use App\Repository\VeilleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class VeilleFrontController extends AbstractController
{
    #[Route('/veille', name: 'app_veille')]
    public function index(VeilleRepository $veilleRepository): Response
    {
        return $this->render('veille/index.html.twig', [
            'veilles' => $veilleRepository->findBy([], ['createdAt' => 'DESC']),
        ]);
    }

    #[Route('/veille/{slug}', name: 'app_veille_show')]
    public function show(string $slug, VeilleRepository $veilleRepository): Response
    {
        // Cherche par slug, ou par ID si le slug transmis est un nombre
        $veille = $veilleRepository->findOneBy(['slug' => $slug]);

        if (!$veille && ctype_digit($slug)) {
            $veille = $veilleRepository->find($slug);
        }

        if (!$veille) {
            throw $this->createNotFoundException('Cet article de veille est introuvable.');
        }

        return $this->render('veille/show.html.twig', [
            'veille' => $veille,
        ]);
    }
}