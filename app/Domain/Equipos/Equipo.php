<?php

declare(strict_types=1);

namespace App\Domain\Equipos;

final readonly class Equipo
{
    public function __construct(
        public int $id,
        public string $codigo,
        public string $tipo,
        public string $cliente,
        public string $estado,
        public string $fechaEntrega,
    ) {}
}
