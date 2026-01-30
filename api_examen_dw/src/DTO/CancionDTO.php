<?php

namespace App\DTO;

class CancionDTO implements \JsonSerializable
{
    public int $id;
    public string $name;
    public int $durationSeconds;

    public function getId(): int
    {
        return $this->id;
    }

    public function setId(int $id): self
    {
        $this->id = $id;
        return $this;
    }

    public function getName(): string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }

    public function getDurationSeconds(): int
    {
        return $this->durationSeconds;
    }

    public function setDurationSeconds(int $durationSeconds): self
    {
        $this->durationSeconds = $durationSeconds;
        return $this;
    }

    public function jsonSerialize(): array
    {
        // personalizo la salida json con claves camel case
        return [
            'id' => $this->id,
            'name' => $this->name,
            'duration_seconds' => $this->durationSeconds
        ];
    }
}
