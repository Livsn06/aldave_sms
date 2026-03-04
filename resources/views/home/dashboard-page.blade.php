<x-layouts.admin-layout title="Dashboard">
    <div class="p-6">
        <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Total Departments Card -->
            <div class="bg-white shadow rounded-lg p-5 flex items-center justify-between">
                <div>
                    <p class="text-gray-500">Total Departments</p>
                    <p class="text-2xl font-semibold">{{ $totalDepartments ?? 0 }}</p>
                </div>
                <div class="bg-blue-100 text-blue-600 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M3 21h18M5 21V7l7-4 7 4v14M9 21v-6h6v6" />
                    </svg>
                </div>
            </div>


            <!-- Total Courses Card -->
            <div class="bg-white shadow rounded-lg p-5 flex items-center justify-between">
                <div>
                    <p class="text-gray-500">Total Courses</p>
                    <p class="text-2xl font-semibold">{{ $totalCourses ?? 0 }}</p>
                </div>
                <div class="bg-green-100 text-green-600 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 6l-2 4H6l3 3-1 5 4-2 4 2-1-5 3-3h-4l-2-4z" />
                    </svg>
                </div>
            </div>


            <!-- Total Students Card -->
            <div class="bg-white shadow rounded-lg p-5 flex items-center justify-between">
                <div>
                    <p class="text-gray-500">Total Students</p>
                    <p class="text-2xl font-semibold">{{ $stats['studentCount'] ?? 0 }}</p>
                </div>
                <div class="bg-yellow-100 text-yellow-600 p-3 rounded-full">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" fill="none" viewBox="0 0 24 24"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M5.121 17.804A9 9 0 1118.88 6.196M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                </div>
            </div>
        </div>
    </div>
</x-layouts.admin-layout>
