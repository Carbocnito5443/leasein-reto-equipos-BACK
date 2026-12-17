<?php

namespace App\Http\Controllers;

use App\Application\Equipos\ListarEquipos;
use App\Application\Equipos\ValidarCodigos;
use App\Domain\Equipos\Equipo;
use App\Http\Requests\ValidarEquiposRequest;
use Illuminate\Http\JsonResponse;

final class EquiposController
{
    public function index(ListarEquipos $listar): JsonResponse
    {
        return response()->json(array_map(
            static fn (Equipo $equipo): array => [
                'id' => $equipo->id,
                'codigo' => $equipo->codigo,
                'tipo' => $equipo->tipo,
                'cliente' => $equipo->cliente,
                'estado' => $equipo->estado,
                'fecha_entrega' => $equipo->fechaEntrega,
            ],
            $listar->ejecutar(),
        ));
    }

    public function validar(ValidarEquiposRequest $request, ValidarCodigos $validar): JsonResponse
    {
        return response()->json($validar->ejecutar($request->validated('codigos')));
    }
}
