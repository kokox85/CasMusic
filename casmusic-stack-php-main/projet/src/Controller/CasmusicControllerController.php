<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Doctrine\ORM\EntityManagerInterface;
use App\Entity\Inscription;
use App\Entity\Eleve;
use App\Entity\ResponsableLegal;
use App\Form\EleveType;
use App\Form\AdultType;
use Symfony\Component\HttpFoundation\Request;

final class CasmusicControllerController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        return $this->render('casmusic_controller/index.html.twig', [
            'controller_name' => 'IndexController',
        ]);
    }


}
