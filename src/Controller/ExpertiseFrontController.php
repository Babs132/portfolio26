<?php

namespace App\Controller;

use App\Entity\Expertise;
use App\Repository\ExpertiseRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ExpertiseFrontController extends AbstractController
{
    #[Route('/expertises', name: 'app_expertises')]
    public function index(ExpertiseRepository $expertiseRepository): Response
    {
        return $this->render('expertise/index.html.twig', [
            'expertises' => $expertiseRepository->findBy([], ['id' => 'ASC']),
        ]);
    }

    #[Route('/expertises/{id}', name: 'app_expertise_show', requirements: ['id' => '\d+'])]
    public function show(Expertise $expertise): Response
    {
        return $this->render('expertise/show.html.twig', [
            'expertise' => $expertise,
        ]);
    }
}