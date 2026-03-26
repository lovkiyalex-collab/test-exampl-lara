<?php

namespace App\Services;

class VersionService
{
    protected $model;
    public function __construct($model)
    {
        $this->model = "App\\Models\\" . ucfirst($model) . "Version";
    }
    public function getLastVersion($id = null)
    {
        $query = $this->model::query();
        if ($id) {
            $query->where($this->model::id, $id);
        }
        return $query->max("version") ?? 0;
    }

    public function getNewVersions()
    {
        return $this->getLastVersion() + 1;
    }

    public function createVersion($column_id, $data, $id)
    {
        return $this->model::create([
            $column_id => $id,
            "data" => json_encode($data),
            "version" => $this->getNewVersions()
        ]);
    }
}
