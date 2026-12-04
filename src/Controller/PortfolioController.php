<?php

namespace App\Controller;

use App\Form\ContactType;
use App\Service\PortfolioDataService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PortfolioController extends AbstractController
{
    public function __construct(
        private PortfolioDataService $portfolioData
    ) {
    }

    #[Route('/', name: 'app_home')]
    public function index(Request $request): Response
    {
        $form = $this->createForm(ContactType::class);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $data = $form->getData();

            $this->addFlash(
                'success',
                sprintf('Merci %s, ton message a bien été enregistré !', $data['name'])
            );

            return $this->redirect($this->generateUrl('app_home') . '#contact');
        }

        return $this->render('portfolio/index.html.twig', [
            'skills' => $this->portfolioData->getSkills(),
            'timeline' => $this->portfolioData->getTimeline(),
            'projects' => $this->portfolioData->getProjects(),
            'contactForm' => $form->createView(),
        ]);
    }

    #[Route('/projet/{slug}', name: 'app_project_show')]
    public function show(string $slug): Response
    {
        $project = $this->portfolioData->getProjectBySlug($slug);

        if (!$project) {
            throw $this->createNotFoundException('Ce projet est introuvable.');
        }

        return $this->render('portfolio/show.html.twig', [
            'project' => $project,
        ]);
    }
}