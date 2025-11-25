<?php

namespace App\Livewire\Student;

use App\Models\Student;
use Livewire\Component;
use Livewire\Attributes\Url;
use Livewire\WithPagination;
use Livewire\Attributes\Title;
use Illuminate\Database\Eloquent\Builder;

#[Title('Students')]
class ListStudents extends Component
{
    use WithPagination;

    public string $search = '';
    #[Url]
    public string $sortColumn = 'id';
    #[Url]
    public string $sortDirection = 'desc';

    public function render()
    {
        $query = Student::query();
        $query = $this->applySearch($query);
        $query = $this->applySort($query);

        return view('livewire.list-students', [
            'students' => $query->paginate(10),
        ]);
    }

    public function applySearch(Builder $query)
    {
        return $query->where('name','like','%' . $this->search . '%')
        ->orWhere('email','like','%' . $this->search . '%')
        ->orWhereHas('class', function($query){
            $query->where('name','like','%' . $this->search . '%');
        });
    }

    protected function applySort(Builder $query) // Builder is return type
    {
        return $query->orderBy($this->sortColumn,$this->sortDirection);
    }

    public function sortBy(string $column)
    {
        if ( $this->sortColumn === $column){
            $this->sortDirection = $this->sortDirection === 'asc' ? 'desc' : 'asc';
        } else {
            $this->sortDirection = 'asc';
            $this->sortColumn = $column;
        }
    }

    public function deleteStudent($studentId)
    {
        Student::find($studentId)->delete();
    }

    // public function queryString()
    // {
    //     return [
    //         'sortColumn',
    //         'sortDirection'
    //     ];
    // }
}
