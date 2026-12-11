<?php

namespace App\Controller;

use App\Entity\Project;
use App\Repository\ProjectRepository;
use Symfony\Bridge\Doctrine\Attribute\MapEntity;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ProjectController extends AbstractController
{
    #[Route('/projets', name: 'project_index')]
    public function index(ProjectRepository $projectRepository): Response
    {
        $projects = $projectRepository->findAll();

        return $this->render('project/index.html.twig', [
            'projects' => $projects,
        ]);
    }

    #[Route('/projet/{slug}', name: 'project_show', requirements: ['slug' => '[^/]+'])]
    public function show(
        #[MapEntity(mapping: ['slug' => 'slug'])]
        ?Project $project,
        string $slug,
        ProjectRepository $projectRepository
    ): Response {
        $project ??= $projectRepository->findOneBy(['slug' => urldecode($slug)]);

        if (!$project) {
            throw $this->createNotFoundException('Projet introuvable.');
        }

        return $this->render('project/show.html.twig', [
            'project' => $project,
        ]);
    }
}