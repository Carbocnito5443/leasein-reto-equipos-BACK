<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

final class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $equipos = [
            ['EQ001', 'Laptop', 'Estudio Norte', 'En alquiler', '2026-12-04'],
            ['EQ002', 'Monitor', 'Grupo Horizonte', 'Disponible', '2026-12-05'],
            ['EQ003', 'Laptop', 'Laboratorio Delta', 'Mantenimiento', '2026-12-05'],
            ['EQ004', 'Tablet', 'Nodo Digital', 'En alquiler', '2026-12-07'],
            ['EQ005', 'Desktop', 'Oficina Pacífico', 'Disponible', '2026-12-08'],
            ['EQ006', 'Proyector', 'Grupo Horizonte', 'En alquiler', '2026-12-09'],
            ['EQ007', 'Monitor', 'Estudio Norte', 'Mantenimiento', '2026-12-09'],
            ['EQ008', 'Laptop', 'Oficina Pacífico', 'Disponible', '2026-12-10'],
            ['EQ009', 'Tablet', 'Nodo Digital', 'Disponible', '2026-12-10'],
            ['EQ010', 'Desktop', 'Laboratorio Delta', 'En alquiler', '2026-12-11'],
            ['EQ-A12', 'Laptop', 'Grupo Horizonte', 'En alquiler', '2026-12-12'],
            ['EQ-B24', 'Monitor', 'Estudio Norte', 'Disponible', '2026-12-12'],
            ['PER-016', 'Teclado', 'Oficina Pacífico', 'Disponible', '2026-12-14'],
            ['PER-021', 'Mouse', 'Nodo Digital', 'En alquiler', '2026-12-15'],
            ['TAB-030', 'Tablet', 'Laboratorio Delta', 'Disponible', '2026-12-16'],
            ['LAB_100%', 'Laptop', 'Estudio Norte', 'Mantenimiento', '2026-12-17'],
        ];

        DB::table('equipos')->insertOrIgnore(array_map(
            static fn (array $equipo): array => array_combine(
                ['codigo', 'tipo', 'cliente', 'estado', 'fecha_entrega'],
                $equipo,
            ),
            $equipos,
        ));
    }
}
