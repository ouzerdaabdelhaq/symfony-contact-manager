<?php

namespace App\Repository;

use App\Entity\Contact;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Contact>
 */
class ContactRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Contact::class);
    }

    /**
     * Recherche les contacts par prénom ou nom.
     * La recherche accepte une correspondance partielle.
     */
    public function searchByName(
        ?string $search,
        ?int $groupId = null
    ): array {
        $qb = $this->createQueryBuilder('c')
            ->orderBy('c.id', 'DESC');

        // Recherche par prénom ou nom
        if ($search !== null && $search !== '') {
            $qb
                ->andWhere(
                    "LOWER(c.firstName) LIKE :search
                    OR LOWER(c.lastName) LIKE :search
                    OR LOWER(CONCAT(CONCAT(c.firstName, ' '), c.lastName)) LIKE :search"
                )
                ->setParameter(
                    'search',
                    '%' . mb_strtolower($search) . '%'
                );
        }

        // Filtrage uniquement si un groupe est sélectionné
        if ($groupId !== null) {
            $qb
                ->innerJoin('c.groups', 'g')
                ->andWhere('g.id = :groupId')
                ->setParameter('groupId', $groupId);
        }

        return $qb->getQuery()->getResult();
    }
}
