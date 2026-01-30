<?php

namespace App\DTO;

class ReservaDTO implements \JsonSerializable
{
    public int $id;
    public ActividadDTO $activity;
    public int $clientId;
    public string $status = 'confirmed'; // Asumed field or computed

    public function jsonSerialize(): array
    {
        // serializo la reserva con el formato esperado por el cliente
        return [
            'id' => $this->id,
            'activity' => $this->activity,
            'client_id' => $this->clientId,
            'status' => $this->status
        ];
    }
}
