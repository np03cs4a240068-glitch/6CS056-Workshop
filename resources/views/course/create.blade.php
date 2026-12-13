<x-layouts.app>
    <div class="w-full max-w-2xl mx-auto bg-white rounded-lg border border-gray-200 shadow-sm p-4 md:p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Create Course</h1>
        <p class="text-sm text-gray-500 mb-6">Fill in the details below to add a new course.</p>

        @if($errors->any())
            <div class="mb-4 rounded-md border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700">
                <p class="font-semibold mb-1">Please fix the following errors:</p>
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="/courses" method="POST">
            @csrf

            <x-form-input label="Name" name="name" />
            <x-form-textarea label="Description" name="description" />

            <div class="grid grid-cols-1 md:grid-cols-2 md:gap-4">
                <x-form-input label="Duration (weeks)" name="duration" type="number" min="1" />
                <x-form-input label="Fee" name="fee" type="number" step="0.01" min="0" />
            </div>

            <x-form-select label="Difficulty" name="difficulty">
                <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
            </x-form-select>

            <div class="mb-4 flex items-center gap-2">
                <input type="checkbox" id="is_active" name="is_active" value="1"
                       class="h-4 w-4 rounded border-gray-300"
                       {{ old('is_active', true) ? 'checked' : '' }}>
                <label for="is_active" class="text-sm font-medium text-gray-700">Active</label>
            </div>

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end mt-6">
                <a href="/courses"
                   class="text-center bg-gray-200 text-gray-800 px-4 py-2 rounded-md cursor-pointer hover:bg-gray-300">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">
                    Create Course
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>