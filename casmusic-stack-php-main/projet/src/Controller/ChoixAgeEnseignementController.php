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
        return $this->render('choix_age_enseignement/index.html.twig', [
            'controller_name' => 'ChoixAgeEnseignementController',
        ]);
    }
}
