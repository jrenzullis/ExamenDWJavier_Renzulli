<?php

namespace App\Repository;

use App\Entity\Reserva;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ReservaRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Reserva::class);
    }

    /**
     * Contar reservas de un cliente en una semana
     */
    public function countClientBookingsInWeek(int $clientId, \DateTimeInterface $weekStart, \DateTimeInterface $weekEnd): int
    {
        return (int) $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->andWhere('b.client = :clientId')
            ->andWhere('b.activity.dateStart BETWEEN :start AND :end')
            ->setParameter('clientId', $clientId)
            ->setParameter('start', $weekStart)
            ->setParameter('end', $weekEnd)
            ->getQuery()
            ->getSingleScalarResult();
    }

    /**
     * Buscar reservas por cliente
     */
    public function findByClient(int $clientId): array
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.client = :clientId')
            ->setParameter('clientId', $clientId)
            ->getQuery()
            ->getResult();
    }
}
