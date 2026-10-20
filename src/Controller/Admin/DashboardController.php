<?php
namespace App\Controller\Admin;

use App\Entity\ContactMessage;
use EasyCorp\Bundle\EasyAdminBundle\Attribute\AdminDashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\Assets;
use EasyCorp\Bundle\EasyAdminBundle\Config\Dashboard;
use EasyCorp\Bundle\EasyAdminBundle\Config\MenuItem;
use EasyCorp\Bundle\EasyAdminBundle\Controller\AbstractDashboardController;
use Symfony\Component\HttpFoundation\Response;

#[AdminDashboard(routePath: '/admin', routeName: 'admin')]
class DashboardController extends AbstractDashboardController
{
    public function index(): Response
    {
        return $this->redirect(
            $this->container->get('EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator')
                ->setController(ProjectCrudController::class)
                ->generateUrl()
        );
    }

    public function configureDashboard(): Dashboard
    {
        return Dashboard::new()
            ->setTitle('Portfolio Administration')
            ->setLocales(['fr']);
    }

    public function configureAssets(): Assets
    {
        return parent::configureAssets()
            ->addCssFile('css/admin-theme.css');
    }

    public function configureMenuItems(): iterable
    {
        yield MenuItem::linkToDashboard('Tableau de bord', 'fa fa-home');

        yield MenuItem::section('GESTION DU PORTFOLIO');
        
        yield MenuItem::linkToUrl('Projets', 'fas fa-folder', 
            $this->container->get('EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator')
                ->setController(ProjectCrudController::class)
                ->generateUrl()
        );

        yield MenuItem::linkToUrl('Veille Technologique', 'fas fa-newspaper', 
            $this->container->get('EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator')
                ->setController(VeilleCrudController::class)
                ->generateUrl()
        );

        yield MenuItem::linkToUrl('Expertises', 'fas fa-tools', 
            $this->container->get('EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator')
                ->setController(ExpertiseCrudController::class)
                ->generateUrl()
        );

        yield MenuItem::linkToUrl('Messages de contact', 'fas fa-envelope', 
            $this->container->get('EasyCorp\Bundle\EasyAdminBundle\Router\AdminUrlGenerator')
                ->setController(ContactMessageCrudController::class)
                ->generateUrl()
        );

        yield MenuItem::section('SITE PUBLIC');
        yield MenuItem::linkToRoute('Retour au site', 'fas fa-arrow-left', 'app_home');
    }
}