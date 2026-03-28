<?php

namespace App\Models;

use App\Traits\UseBaseQueryBuilder;
use Illuminate\Database\Eloquent\Model;

abstract class BaseModel extends Model
{
    use UseBaseQueryBuilder;

    /** @var array<int, string> */
    protected array $filterable = [];

    /** @var array<int, string> */
    protected array $searchable = [];

    /**
     * @return array<int, string>
     */
    public function getFilterable(): array
    {
        return $this->filterable;
    }

    /**
     * @return array<int, string>
     */
    public function getSearchable(): array
    {
        return $this->searchable;
    }
}
