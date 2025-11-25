<?php

namespace App\Livewire\Student;

use App\Models\Classes;
use Livewire\Component;
use Livewire\Attributes\Title;
use Livewire\Attributes\Validate;
use App\Livewire\Forms\Student\CreateStudentForm;

#[Title('Create Student')]
class CreateStudent extends Component
{
    public CreateStudentForm $form;

    #[Validate('required|integer')]
    public $class_id;
  
    public function updatedClassId($value)
    {
        $this->form->setSection($value);
    }

    public function render()
    {
        return view('livewire.create-student',[
            'classes' => Classes::all()
        ]);
    }

    public function addStudent()
    {
        $this->validate();
        $this->form->storeStudent($this->class_id);
        return $this->redirect(route('students.index'), navigate:true );
    }

}
