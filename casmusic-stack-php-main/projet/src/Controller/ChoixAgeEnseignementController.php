<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class ChoixAgeEnseignementController extends AbstractController
{
    #[Route('/choix_age_enseignement', name: 'app_choix_age_enseignement')]
    public function index(): Response
    {
        return $this->render('choix_age_enseignement/index.html.twig');
    }

    #[Route('/inscription/adulte', name: 'app_inscription_adulte')]
    public function adulte(): Response
    {
        return $this->render('inscription/adulte.html.twig');
    }

    #[Route('/inscription/enfant', name: 'app_inscription_enfant')]
    public function enfant(): Response
    {
        return $this->redirectToRoute('app_form_enfant_mineur');
    }
}
