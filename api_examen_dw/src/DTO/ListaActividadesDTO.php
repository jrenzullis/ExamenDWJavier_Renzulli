<?php

namespace App\DTO;

class ListaActividadesDTO implements \JsonSerializable
{
    /** @var ActividadDTO[] */
    public array $data = [];

    public MetadataDTO $meta;

    public function getData(): array
    {
        return $this->data;
    }

    public function setData(array $data): self
    {
        $this->data = $data;
        return $this;
    }

    public function getMeta(): MetadataDTO
    {
        return $this->meta;
    }

    public function setMeta(MetadataDTO $meta): self
    {
        $this->meta = $meta;
        return $this;
    }

    public function jsonSerialize(): array
    {
        // estructuro la respuesta con datos y metadatos de paginacion
        return [
            'data' => $this->data,
            'meta' => $this->meta
        ];
    }
}
