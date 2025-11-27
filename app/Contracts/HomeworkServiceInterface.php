<?php 

namespace App\Contracts;
use illuminate\Database\Eloquent\Collection;
interface HomeworkServiceInterface 
{
    public function all(): Collection;
    public function find(int $id);
    public function create(array $data);
    public function update(int $id, array $data);
    public function delete(int $id):bool;
}