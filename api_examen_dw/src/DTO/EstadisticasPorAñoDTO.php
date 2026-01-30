<?php

namespace App\DTO;

class EstadisticasPorAñoDTO implements \JsonSerializable
{
    public int $year;

    /** @var EstadisticasPorTipoDTO[] */
    public array $statisticsByType = [];

    public function jsonSerialize(): array
    {
        // agrupo las estadisticas por tipo dentro del anio
        return [
            'year' => $this->year,
            'statistics_by_type' => $this->statisticsByType
        ];
    }
}
