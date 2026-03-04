<x-layouts.admin-layout title="New Student">
    <div class="max-w-4xl mx-auto space-y-6 px-4 sm:px-0">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-zinc-900 tracking-tight">Register New Student</h2>
                <p class="text-sm text-zinc-500 font-medium">Please fill in all the required information to create a
                    student profile.</p>
            </div>
            <a href="{{ route('student.student-table-page') }}"
                class="text-sm font-bold text-zinc-500 hover:text-zinc-900 transition-colors inline-flex items-center">
                &larr; Back to Student List
            </a>
        </div>

        @if (session('success'))
            <div class="bg-green-50 border border-green-200 text-green-700 px-4 py-3 rounded-xl relative mb-6 flex items-center gap-3"
                role="alert">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                </svg>
                <span class="block sm:inline font-medium text-sm">{{ session('success') }}</span>
            </div>
        @endif

        <form action="{{ route('student.store') }}" method="POST" class="space-y-6">
            @csrf

            <div class="bg-white p-6 rounded-2xl border border-zinc-100 shadow-sm">
                <div class="flex items-center gap-2 mb-6 text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l9-5-9-5-9 5 9 5z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z">
                        </path>
                    </svg>
                    <h3 class="font-bold uppercase tracking-wider text-xs">Academic Identifiers</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="roll_no" class="text-xs font-bold text-zinc-700 uppercase">Roll Number / ID</label>
                        <input type="text" value="{{ old('roll_no') }}" name="roll_no" id="roll_no"
                            placeholder="e.g. 202600021"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 outline-none transition-all">
                        @error('roll_no')
                            <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-zinc-100 shadow-sm">
                <div class="flex items-center gap-2 mb-6 text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                    <h3 class="font-bold uppercase tracking-wider text-xs">Personal Information</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label for="first_name" class="text-xs font-bold text-zinc-700 uppercase">First Name</label>
                        <input type="text" value="{{ old('first_name') }}" name="first_name" id="first_name"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all">
                        @error('first_name')
                            <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="middle_name" class="text-xs font-bold text-zinc-700 uppercase">Middle Name</label>
                        <input type="text" value="{{ old('middle_name') }}" name="middle_name" id="middle_name"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all">
                        @error('middle_name')
                            <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="last_name" class="text-xs font-bold text-zinc-700 uppercase">Last Name</label>
                        <input type="text" value="{{ old('last_name') }}" name="last_name" id="last_name"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all">
                        @error('last_name')
                            <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="gender" class="text-xs font-bold text-zinc-700 uppercase">Gender</label>
                        <div class="relative">
                            <select name="gender" id="gender"
                                class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all appearance-none cursor-pointer">
                                <option @if (old('gender') == 'male') selected @endif value="male">Male</option>
                                <option @if (old('gender') == 'female') selected @endif value="female">Female</option>
                            </select>
                            <div
                                class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-zinc-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" stroke-width="2"></path>
                                </svg>
                            </div>
                        </div>
                        @error('gender')
                            <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="date_of_birth" class="text-xs font-bold text-zinc-700 uppercase">Date of
                            Birth</label>
                        <input type="date" value="{{ old('date_of_birth') }}" name="date_of_birth"
                            id="date_of_birth"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all">
                        @error('date_of_birth')
                            <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="contact" class="text-xs font-bold text-zinc-700 uppercase">Contact Number</label>
                        <input type="text" value="{{ old('contact') }}" name="contact" id="contact"
                            placeholder="09XXXXXXXXX"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all">
                        @error('contact')
                            <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 rounded-2xl border border-zinc-100 shadow-sm">
                <div class="flex items-center gap-2 mb-6 text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z">
                        </path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    </svg>
                    <h3 class="font-bold uppercase tracking-wider text-xs">Address Information</h3>
                </div>

                <div class="grid grid-cols-1 gap-6">
                    <div class="space-y-2">
                        <label for="present_address" class="text-xs font-bold text-zinc-700 uppercase">Present
                            Address</label>
                        <textarea name="present_address" id="present_address" rows="2"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all resize-none min-h-[80px]">{{ old('present_address') }}</textarea>
                        @error('present_address')
                            <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="permanent_address" class="text-xs font-bold text-zinc-700 uppercase">Permanent
                            Address</label>
                        <textarea name="permanent_address" id="permanent_address" rows="2"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all resize-none min-h-[80px]">{{ old('permanent_address') }}</textarea>
                        @error('permanent_address')
                            <p class="text-xs text-rose-500 mt-2">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-4 pb-12">
                <button type="reset"
                    class="w-full sm:w-auto px-6 py-3 text-sm font-bold text-zinc-500 hover:text-zinc-900 transition-all text-center">
                    Reset Form
                </button>
                <button type="submit"
                    class="w-full sm:w-auto px-10 py-3 bg-black text-amber-500 font-bold rounded-xl shadow-lg shadow-amber-500/10 hover:shadow-amber-500/20 transition-all active:scale-95 text-center">
                    Save Student Record
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin-layout>
