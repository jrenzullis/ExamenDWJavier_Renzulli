<?php

namespace App\Repository;

use App\Entity\Cliente;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ClienteRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Cliente::class);
    }

    // busco un cliente con todas sus reservas y actividades cargadas para estadisticas
    public function findWithReservations(int $id): ?Cliente
    {
        return $this->createQueryBuilder('c')
            // cargo sus reservas
            ->leftJoin('c.reservas', 'r')
            ->addSelect('r')
            // cargo la actividad asociada a cada reserva
            ->leftJoin('r.actividad', 'a')
            ->addSelect('a')
            // cargo las canciones incluyendo la duracion para calculos
            ->leftJoin('a.canciones', 's')
            ->addSelect('s')
            ->where('c.id = :id')
            ->setParameter('id', $id)
            ->getQuery()
            ->getOneOrNullResult();
    }
}
