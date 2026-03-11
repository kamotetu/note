<?php

namespace App\Repositories;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;

class Repository
{
    /**
     * @var Model|null
     */
    protected $model = null;

    public function find(?int $id = null, ?array $relations = null): ?Model
    {
        if (is_null($id)) {
            return null;
        }
        if ($this->model !== null) {
            $query = $this->model::query();
            if ($relations !== null) {
                $query->with($relations);
            }
            $query->where('id', '=', $id);
            return $query->first();
        }
        return null;
    }

    /**
     * @param array<string, string> $orderByArray ['field' => 'asc|desc']
     * @return \Illuminate\Support\Collection
     */
    public function all(?array $orderByArray = []): Collection
    {
        if ($this->model !== null) {
            $model = new $this->model;
            foreach ($orderByArray as $field => $orderBy) {
                $model = $model->orderBy($field, $orderBy);
            }
            return $model->get();
        }
        return collect([]);
    }

    public function max(string $field)
    {
        if ($this->model !== null) {
            return $this->model::max($field);
        }
        return null;
    }

    public function delete(int $id): int
    {
        $result = 0;
        if ($this->model !== null) {
            $model = new $this->model;
            $result = $model->destroy($id);
        }
        return $result;
    }

    public function getModel(): ?string
    {
        return $this->model;
    }

    public function query()
    {
        if ($this->model !== null) {
            return $this->model::query();
        }
        return null;
    }

    public function findInDelete(array $ids): ?int
    {
        if ($this->model !== null) {
            return $this->model::query()
                ->whereIn('id', $ids)
                ->delete();
        }
        return null;
    }

    /**
     * 存在するか判定
     * @param int $id
     * @return bool
     */
    public function has(int $id): bool
    {
        if ($this->model !== null) {
            return $this->model::query()
                ->where('id', $id)
                ->exists();
        }
        return false;
    }

    /**
     * どれか一つでも存在すればtrue
     * @param array $ids
     * @return bool
     */
    public function hasIn(array $ids): bool
    {
        if ($this->model !== null) {
            return $this->model::query()
                ->whereIn('id', $ids)
                ->exists();
        }
        return false;
    }

    /**
     * 全て存在すればtrue
     * @param array $ids
     * @return bool
     */
    public function hasAllIn(array $ids): bool
    {
        if ($this->model !== null) {
            $ids_count = count($ids);
            return $this->model::query()
                ->whereIn('id', $ids)
                ->count() === $ids_count;
        }
        return false;
    }

    public function getTableName(): ?string
    {
        if ($this->model !== null) {
            $model = new $this->model;
            return $model->getTable();
        }
        return null;
    }

    public function findIn(array $ids)
    {
        if ($this->model !== null) {
            return $this->model::query()
                ->whereIn('id', $ids)
                ->get();
        }
        return null;
    }
}