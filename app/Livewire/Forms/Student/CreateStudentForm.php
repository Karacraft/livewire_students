<?php

namespace App\Livewire\Forms\Student;

use Livewire\Form;
use App\Models\Section;
use App\Models\Student;
use Livewire\Attributes\Validate;

class CreateStudentForm extends Form
{
    #[Validate('required|string|max:255')]
    public $name;
    #[Validate('required|email|unique:students,email')]
    public $email;
    #[Validate('required|integer')]
    public $section_id;

    public $sections = [];

    public function storeStudent($class_id)
    {
        $this->validate();
        
        Student::create([
            'name' => $this->name,
            'email' => $this->email,
            'class_id' => $class_id,
            'section_id' => $this->section_id,
        ]);

        session()->flash('message', 'Student created successfully.');
    }

    public function setSection($class_id)
    {
        $this->sections = Section::where('class_id',$class_id)->get();
    }
}
