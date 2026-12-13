<nav class="bg-gray-900 text-white">
    <div class="max-w-5xl mx-auto px-4 py-3 flex flex-col gap-3 md:flex-row md:items-center md:justify-between md:px-6">
        <a href="/courses" class="text-xl font-bold">Training Institute</a>

        <div class="flex flex-wrap items-center gap-2">
            <a href="/courses"
               class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->is('courses*') ? 'bg-gray-700' : '' }}">
                Courses
            </a>
            <a href="/students"
               class="px-3 py-2 rounded-md hover:bg-gray-700 {{ request()->is('students*') ? 'bg-gray-700' : '' }}">
                Students
            </a>
        </div>
    </div>
</nav>