<?php

namespace App\Controller\Admin;

use App\Entity\Expertise;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\ImageField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ExpertiseCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Expertise::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Expertise')
            ->setEntityLabelInPlural('Expertises')
            ->setPageTitle('index', 'Gestion des Expertises')
            ->setPageTitle('new', 'Ajouter une expertise')
            ->setPageTitle('edit', 'Modifier l\'expertise');
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('title', 'Titre de l\'expertise'),
            TextareaField::new('description', 'Description'),
            TextField::new('badgeText', 'Badge (ex: ROBUSTE, MODERNE)')->hideOnIndex(),
            ChoiceField::new('badgeColor', 'Couleur du Badge')->setChoices([
                'Bleu clair (Info)' => 'info',
                'Vert (Success)' => 'success',
                'Jaune (Warning)' => 'warning',
                'Bleu (Primary)' => 'primary',
            ])->hideOnIndex(),
            TextField::new('icon', 'Icône Bootstrap (ex: bi-code-square, bi-palette)'),
            ImageField::new('image', 'Photo / Illustration')
                ->setBasePath('uploads/projets/')
                ->setUploadDir('public/uploads/projets/')
                ->setUploadedFileNamePattern('[randomhash].[extension]')
                ->setRequired(false),
        ];
    }
}