<?php
namespace App\Controller;

use App\Repository\EspaceRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;

class MenuController extends AbstractController
{
    private $espaceRepository;

    public function __construct(EspaceRepository $espaceRepository)
    {
        $this->espaceRepository = $espaceRepository;
    }

    public function menu(): Response
    {
        $espaces = $this->espaceRepository->findAll();
        return $this->render('menu/_menu.html.twig', [
            'espaces' => $espaces
        ]);
    }
}

