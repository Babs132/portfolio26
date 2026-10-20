<?php

namespace App\Controller\Admin;

use App\Entity\Service;
use EasyCorp\Bundle\EasyAdminBundle\Config\Crud;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Field\ChoiceField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IdField;
use EasyCorp\Bundle\EasyAdminBundle\Field\IntegerField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextareaField;
use EasyCorp\Bundle\EasyAdminBundle\Field\TextField;

class ServiceCrudController extends AbstractCrudController
{
    public static function getEntityFqcn(): string
    {
        return Service::class;
    }

    public function configureCrud(Crud $crud): Crud
    {
        return $crud
            ->setEntityLabelInSingular('Service')
            ->setEntityLabelInPlural('Services / Compétences')
            ->setDefaultSort(['position' => 'ASC']);
    }

    public function configureFields(string $pageName): iterable
    {
        return [
            IdField::new('id')->hideOnForm(),
            TextField::new('title', 'Titre du service'),
            TextareaField::new('description', 'Description'),
            TextField::new('badgeText', 'Texte du Badge (ex: ROBUSTE)'),
            ChoiceField::new('badgeColor', 'Couleur du Badge')->setChoices([
                'Bleu clair (Info)' => 'info',
                'Vert (Success)' => 'success',
                'Jaune (Warning)' => 'warning',
                'Blanc' => 'light',
            ]),
            TextField::new('icon', 'Icône Bootstrap (ex: bi-code-square)'),
            IntegerField::new('position', 'Ordre d\'affichage'),
        ];
    }
}