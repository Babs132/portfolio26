<?php

namespace App\Controller;

use App\Repository\ExpertiseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ExpertiseFrontController extends AbstractController
{
    #[Route('/expertise', name: 'app_expertise_index')]
    public function index(ExpertiseRepository $expertiseRepository): Response
    {
        return $this->render('expertise/index.html.twig', [
            'expertises' => $expertiseRepository->findAll(),
        ]);
    }

    #[Route('/expertise/{id}', name: 'app_expertise_show')]
    public function show(int $id, ExpertiseRepository $expertiseRepository): Response
    {
        $expertise = $expertiseRepository->find($id);

        if (!$expertise) {
            throw $this->createNotFoundException('Expertise non trouvée');
        }

        return $this->render('expertise/show.html.twig', [
            'expertise' => $expertise,
        ]);
    }
}