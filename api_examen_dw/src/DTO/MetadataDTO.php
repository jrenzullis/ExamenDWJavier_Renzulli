<?php

namespace App\DTO;

class MetadataDTO implements \JsonSerializable
{
    public int $page;
    public int $limit;
    public int $totalItems;

    public function getPage(): int
    {
        return $this->page;
    }

    public function setPage(int $page): self
    {
        $this->page = $page;
        return $this;
    }

    public function getLimit(): int
    {
        return $this->limit;
    }

    public function setLimit(int $limit): self
    {
        $this->limit = $limit;
        return $this;
    }

    public function getTotalItems(): int
    {
        return $this->totalItems;
    }

    public function setTotalItems(int $totalItems): self
    {
        $this->totalItems = $totalItems;
        return $this;
    }

    public function jsonSerialize(): array
    {
        // devuelvo la info de paginacion
        return [
            'page' => $this->page,
            'limit' => $this->limit,
            'totalItems' => $this->totalItems
        ];
    }
}
