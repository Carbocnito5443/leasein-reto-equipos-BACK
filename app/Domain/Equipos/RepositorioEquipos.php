<?php

declare(strict_types=1);

namespace App\Domain\Equipos;

interface RepositorioEquipos
{
    /** @return list<Equipo> */
    public function listar(): array;

    /** @return list<string> */
    public function listarCodigos(): array;
}
