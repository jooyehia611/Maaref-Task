<?php

namespace App\QueryBuilders;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class BaseQueryBuilder extends Builder
{
    /**
     * @param  array<int, string>  $with
     * @return LengthAwarePaginator<int, \Illuminate\Database\Eloquent\Model>
     */
    public function list(Request $request, array $with = []): LengthAwarePaginator
    {
        $model = $this->getModel();

        if ($with !== []) {
            $this->with($with);
        }

        $filterable = method_exists($model, 'getFilterable') ? $model->getFilterable() : [];
        foreach ($filterable as $field) {
            if ($request->filled($field)) {
                $this->where($field, $request->input($field));
            }
        }

        $searchable = method_exists($model, 'getSearchable') ? $model->getSearchable() : [];
        if ($request->filled('search_key') && $searchable !== []) {
            $key = (string) $request->input('search_key');
            $this->where(function (Builder $q) use ($searchable, $key): void {
                foreach ($searchable as $col) {
                    $q->orWhere($col, 'like', '%'.$key.'%');
                }
            });
        }

        $orderColumn = $request->input('order_by', 'created_at');
        $orderDir = $request->input('order_dir', 'desc');
        if (in_array($orderDir, ['asc', 'desc'], true)) {
            $this->orderBy((string) $orderColumn, $orderDir);
        }

        $perPage = (int) $request->input('per_page', 12);
        $perPage = max(1, min(100, $perPage));

        return $this->paginate($perPage)->withQueryString();
    }
}
