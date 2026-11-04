<?php

namespace App\Controller;

use App\Repository\ProjectRepository;
use App\Repository\ServiceRepository;
use App\Repository\VeilleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route; // Importation corrigée

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        ProjectRepository $projectRepository,
        ServiceRepository $serviceRepository,
        VeilleRepository $veilleRepository
    ): Response {
        return $this->render('home/index.html.twig', [
            'carouselProjects' => $projectRepository->findBy([], ['id' => 'DESC'], 5),
            'projets'          => $projectRepository->findBy([], ['id' => 'DESC'], 6),
            'services'         => $serviceRepository->findAll(),
            'veilles'          => $veilleRepository->findBy([], ['id' => 'DESC'], 3),
        ]);
    }
}