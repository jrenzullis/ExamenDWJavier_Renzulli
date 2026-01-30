<?php

namespace App\DTO;

use Symfony\Component\Serializer\Attribute\SerializedName;

class ReservaRequestDTO
{
    // uso este atributo para mapear snake_case del json a camelCase
    #[SerializedName('activity_id')]
    public int $activityId;

    #[SerializedName('client_id')]
    public int $clientId;

    public function getActivityId(): int
    {
        return $this->activityId;
    }

    public function setActivityId(int $activityId): self
    {
        $this->activityId = $activityId;
        return $this;
    }

    public function getClientId(): int
    {
        return $this->clientId;
    }

    public function setClientId(int $clientId): self
    {
        $this->clientId = $clientId;
        return $this;
    }
}
