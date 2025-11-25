<?php

namespace App\Livewire\Student;

use App\Models\Classes;
use App\Models\Student;
use Livewire\Component;
use Livewire\Attributes\Title;
use App\Livewire\Forms\Student\UpdateStudentForm;

#[Title('Edit Student')]
class EditStudent extends Component
{

    public UpdateStudentForm $form;
    public Student $student;

    public $class_id;
    public $email;

    public function mount()
    {
        $this->form->setStudent($this->student);

        $this->fill($this->student->only([
            'class_id',
            'email'
        ]));
    }

    public function updateStudent()
    {
        $this->validate([
            'email' => 'required|email|unique:students,email,' . $this->student->id,
            'class_id' => 'required',
        ]);

        $this->form->updateStudent($this->class_id, $this->email);
        return $this->redirect(route('students.index'), navigate: true);
    }

    public function updatedClassId($value)
    {
        $this->form->setSections($value);
    }

    public function render()
    {
        return view('livewire.edit-student', [
            'classes' => Classes::all(),
        ]);
    }

}
