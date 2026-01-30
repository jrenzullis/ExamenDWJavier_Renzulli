<?php
namespace App\DTO;

class FiltrarActividadDTO
{
    // uso este dto para transportar los filtros de busqueda
    public ?bool $onlyFree = true;
    public ?string $type = 'BodyPump';
    public ?int $page = 1;
    public ?int $pageSize = 10;
    public ?string $sort = 'date';
    public ?string $order = 'desc';
}
