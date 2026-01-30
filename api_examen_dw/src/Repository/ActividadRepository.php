<?php

namespace App\Repository;

use App\Entity\Actividad;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

class ActividadRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Actividad::class);
    }

    // devuelvo actividades filtradas y paginadas
    public function findFiltered(
        ?string $type,
        ?bool $onlyFree,
        ?string $sort,
        ?string $order,
        int $page,
        int $pageSize
    ): array {
        $qb = $this->createQueryBuilder('a');

        // filtro por tipo si me llega el parametro
        if ($type) {
            $qb->andWhere('a.tipo = :type')
               ->setParameter('type', $type);
        }

        // filtro si solo hay plazas libres comprobando capacidad vs reservas
        if ($onlyFree !== null && $onlyFree === true) {
            $qb->andWhere('a.maxParticipantes > SIZE(a.reservas)');
        }

        // ordeno los resultados
        if ($sort === 'date') {
            $qb->orderBy('a.fechaInicio', $order ?? 'DESC');
        }

        // aplico paginacion
        $qb->setFirstResult(($page - 1) * $pageSize)
           ->setMaxResults($pageSize);

        return $qb->getQuery()->getResult();
    }

    // cuento total de resultados para paginacion
    public function countFiltered(?string $type, ?bool $onlyFree): int
    {
        $qb = $this->createQueryBuilder('a')
            ->select('COUNT(a.id)');

        if ($type) {
            $qb->andWhere('a.tipo = :type')
               ->setParameter('type', $type);
        }

        if ($onlyFree !== null && $onlyFree === true) {
            $qb->andWhere('a.maxParticipantes > SIZE(a.reservas)');
        }

        return (int) $qb->getQuery()->getSingleScalarResult();
    }
}
