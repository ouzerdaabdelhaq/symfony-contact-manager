<?php

namespace App\Controller;

use App\Entity\ContactGroup;
use App\Form\ContactGroupType;
use App\Repository\ContactGroupRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

#[Route('/groups', name: 'group_')]
class ContactGroupController extends AbstractController
{
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(ContactGroupRepository $groupRepository): Response
    {
        return $this->render('contact_group/index.html.twig', [
            'groups' => $groupRepository->findAll(),
        ]);
    }

    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $group = new ContactGroup();
        $form = $this->createForm(ContactGroupType::class, $group);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->persist($group);
            $entityManager->flush();

            $this->addFlash('success', 'Groupe créé avec succès.');

            return $this->redirectToRoute('group_index');
        }

        return $this->render('contact_group/new.html.twig', [
            'form' => $form,
        ]);
    }

    #[Route(
        '/{id}/edit',
        name: 'edit',
        methods: ['GET', 'POST'],
        requirements: ['id' => '\d+']
    )]
    public function edit(
        Request $request,
        ContactGroup $group,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(ContactGroupType::class, $group);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Groupe modifié avec succès.');

            return $this->redirectToRoute('group_index');
        }

        return $this->render('contact_group/edit.html.twig', [
            'group' => $group,
            'form' => $form,
        ]);
    }

    #[Route(
        '/{id}',
        name: 'show',
        methods: ['GET'],
        requirements: ['id' => '\d+']
    )]
    public function show(ContactGroup $group): Response
    {
        return $this->render('contact_group/show.html.twig', [
            'group' => $group,
        ]);
    }

    #[Route(
        '/{id}',
        name: 'delete',
        methods: ['POST'],
        requirements: ['id' => '\d+']
    )]
    public function delete(
        Request $request,
        ContactGroup $group,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete-group' . $group->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $entityManager->remove($group);
            $entityManager->flush();

            $this->addFlash('success', 'Groupe supprimé avec succès.');
        }

        return $this->redirectToRoute('group_index');
    }
}