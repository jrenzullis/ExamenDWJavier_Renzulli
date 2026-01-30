<?php

namespace App\Controller;

use App\DTO\FiltrarActividadDTO;
use App\DTO\ListaActividadesDTO;
use App\DTO\ActividadDTO;
use App\DTO\MetadataDTO;
use App\Repository\ActividadRepository;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Annotation\Route;

// controlador para gestionar las actividades del gimnasio
class ActividadController extends AbstractController
{
    // listo todas las actividades aplicando filtros y paginacion
    #[Route('/activities', name: 'activities_list', methods: ['GET'])]
    public function list(Request $request, ActividadRepository $repo): JsonResponse
    {
        $filter = new FiltrarActividadDTO();
        $filter->type = $request->query->get('type', null);
        $filter->onlyFree = $request->query->getBoolean('onlyfree', true);
        $filter->page = (int) $request->query->get('page', 1);
        $filter->pageSize = (int) $request->query->get('page_size', 10);
        // recojo los filtros de la request
        $filter->sort = $request->query->get('sort', 'date');
        $filter->order = $request->query->get('order', 'desc');

        // busco las actividades filtadas en base de datos
        $activities = $repo->findFiltered(
            $filter->type,
            $filter->onlyFree,
            $filter->sort,
            $filter->order,
            $filter->page,
            $filter->pageSize
        );

        $totalItems = $repo->countFiltered($filter->type, $filter->onlyFree);

        // mapeo las entidades a dtos para la respuesta
        $activityDtos = array_map(fn($a) => new ActividadDTO($a), $activities);

        $listDto = new ListaActividadesDTO();
        $listDto->data = $activityDtos;

        $meta = new MetadataDTO();
        $meta->page = $filter->page;
        $meta->limit = $filter->pageSize;
        $meta->totalItems = $totalItems;
        $listDto->meta = $meta;

        return $this->json($listDto);
    }
}
