<?php

namespace App\Repositories;

use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Http\Request;

abstract class BaseRepository
{
    /**
     * @return class-string<Model>
     */
    abstract public function model(): string;

    /**
     * @param  array<int, string>  $with
     * @return LengthAwarePaginator<int, Model>
     */
    public function list(?Request $request = null, array $with = []): LengthAwarePaginator
    {
        $request ??= request();
        $modelClass = $this->model();

        return $modelClass::query()->list($request, $with);
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(array $data): Model
    {
        $modelClass = $this->model();

        return $modelClass::query()->create($data);
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @param  array<string, mixed>  $values
     */
    public function updateOrCreate(array $attributes, array $values): Model
    {
        $modelClass = $this->model();

        return $modelClass::query()->updateOrCreate($attributes, $values);
    }
}
