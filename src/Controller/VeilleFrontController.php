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
            'veilles' => $veilleRepository->findAll(),
        ]);
    }
}