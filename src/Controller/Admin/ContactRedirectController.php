<?php

namespace App\Controller\Admin;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ContactRedirectController extends AbstractController
{
    #[Route('/admin/contact', name: 'admin_contact_index')]
    public function index(): Response
    {
        // Redirige vers la vraie route existante de votre CRUD de messages
        return $this->redirectToRoute('admin_contact_message_index');
    }
}