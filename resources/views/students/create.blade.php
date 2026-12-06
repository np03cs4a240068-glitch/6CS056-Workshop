<x-layouts.app title="Create Student">
    <h1>Create Student</h1>

    <form method="POST" action="{{ route('students.store') }}">
        @csrf

        <div class="form-group">
            <label for="name">Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required>
            @error('name') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required>
            @error('email') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="phone">Phone</label>
            <input type="text" id="phone" name="phone" value="{{ old('phone') }}" required>
            @error('phone') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="address">Address</label>
            <textarea id="address" name="address" rows="3">{{ old('address') }}</textarea>
            @error('address') <p class="error">{{ $message }}</p> @enderror
        </div>

        <div class="form-group">
            <label for="date_of_birth">Date of Birth</label>
            <input type="date" id="date_of_birth" name="date_of_birth" value="{{ old('date_of_birth') }}">
            @error('date_of_birth') <p class="error">{{ $message }}</p> @enderror
        </div>

        <button type="submit" class="btn">Create Student</button>
        <a href="{{ route('students.index') }}">Cancel</a>
    </form>
</x-layouts.app>
