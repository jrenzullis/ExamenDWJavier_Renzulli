<?php

namespace App\DTO;

class ReservaClienteDTO implements \JsonSerializable
{
    public int $id;
    public ActividadDTO $activity;
    public int $clientId;

    public function jsonSerialize(): array
    {
        // defino la estructura de la reserva para el cliente
        return [
            'id' => $this->id,
            'activity' => $this->activity,
            'clientId' => $this->clientId
        ];
    }
}
