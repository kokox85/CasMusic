<?php

namespace App\Controller;

use App\Entity\Enseignement;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;

final class EnseignementsController extends AbstractController
{
    #[Route('/enseignements', name: 'app_enseignements')]
    public function index(EntityManagerInterface $entityManager): Response
    {
        $enseignements = $entityManager->getRepository(Enseignement::class)->findAll();

        return $this->render('enseignements/index.html.twig', [
            'controller_name' => 'EnseignementsController',
            'enseignements' => $enseignements,
        ]);
    }
}
