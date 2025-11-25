<?php

namespace App\Livewire\Forms\Student;

use Livewire\Form;
use App\Models\Section;
use App\Models\Student;
use Livewire\Attributes\Validate;

class UpdateStudentForm extends Form
{
    public ?Student $student; //? means null

    #[Validate('required|string|max:255')]
    public $name;
    #[Validate('required|integer')]
    public $section_id;

    public $sections = [];

    public function setStudent(Student $student)
    {
        $this->student = $student;
        $this->fill($student->only([
            'name',
            'section_id',
        ]));
        $this->sections = Section::where('class_id', $student->class_id)->get();
    }

    public function updateStudent($class_id, $email)
    {
        $this->validate();
        $this->student->update([
            'name' => $this->name,
            'email' => $email,
            'class_id' => $class_id,
            'section_id' => $this->section_id,
        ]);

        return redirect(route('students.index'));
    }

    public function setSections($class_id)
    {
        $this->sections = Section::where('class_id', $class_id)->get();
    }
}
