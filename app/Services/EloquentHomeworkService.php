<?php
namespace App\Services;
use App\Contracts\HomeworkServiceInterface;
use App\Models\Homework;
use Illuminate\Database\Eloquent\Collection;

class EloquentHomeworkService implements HomeworkServiceInterface 
{
    public function all(): Collection
    {
        return Homework::all();
    }

    public function find(int $id)
    {
        return Homework::find($id);
    }

    public function create(array $data)
    {
        return Homework::create($data);
    }

    public function update(int $id, array $data)
    {
        $hm = Homework::findOrFail($id);
        if ($hm) {
            $hm->update($data);
            return $hm;
        }
        return null;
    }

    public function delete(int $id): bool
    {
        $hm = Homework::findOrFail($id);
        if ($hm) {
            return (bool) $hm->delete();
        }
        return false;
    }
}