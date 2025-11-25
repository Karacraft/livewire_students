<div>
    <a href="{{ route('students.create') }}" wire.navigate>Create New Student</a> 
    <input wire:model.live.debounce.500ms="search" type="text" placeholder="Search" id="search"  />
    <table>
        <thead>
            <tr>
                <th>
                    <x-sortable  
                        column="id" 
                        :$sortColumn 
                        :$sortDirection>ID
                    </x-sortable>
                </th>
                <th>
                    <x-sortable 
                        column="name" 
                        :$sortColumn 
                        :$sortDirection>Name
                    </x-sortable>
                </th>
                <th>
                    Email
                </th>
                <th>Class</th>
                <th>Section</th>
                {{-- <th>D.O.B</th> --}}
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach ($students as $student)
                <tr wire:key="student-{{ $student->id }}">
                    <td>{{ $student->id }}</td>
                    <td>{{ $student->name }}</td>
                    <td>{{ $student->email }}</td>
                    <td>{{ $student->class->name }}</td>
                    <td>{{ $student->section->name }}</td>
                    {{-- <td>{{ $student->date_of_birth }}</td> --}}
                    <td>
                        <a href="{{  route('students.edit',$student->id) }}" wire.navigate>Edit</a>
                        <a href="#" wire:click="deleteStudent({{ $student->id }})" wire:confirm="Are you sure!">Del</a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
 
    <div wire:loading style="background-color:white;color:blue;font-size:bold;">
        @include('components.app-logo')
    </div>

    <div>
        {{ $students->links() }}
    </div>
</div>