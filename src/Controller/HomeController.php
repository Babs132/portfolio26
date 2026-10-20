<?php

namespace App\Controller;

use App\Repository\ProjectRepository;
use App\Repository\ServiceRepository;
use App\Repository\VeilleRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(
        ServiceRepository $serviceRepository,
        VeilleRepository $veilleRepository,
        ProjectRepository $projectRepository
    ): Response {
        return $this->render('home/index.html.twig', [
            'services' => $serviceRepository->findBy([], ['position' => 'ASC']),
            'veilles'  => $veilleRepository->findBy([], ['createdAt' => 'DESC'], 3),
            'projets'  => $projectRepository->findBy([], ['id' => 'DESC'], 3),
        ]);
    }
}