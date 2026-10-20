<?php

namespace App\Controller;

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
}