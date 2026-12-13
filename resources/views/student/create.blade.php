<x-layouts.app>
    <div class="w-full max-w-2xl mx-auto bg-white rounded-lg border border-gray-200 shadow-sm p-4 md:p-6">
        <h1 class="text-2xl font-bold text-gray-900 mb-1">Create Student</h1>
        <p class="text-sm text-gray-500 mb-6">Fill in the details below to add a new student.</p>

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

        <form action="/students" method="POST">
            @csrf

            <x-form-input label="Name" name="name" />
            <x-form-input label="Email" name="email" type="email" />
            <x-form-input label="Phone" name="phone" />
            <x-form-textarea label="Address" name="address" />
            <x-form-input label="Date of Birth" name="date_of_birth" type="date" />

            <div class="flex flex-col gap-3 sm:flex-row sm:justify-end mt-6">
                <a href="/students"
                   class="text-center bg-gray-200 text-gray-800 px-4 py-2 rounded-md cursor-pointer hover:bg-gray-300">
                    Cancel
                </a>
                <button type="submit"
                        class="bg-blue-600 text-white px-4 py-2 rounded-md cursor-pointer hover:bg-blue-700">
                    Create Student
                </button>
            </div>
        </form>
    </div>
</x-layouts.app>