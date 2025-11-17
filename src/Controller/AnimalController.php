<?php

namespace App\Controller;

use App\Entity\Animal;
use App\Form\AnimalType;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Annotation\Route;

#[Route('/animal')]
class AnimalController extends AbstractController
{
    #[Route('/', name: 'app_animal_index', methods: ['GET'])]
    public function index(EntityManagerInterface $em): Response
    {
        $animals = $em->getRepository(Animal::class)->findAll();

        return $this->render('animal/index.html.twig', [
            'animals' => $animals,
        ]);
    }

    #[Route('/new', name: 'app_animal_new', methods: ['GET','POST'])]
    public function new(Request $request, EntityManagerInterface $em): Response
    {
        $animal = new Animal();
        $form = $this->createForm(AnimalType::class, $animal);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->persist($animal);
            $em->flush();

            return $this->redirectToRoute('app_animal_index');
        }

        return $this->render('animal/new.html.twig', [
            'animal' => $animal,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{idAnimal}', name: 'app_animal_show', methods: ['GET'])]
    public function show(EntityManagerInterface $em, string $idAnimal): Response
    {
        $animal = $em->getRepository(Animal::class)->find($idAnimal);

        if (!$animal) {
            throw $this->createNotFoundException('Animal non trouvé.');
        }

        return $this->render('animal/show.html.twig', [
            'animal' => $animal,
        ]);
    }

    #[Route('/{idAnimal}/edit', name: 'app_animal_edit', methods: ['GET','POST'])]
    public function edit(Request $request, EntityManagerInterface $em, string $idAnimal): Response
    {
        $animal = $em->getRepository(Animal::class)->find($idAnimal);

        if (!$animal) {
            throw $this->createNotFoundException('Animal non trouvé.');
        }

        $form = $this->createForm(AnimalType::class, $animal);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $em->flush();

            return $this->redirectToRoute('app_animal_index');
        }

        return $this->render('animal/edit.html.twig', [
            'animal' => $animal,
            'form' => $form->createView(),
        ]);
    }

    #[Route('/{idAnimal}/delete', name: 'app_animal_delete', methods: ['POST'])]
    public function delete(Request $request, EntityManagerInterface $em, string $idAnimal): Response
    {
        $animal = $em->getRepository(Animal::class)->find($idAnimal);

        if (!$animal) {
            throw $this->createNotFoundException('Animal non trouvé.');
        }

        if ($this->isCsrfTokenValid('delete'.$animal->getIdAnimal(), $request->request->get('_token'))) {
            $em->remove($animal);
            $em->flush();
        }

        return $this->redirectToRoute('app_animal_index');
    }
}
