<?php

namespace App\Support;

use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\ViewErrorBag;

class ServerSideDataTable
{
    /**
     * Build a DataTables-compatible response while keeping the existing Blade row markup.
     *
     * @param  array<int, string|array{search?: string|Closure, order?: string|Closure}|null>  $columns
     * @param  array<string, mixed>  $viewData
     */
    public static function response(
        Request $request,
        Builder $query,
        array $columns,
        Closure $globalSearch,
        string $view,
        string $collectionName,
        array $viewData = [],
        string $defaultOrderColumn = 'id',
        string $defaultOrderDirection = 'desc'
    ): JsonResponse {
        $draw = max(0, $request->integer('draw'));
        $start = max(0, $request->integer('start'));
        $requestedLength = $request->integer('length', 10);
        $length = $requestedLength < 1 ? 10 : min($requestedLength, 100);

        $recordsTotal = (clone $query)->toBase()->getCountForPagination();

        $search = trim((string) $request->input('search.value', ''));
        if ($search !== '') {
            $query->where(fn (Builder $builder) => $globalSearch($builder, $search));
        }

        foreach ($columns as $index => $configuration) {
            $value = trim((string) $request->input("columns.$index.search.value", ''));
            if ($value === '' || $configuration === null) {
                continue;
            }

            [$value, $exact] = self::normalizeColumnSearch($value);
            $searchable = is_array($configuration)
                ? ($configuration['search'] ?? null)
                : $configuration;

            if ($searchable instanceof Closure) {
                $searchable($query, $value, $exact);
            } elseif (is_string($searchable)) {
                $exact
                    ? $query->where($searchable, $value)
                    : $query->where($searchable, 'like', '%'.$value.'%');
            }
        }

        $recordsFiltered = (clone $query)->toBase()->getCountForPagination();

        $orderIndex = $request->integer('order.0.column', -1);
        $direction = strtolower((string) $request->input('order.0.dir')) === 'asc' ? 'asc' : 'desc';
        $orderConfiguration = $columns[$orderIndex] ?? null;
        $orderable = is_array($orderConfiguration)
            ? ($orderConfiguration['order'] ?? null)
            : $orderConfiguration;

        if ($orderable instanceof Closure) {
            $orderable($query, $direction);
        } elseif (is_string($orderable)) {
            $query->orderBy($orderable, $direction);
        } else {
            $query->orderBy($defaultOrderColumn, $defaultOrderDirection);
        }

        $rows = $query->skip($start)->take($length)->get();
        $html = view($view, array_merge($viewData, [
            $collectionName => $rows,
            'dataTableStart' => $start,
            'errors' => new ViewErrorBag,
        ]))->render();

        preg_match('/<tbody[^>]*>(.*?)<\/tbody>/is', $html, $matches);

        return response()->json([
            'draw' => $draw,
            'recordsTotal' => $recordsTotal,
            'recordsFiltered' => $recordsFiltered,
            'data' => [],
            'html' => $matches[1] ?? '',
        ]);
    }

    /** @return array{string, bool} */
    private static function normalizeColumnSearch(string $value): array
    {
        $exact = str_starts_with($value, '^') && str_ends_with($value, '$');

        if ($exact) {
            $value = substr($value, 1, -1);
            $value = preg_replace('/\\\\(.)/', '$1', $value) ?? $value;
        }

        return [$value, $exact];
    }
}
