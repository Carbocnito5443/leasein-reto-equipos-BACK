<?php

declare(strict_types=1);

namespace App\Application\Equipos;

use App\Domain\Equipos\Equipo;
use App\Domain\Equipos\RepositorioEquipos;

final readonly class ListarEquipos
{
    public function __construct(private RepositorioEquipos $equipos) {}

    /** @return list<Equipo> */
    public function ejecutar(): array
    {
        return $this->equipos->listar();
    }
}
