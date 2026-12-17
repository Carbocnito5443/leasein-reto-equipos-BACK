<?php

declare(strict_types=1);

namespace App\Application\Equipos;

use App\Domain\Equipos\RepositorioEquipos;

final readonly class ValidarCodigos
{
    public function __construct(private RepositorioEquipos $equipos) {}

    /**
     * @param  list<string>  $codigos
     * @return array{encontrados: list<string>, no_encontrados: list<string>}
     */
    public function ejecutar(array $codigos): array
    {
        $inventario = $this->equipos->listarCodigos();
        $resultado = ['encontrados' => [], 'no_encontrados' => []];
        $revisados = [];

        foreach ($codigos as $codigo) {
            $codigo = trim($codigo);
            $clave = mb_strtolower($codigo, 'UTF-8');

            if ($clave === '' || isset($revisados[$clave])) {
                continue;
            }

            $revisados[$clave] = true;
            $grupo = $this->existeEn($codigo, $inventario) ? 'encontrados' : 'no_encontrados';
            $resultado[$grupo][] = $codigo;
        }

        return $resultado;
    }

    /** @param list<string> $inventario */
    private function existeEn(string $codigo, array $inventario): bool
    {
        foreach ($inventario as $registrado) {
            if (mb_stripos($registrado, $codigo, 0, 'UTF-8') !== false) {
                return true;
            }
        }

        return false;
    }
}
