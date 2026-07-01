<?php

namespace App\Menu\Filters;

use JeroenNoten\LaravelAdminLte\Menu\Filters\FilterInterface;

class ExpedienteFilter implements FilterInterface
{
    public function transform($item)
{
    if (isset($item['can_expediente'])) {
        // Fuerza la asignación de la ruta
        $item['url'] = route('expediente.index');
        unset($item['can_expediente']);
        
        // LOG DE PRUEBA: Si ves esto en tus logs de Laravel, significa que el filtro funciona
        \Log::info('El filtro ExpedienteFilter transformó el item correctamente.');
    }

    return $item;
}
}