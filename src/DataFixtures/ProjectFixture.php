<?php

namespace App\DataFixtures;

use App\Entity\Project;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ProjectFixture extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $projetsData = [
            [
                'titre' => 'Application Web sur-mesure',
                'description' => 'Plateforme web avec gestion d\'utilisateurs, API RESTful et interface de gestion d\'administration.',
                'technologies' => 'Symfony, Doctrine, Bootstrap',
                'image' => 'default-project.jpg',
                'project_url' => 'https://github.com/balama/projet-symfony'
            ],
            [
                'titre' => 'Plateforme de Streaming Audio',
                'description' => 'Application dynamique d\'exploration musicale intégrant l\'API AudioContext et un lecteur interactif.',
                'technologies' => 'JavaScript, Next.js, API',
                'image' => 'default-project.jpg',
                'project_url' => 'https://github.com/balama/zikerea'
            ],
            [
                'titre' => 'Design System & Prototypage',
                'description' => 'Création de maquettes réactives et conception de chartes graphiques axées sur l\'expérience utilisateur.',
                'technologies' => 'Figma, UI/UX, Tailwind',
                'image' => 'default-project.jpg',
                'project_url' => 'https://figma.com/@balama'
            ]
        ];

        foreach ($projetsData as $data) {
            $project = new Project();
            $project->setTitle($data['titre']);
            $project->setDescription($data['description']);
            $project->setTechnologies($data['technologies']);
            $project->setImage($data['image']);
            $project->setProjectUrl($data['project_url']); // Remplace par setProjectUrl ou setUrl selon le nom exact de ton setter
            $manager->persist($project);
        }

        $manager->flush();
    }
}