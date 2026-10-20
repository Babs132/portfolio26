<?php

namespace App\Controller;

use App\Entity\ContactMessage; // 1. N'oubliez pas cet import
use App\Form\ContactType;
use Doctrine\ORM\EntityManagerInterface; // 2. N'oubliez pas cet import
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ContactController extends AbstractController
{
    #[Route('/contact', name: 'app_contact')]
    public function index(Request $request, EntityManagerInterface $entityManager): Response
    {
        // On crée une instance vide de l'entité
        $contactMessage = new ContactMessage();
        
        // On lie le formulaire à cette entité
        $form = $this->createForm(ContactType::class, $contactMessage);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            // 3. On sauvegarde le message en base de données
            $entityManager->persist($contactMessage);
            $entityManager->flush();

            $this->addFlash('success', 'Votre message a bien été envoyé !');
            return $this->redirectToRoute('app_contact');
        }

        return $this->render('contact/index.html.twig', [
            'contactForm' => $form->createView(),
        ]);
    }
}