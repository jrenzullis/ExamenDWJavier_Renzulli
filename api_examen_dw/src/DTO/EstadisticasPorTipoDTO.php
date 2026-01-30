<?php

namespace App\DTO;

class EstadisticasPorTipoDTO implements \JsonSerializable
{
    public string $type; 

    public EstadisticasDTO $statistics;

    public function jsonSerialize(): array
    {
        // asocio el tipo de actividad con sus estadisticas
        return [
            'type' => $this->type,
            'statistics' => $this->statistics
        ];
    }
}
