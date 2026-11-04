<?php

namespace App\Controller\Admin;

use App\Entity\Project;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextEditorField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ProjectCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Project::class;
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            TextField::new('title', 'Titre du projet'),
            TextField::new('technologies', 'Technologies'),
            TextEditorField::new('description', 'Description'),
            // Remplacement de 'image' par 'coverImage' pour correspondre à l'entité
            ImageField::new('coverImage', 'Image du projet')
                ->setBasePath('uploads/projets')
                ->setUploadDir('public/uploads/projets')
                ->setUploadedFileNamePattern('[randomhash].[extension]')
                ->setRequired(false),
        ];
    }
}