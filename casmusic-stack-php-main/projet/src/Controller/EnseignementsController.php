<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class EnseignementsController extends AbstractController
{
    #[Route('/enseignements', name: 'app_enseignements')]
    public function index(): Response
    {
        return $this->render('enseignements/index.html.twig', [
            'controller_name' => 'EnseignementsController',
        ]);
    }
}
