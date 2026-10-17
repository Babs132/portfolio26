<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpKernel\Exception\NotFoundHttpException;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/expertise')]
final class ExpertiseController extends AbstractController
{
    private array $expertises = [
        'backend' => [
            'title' => 'Développement Back-End',
            'category' => 'Symfony & PHP',
            'image' => 'https://images.unsplash.com/photo-1555066931-4365d14bab8c?q=80&w=1200&auto=format&fit=crop',
            'description' => 'Conception d\'applications web robustes et sécurisées avec Symfony, Doctrine ORM et APIs RESTful.',
            'skills' => ['Symfony 7', 'PHP 8', 'Doctrine ORM', 'MySQL', 'API REST', 'Docker']
        ],
        'frontend' => [
            'title' => 'UI/UX & Front-End',
            'category' => 'Design & Intégration',
            'image' => 'https://images.unsplash.com/photo-1581291518857-4e27b48ff24e?q=80&w=1200&auto=format&fit=crop',
            'description' => 'Intégration d\'interfaces élégantes, réactives et accessibles avec JavaScript, Twig, Bootstrap et Tailwind.',
            'skills' => ['JavaScript', 'Twig', 'Bootstrap 5', 'Tailwind CSS', 'Figma']
        ],
        'cms' => [
            'title' => 'WordPress & CMS',
            'category' => 'CMS & Sur-Mesure',
            'image' => 'https://images.unsplash.com/photo-1507238691740-187a5b1d37b8?q=80&w=1200&auto=format&fit=crop',
            'description' => 'Développement de thèmes sur-mesure, extensions PHP personnalisées (ACF, CPT) et sites vitrines.',
            'skills' => ['WordPress', 'ACF Pro', 'CPT UI', 'Elementor', 'WooCommerce']
        ],
    ];

    #[Route('', name: 'app_expertise')]
    public function index(): Response
    {
        return $this->render('expertise/index.html.twig', [
            'expertises' => $this->expertises,
        ]);
    }

    #[Route('/{slug}', name: 'app_expertise_show')]
    public function show(string $slug): Response
    {
        if (!isset($this->expertises[$slug])) {
            throw new NotFoundHttpException('L\'expertise demandée n\'existe pas.');
        }

        return $this->render('expertise/show.html.twig', [
            'expertise' => $this->expertises[$slug],
        ]);
    }
}