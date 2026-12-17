<?php

declare(strict_types=1);

namespace App\Infrastructure\Equipos;

use App\Domain\Equipos\Equipo;
use App\Domain\Equipos\RepositorioEquipos;
use Illuminate\Support\Facades\DB;

final class RepositorioPostgres implements RepositorioEquipos
{
    public function listar(): array
    {
        return DB::table('equipos')
            ->orderBy('codigo')
            ->get(['id', 'codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega'])
            ->map(static fn (object $fila): Equipo => new Equipo(
                (int) $fila->id,
                $fila->codigo,
                $fila->tipo,
                $fila->cliente,
                $fila->estado,
                $fila->fecha_entrega,
            ))
            ->all();
    }

    public function listarCodigos(): array
    {
        return DB::table('equipos')->pluck('codigo')->all();
    }
}
