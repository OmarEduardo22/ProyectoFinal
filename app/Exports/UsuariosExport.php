<?php

namespace App\Exports;

use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class UsuariosExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    public function collection(): Collection
    {
        return DB::table('users')
            ->select(
                'name',
                'email',
                'rol'
            )
            ->orderBy('name')
            ->get()
            ->map(function ($usuario) {
                return [
                    $usuario->name,
                    $usuario->email,
                    ucfirst($usuario->rol),
                ];
            });
    }

    public function headings(): array
    {
        return [
            'Nombre',
            'Correo electrónico',
            'Rol',
        ];
    }
}
