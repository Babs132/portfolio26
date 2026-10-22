<?php

namespace App\Controller\Admin;

use App\Entity\Expertise;
use App\Entity\Project;
use App\Entity\Veille;
use App\Entity\ContactMessage;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        $adminUrlGenerator = $this->container->get(AdminUrlGenerator::class);
        return $this->redirect($adminUrlGenerator->setController(ProjectCrudController::class)->generateUrl());
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Portfolio Administration');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');

        yield MenuItem::section('GESTION DU PORTFOLIO');
        
        yield MenuItem::linkToRoute('Projets', 'fa fa-folder', 'admin_project_index');
        yield MenuItem::linkToRoute('Veille Technologique', 'fa fa-newspaper', 'admin_veille_index');
        yield MenuItem::linkToRoute('Expertises', 'fa fa-wrench', 'admin_expertise_index');
        yield MenuItem::linkToRoute('Messages', 'fa fa-envelope', 'admin_contact_message_index');

        yield MenuItem::section('SITE PUBLIC');
        yield MenuItem::linkToRoute('Retour au site', 'fa fa-arrow-left', 'app_home');
    }
}