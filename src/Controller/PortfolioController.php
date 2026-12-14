<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortfolioController extends AbstractController
{
    // http://127.0.0.1:8000/ redirige vers la version anglaise
    #[Route('/', name: 'app_root')]
    public function root(): Response
    {
        return $this->redirectToRoute('app_home', ['_locale' => 'en']);
    }

    #[Route('/{_locale}', name: 'app_home', requirements: ['_locale' => 'fr|en'])]
    public function index(): Response
    {
        return $this->render('portfolio/index.html.twig');
    }

    #[Route('/{_locale}/a-propos', name: 'app_about', requirements: ['_locale' => 'fr|en'])]
    public function about(): Response
    {
        return $this->render('portfolio/about.html.twig');
    }

    #[Route('/{_locale}/projets', name: 'app_projects', requirements: ['_locale' => 'fr|en'])]
    public function projects(): Response
    {
        return $this->render('portfolio/projects.html.twig');
    }

    #[Route('/{_locale}/CV', name: 'app_CV', requirements: ['_locale' => 'fr|en'])]
    public function CV(): Response
    {
        return $this->render('portfolio/CV.html.twig');
    }

    #[Route('/{_locale}/competences', name: 'app_competences', requirements: ['_locale' => 'fr|en'])]
    public function competences(): Response
    {
        return $this->render('portfolio/competences.html.twig');
    }

    #[Route('/{_locale}/inscription', name: 'app_inscription', requirements: ['_locale' => 'fr|en'])]
    public function inscription(): Response
    {
        return $this->render('portfolio/inscription.html.twig');
    }

    #[Route('/{_locale}/contact', name: 'app_contact', requirements: ['_locale' => 'fr|en'])]
    public function contact(): Response
    {
        return $this->render('portfolio/contact.html.twig');
    }

    #[Route('/{_locale}/merci', name: 'app_merci', requirements: ['_locale' => 'fr|en'])]
    public function merci(): Response
    {
        return $this->render('portfolio/merci.html.twig');
    }
}