<?php

namespace App\Controller;

use App\Entity\Contact;
use App\Form\ContactType;
use App\Repository\ContactRepository;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

use Symfony\Component\HttpFoundation\StreamedResponse;
use App\Repository\ContactGroupRepository;

#[Route('/contacts', name: 'contact_')]
class ContactController extends AbstractController
{
    // // READ : afficher tous les contacts
    // #[Route('', name: 'index', methods: ['GET'])]
    // public function index(
    //     ContactRepository $contactRepository
    // ): Response {
    //     $contacts = $contactRepository->findBy(
    //         [],
    //         ['id' => 'DESC']
    //     );

    //     return $this->render('contact/index.html.twig', [
    //         'contacts' => $contacts,
    //     ]);
    // }


    // READ : afficher et rechercher les contacts
    #[Route('', name: 'index', methods: ['GET'])]
    public function index(
        Request $request,
        ContactRepository $contactRepository,
        ContactGroupRepository $groupRepository
    ): Response {
        // Recherche facultative
        $search = trim($request->query->getString('q'));

        // Groupe facultatif : null signifie tous les groupes
        $groupValue = $request->query->get('group');

        $groupId = (
            is_scalar($groupValue)
            && ctype_digit((string) $groupValue)
            && (int) $groupValue > 0
        )
            ? (int) $groupValue
            : null;

        // Recherche et filtrage combinés
        $contacts = $contactRepository->searchByName(
            $search,
            $groupId
        );

        return $this->render('contact/index.html.twig', [
            'contacts' => $contacts,
            'search' => $search,
            'groups' => $groupRepository->findAll(),
            'selectedGroup' => $groupId,
        ]);
    }


    // CREATE : ajouter un contact
    #[Route('/new', name: 'new', methods: ['GET', 'POST'])]
    public function new(
        Request $request,
        EntityManagerInterface $entityManager
    ): Response {
        $contact = new Contact();

        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $contact->setCreatedAt(new \DateTimeImmutable());

            $entityManager->persist($contact);
            $entityManager->flush();

            $this->addFlash('success', 'Contact ajouté avec succès.');

            return $this->redirectToRoute('contact_index');
        }

        return $this->render('contact/new.html.twig', [
            'form' => $form,
        ]);
    }


   
    // EXPORT CSV : exporter tous les contacts ou une sélection
    #[Route('/export/csv', name: 'export_csv', methods: ['GET'])]
    public function exportCsv(
        Request $request,
        ContactRepository $contactRepository
    ): StreamedResponse {
        $search = trim($request->query->getString('q'));

        // Récupérer les contacts correspondant à la recherche
        $contacts = $contactRepository->searchByName($search);

        // Récupérer les identifiants sélectionnés
        $selectedIds = $request->query->all('ids');

        // Si une sélection existe, garder uniquement ces contacts
        if (!empty($selectedIds)) {
            $selectedIds = array_map('intval', $selectedIds);

            $contacts = array_values(array_filter(
                $contacts,
                fn (Contact $contact) =>
                    in_array($contact->getId(), $selectedIds, true)
            ));
        }

        $response = new StreamedResponse(function () use ($contacts): void {
            $output = fopen('php://output', 'w');

            // BOM UTF-8 pour Excel
            fwrite($output, "\xEF\xBB\xBF");

            fputcsv($output, [
                'ID',
                'Prénom',
                'Nom',
                'Email',
                'Téléphone',
                'Adresse',
                'Groupes',
                'Date de création',
            ], ';');

            foreach ($contacts as $contact) {
                $groupNames = [];

                foreach ($contact->getGroups() as $group) {
                    $groupNames[] = $group->getName();
                }

                fputcsv($output, [
                    $contact->getId(),
                    $contact->getFirstName(),
                    $contact->getLastName(),
                    $contact->getEmail(),
                    $contact->getPhone(),
                    $contact->getAddress(),
                    implode(', ', $groupNames),
                    $contact->getCreatedAt()?->format('Y-m-d H:i:s'),
                ], ';');
            }

            fclose($output);
        });

        $response->headers->set(
            'Content-Type',
            'text/csv; charset=UTF-8'
        );

        $response->headers->set(
            'Content-Disposition',
            'attachment; filename="contacts.csv"'
        );

        return $response;
    }



    // SHOW : afficher les détails d'un contact
    #[Route('/{id}', name: 'show', methods: ['GET'], requirements: ['id' => '\d+'])]
    public function show(Contact $contact): Response
    {
        return $this->render('contact/show.html.twig', [
            'contact' => $contact,
        ]);
    }

    // UPDATE : modifier un contact
    #[Route('/{id}/edit', name: 'edit', methods: ['GET', 'POST'], requirements: ['id' => '\d+'])]
    public function edit(
        Request $request,
        Contact $contact,
        EntityManagerInterface $entityManager
    ): Response {
        $form = $this->createForm(ContactType::class, $contact);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $entityManager->flush();

            $this->addFlash('success', 'Contact modifié avec succès.');

            return $this->redirectToRoute('contact_index');
        }

        return $this->render('contact/edit.html.twig', [
            'contact' => $contact,
            'form' => $form,
        ]);
    }

    // DELETE : supprimer un contact
    #[Route('/{id}', name: 'delete', methods: ['POST'], requirements: ['id' => '\d+'])]
    public function delete(
        Request $request,
        Contact $contact,
        EntityManagerInterface $entityManager
    ): Response {
        if ($this->isCsrfTokenValid(
            'delete' . $contact->getId(),
            $request->getPayload()->getString('_token')
        )) {
            $entityManager->remove($contact);
            $entityManager->flush();

            $this->addFlash('success', 'Contact supprimé avec succès.');
        }

        return $this->redirectToRoute('contact_index');
    }
}
