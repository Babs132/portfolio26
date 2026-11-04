<?php

namespace App\Controller\Admin;

use App\Controller\Admin\ProjectCrudController;
use App\Controller\Admin\VeilleCrudController;
use App\Controller\Admin\ExpertiseCrudController;
use App\Controller\Admin\ServiceCrudController;
use App\Controller\Admin\ContactMessageCrudController;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    private AdminUrlGenerator $adminUrlGenerator;

    public function __construct(AdminUrlGenerator $adminUrlGenerator)
    {
        $this->adminUrlGenerator = $adminUrlGenerator;
    }

    public function index(): Response
    {
        return $this->redirect(
            $this->adminUrlGenerator
                ->setController(ProjectCrudController::class)
                ->generateUrl()
        );
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Portfolio Administration');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');
        
        yield MenuItem::section('Gestion du portfolio');
        
        // Utilisation de linkTo() pour EasyAdmin 5
        yield MenuItem::linkTo(ProjectCrudController::class, 'Projets', 'fas fa-folder');
        yield MenuItem::linkTo(VeilleCrudController::class, 'Veille Technologique', 'fas fa-newspaper');
        yield MenuItem::linkTo(ExpertiseCrudController::class, 'Expertises', 'fas fa-tools');
        yield MenuItem::linkTo(ServiceCrudController::class, 'Services', 'fas fa-cogs');
        yield MenuItem::linkTo(ContactMessageCrudController::class, 'Messages', 'fas fa-envelope');

        yield MenuItem::section('Navigation');
        yield MenuItem::linkToRoute('Retour au site', 'fas fa-arrow-left', 'app_home');
    }

    public function configureAssets(): Assets
    {
        return Assets::new()
            ->addCssFile('styles/admin-theme.css');
    }
}