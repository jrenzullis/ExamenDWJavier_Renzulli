<?php

namespace App\DTO;

use App\Entity\Actividad;

class ActividadDTO implements \JsonSerializable
{
    public int $id;
    
    // aforo maximo de la actividad
    public int $maxParticipants;
    
    // reservas confirmadas hasta ahora
    public int $clientsSigned;
    
    public string $type; 

    /** @var CancionDTO[] */
    // lista de canciones que suenan
    public array $playList = [];

    // fechas de inicio y fin
    public \DateTimeInterface $dateStart;
    public \DateTimeInterface $dateEnd;

    public function __construct(Actividad $actividad)
    {
        // mapeo las propiedades de la entidad al dto
        $this->id = $actividad->getId();
        $this->maxParticipants = $actividad->getMaxParticipantes();
        $this->clientsSigned = $actividad->getReservas()->count();
        $this->type = $actividad->getTipo();
        $this->dateStart = $actividad->getFechaInicio();
        $this->dateEnd = $actividad->getFechaFin();
        
        // convierto las canciones de la actividad a sus propios dtos
        foreach ($actividad->getCanciones() as $cancion) {
            $cancionDto = new CancionDTO();
            $cancionDto->setId($cancion->getId());
            $cancionDto->setName($cancion->getNombre());
            $cancionDto->setDurationSeconds($cancion->getDuracionSegundos());
            $this->playList[] = $cancionDto;
        }
    }

    
    public function getId(): int
    {
        return $this->id;
    }
    

    public function jsonSerialize(): array
    {
        // defino manualmente la salida json para formatear fechas y nombres
        return [
            'id' => $this->id,
            'max_participants' => $this->maxParticipants,
            'clients_signed' => $this->clientsSigned,
            'type' => $this->type,
            'play_list' => $this->playList,
            'date_start' => $this->dateStart->format(\DateTimeInterface::ATOM),
            'date_end' => $this->dateEnd->format(\DateTimeInterface::ATOM)
        ];
    }
}
