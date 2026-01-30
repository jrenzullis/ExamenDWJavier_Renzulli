<?php

namespace App\DTO;

class EstadisticasDTO implements \JsonSerializable
{
    public int $numActivities;
    public int $numMinutes;

    public function jsonSerialize(): array
    {
        // devuelvo los contadores de actividad y minutos
        return [
            'num_activities' => $this->numActivities,
            'num_minutes' => $this->numMinutes
        ];
    }
}
