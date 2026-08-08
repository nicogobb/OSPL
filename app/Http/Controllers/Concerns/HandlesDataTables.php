<?php

namespace App\Http\Controllers\Concerns;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

// Mecanica compartida de los endpoints AJAX server-side de DataTables (paginacion, orden,
// recordsTotal/recordsFiltered, tope de 100 filas). Antes reimplementada a mano en 4 controllers
// (Admin\AutorizacionController, Liquidaciones\AutorizacionController,
// Liquidaciones\InternacionController, Recupero\InternacionController) con pequenas variaciones.
// Lo que sigue siendo responsabilidad de cada controller: la query base (con sus reglas de negocio
// fijas, ej. ESTADO IN (...)), los filtros propios opcionales, el criterio de busqueda libre, y el
// mapeo de cada fila a lo que la vista necesita.
trait HandlesDataTables
{
    /**
     * @param Builder $baseQuery Query con las reglas de negocio fijas (no las tocan filtros/busqueda
     *                           del usuario) - se usa para calcular recordsTotal.
     * @param array<int,string> $columnMap Columna del DataTable (indice) => campo de la BD.
     * @param \Closure|null $applyFilters function(Builder $query, Request $request): void — filtros
     *                           opcionales propios del controller (ej. prestador/desde/hasta).
     * @param \Closure|null $applySearch function(Builder $query, string $search): void — el cuadro
     *                           de busqueda libre de DataTables (search.value).
     * @param \Closure $mapRow function(mixed $row): array — como transformar cada fila para el JSON.
     * @param string $defaultOrderField Campo de orden si el indice de columna no matchea nada.
     */
    protected function dataTableResponse(
        Request $request,
        Builder $baseQuery,
        array $columnMap,
        ?\Closure $applyFilters,
        ?\Closure $applySearch,
        \Closure $mapRow,
        string $defaultOrderField = 'id',
    ): JsonResponse {
        $recordsTotal = (clone $baseQuery)->count();

        $query = clone $baseQuery;

        if ($applyFilters) {
            $applyFilters($query, $request);
        }

        if ($applySearch && $search = trim((string) $request->input('search.value'))) {
            $applySearch($query, $search);
        }

        $recordsFiltered = (clone $query)->count();

        $orderCol   = (int) $request->input('order.0.column', 0);
        $orderField = $columnMap[$orderCol] ?? $defaultOrderField;
        $orderDir   = $request->input('order.0.dir') === 'asc' ? 'asc' : 'desc';

        $rows = $query->orderBy($orderField, $orderDir)
            ->skip((int) $request->input('start', 0))
            ->take(min((int) $request->input('length', 50), 100))
            ->get();

        return response()->json([
            'draw'            => (int) $request->input('draw', 1),
            'recordsTotal'    => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data'            => $rows->map($mapRow)->values(),
        ]);
    }
}
