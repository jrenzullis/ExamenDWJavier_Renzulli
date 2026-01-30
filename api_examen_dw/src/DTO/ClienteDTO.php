<?php

namespace App\DTO;

class ClienteDTO implements \JsonSerializable
{
    public int $id;
    public string $type; 
    
    // datos personales
    public string $name;
    public string $email;

    /** @var ReservaClienteDTO[]|null */
    // lista de reservas si se solicita
    public ?array $activitiesBooked = null;

    /** @var EstadisticasPorAñoDTO[]|null */
    // estadisticas agregadas si se solicita
    public ?array $activityStatistics = null;

    public function jsonSerialize(): array
    {
        // preparo los datos base del cliente
        $data = [
            'id' => $this->id,
            'type' => $this->type,
            'name' => $this->name,
            'email' => $this->email,
        ];

        // añado las reservas y estadisticas solo si estan cargadas
        if ($this->activitiesBooked !== null) {
            $data['activities_booked'] = $this->activitiesBooked;
        }

        if ($this->activityStatistics !== null) {
            $data['activity_statistics'] = $this->activityStatistics;
        }

        return $data;
    }
}
