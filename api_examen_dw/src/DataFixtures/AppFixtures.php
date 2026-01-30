<?php

namespace App\DataFixtures;

use App\Entity\Actividad;
use App\Entity\Cancion;
use App\Entity\Cliente;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class AppFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        // 1. Crear Clientes (Para pruebas futuras)
        $clientes = [];
        $tiposCliente = ['standard', 'premium'];
        
        for ($i = 0; $i < 5; $i++) {
            $cliente = new Cliente();
            $cliente->setNombre("Cliente $i");
            $cliente->setEmail("cliente$i@4vgym.com");
            $cliente->setTipo($tiposCliente[$i % 2]); // Alternar tipos
            $manager->persist($cliente);
            $clientes[] = $cliente;
        }

        // 2. Crear Actividades con Canciones
        $tiposActividad = ['BodyPump', 'Spinning', 'Core'];

        for ($i = 0; $i < 15; $i++) {
            $actividad = new Actividad();
            // Asignamos tipos rotativos para probar filtros
            $actividad->setTipo($tiposActividad[$i % 3]); 
            
            // Fechas escalonadas para probar ordenación
            $fechaInicio = new \DateTimeImmutable("+$i days 10:00");
            $actividad->setFechaInicio($fechaInicio);
            $actividad->setFechaFin($fechaInicio->modify('+1 hour'));
            
            $actividad->setMaxParticipantes(20);

            $manager->persist($actividad);

            // 3. Añadir Canciones (Relación 1-M) [cite: 1]
            for ($j = 1; $j <= 3; $j++) {
                $cancion = new Cancion();
                $cancion->setNombre("Canción $j de Actividad $i");
                $cancion->setDuracionSegundos(180 + ($j * 10));
                $cancion->setActividad($actividad);
                $manager->persist($cancion);
            }
        }

        $manager->flush();
    }
}