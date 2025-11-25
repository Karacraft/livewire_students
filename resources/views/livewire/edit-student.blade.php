 <div class="flex-container">
    <form wire:submit="updateStudent">
        @csrf
        <div class="flex-col">
            <label for="name">Name:</label>
            <input type="text" id="name" wire:model="form.name">
            @error('form.name') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="email">Email:</label>
            <input type="email" id="email" wire:model="email">
            @error('email') <span class="error">{{ $message }}</span> @enderror
        </div>

        <div>
            <label for="class_id">Class</label>
            <select id="class_id" wire:model.live="class_id">
                <option value="">Select Class</option>
                @foreach ($classes as $class)
                    <option value="{{ $class->id }}">{{ $class->name }}</option>
                @endforeach
            </select>
            @error('class_id') <span class="error">{{ $message }}</span> @enderror
        </div>
        
        <div>
            {{-- Section is dependent Dropdown --}}
            <label for="section_id">Section</label>
            <select id="section_id" wire:model="form.section_id">
                <option value="">Select Section</option>
                @foreach ($form->sections as $section)
                    <option value="{{ $section->id }}">{{ $section->name }}</option>
                @endforeach
            </select>
            @error('form.section_id') <span class="error">{{ $message }}</span> @enderror
        </div>
        <button type="button">Cancel</button>
        <button type="submit">Save</button>
    </form>
</div>
