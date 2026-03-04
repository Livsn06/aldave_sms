<x-layouts.admin-layout title="Edit Student">
    <div class="max-w-4xl mx-auto space-y-6 px-4 sm:px-0">
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
            <div>
                <h2 class="text-2xl font-extrabold text-zinc-900 tracking-tight">Update Student Information</h2>
                <p class="text-sm text-zinc-500 font-medium">Refining record for:
                    <span class="text-amber-600 font-bold">{{ $student->first_name }} {{ $student->last_name }}</span>
                </p>
            </div>
            <a href="{{ route('student.student-table-page') }}"
                class="inline-flex items-center gap-2 text-sm font-bold text-zinc-500 hover:text-zinc-900 transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to Student List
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

        <form action="{{ route('student.update', $student->id) }}" method="POST" class="space-y-6">
            @csrf
            @method('PUT')

            <input type="hidden" name="id" value="{{ $student->id }}">

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-zinc-100 shadow-sm">
                <div class="flex items-center gap-2 mb-6 text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l9-5-9-5-9 5 9 5z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 14l6.16-3.422a12.083 12.083 0 01.665 6.479A11.952 11.952 0 0012 20.055a11.952 11.952 0 00-6.824-2.998 12.078 12.078 0 01.665-6.479L12 14z" />
                    </svg>
                    <h3 class="font-bold uppercase tracking-wider text-xs">Academic Identifiers</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-2">
                        <label for="roll_no" class="text-xs font-bold text-zinc-700 uppercase px-1">Roll Number /
                            ID</label>
                        <input type="text" name="roll_no" id="roll_no"
                            value="{{ old('roll_no', $student->roll_no) }}" placeholder="e.g. 202600021"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:ring-4 focus:ring-amber-500/10 focus:border-amber-500 outline-none transition-all @error('roll_no') border-rose-500 bg-rose-50 @enderror">
                        @error('roll_no')
                            <p class="text-[10px] font-bold text-rose-500 mt-1 uppercase px-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-zinc-100 shadow-sm">
                <div class="flex items-center gap-2 mb-6 text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z" />
                    </svg>
                    <h3 class="font-bold uppercase tracking-wider text-xs">Personal Details</h3>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                    <div class="space-y-2">
                        <label for="first_name" class="text-xs font-bold text-zinc-700 uppercase px-1">First
                            Name</label>
                        <input type="text" name="first_name" id="first_name"
                            value="{{ old('first_name', $student->first_name) }}"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all @error('first_name') border-rose-500 @enderror">
                        @error('first_name')
                            <p class="text-[10px] font-bold text-rose-500 mt-1 uppercase px-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="middle_name" class="text-xs font-bold text-zinc-700 uppercase px-1">Middle
                            Name</label>
                        <input type="text" name="middle_name" id="middle_name"
                            value="{{ old('middle_name', $student->middle_name) }}"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all">
                    </div>
                    <div class="space-y-2">
                        <label for="last_name" class="text-xs font-bold text-zinc-700 uppercase px-1">Last Name</label>
                        <input type="text" name="last_name" id="last_name"
                            value="{{ old('last_name', $student->last_name) }}"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all @error('last_name') border-rose-500 @enderror">
                        @error('last_name')
                            <p class="text-[10px] font-bold text-rose-500 mt-1 uppercase px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="gender" class="text-xs font-bold text-zinc-700 uppercase px-1">Gender</label>
                        <div class="relative">
                            <select name="gender" id="gender"
                                class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all appearance-none cursor-pointer @error('gender') border-rose-500 @enderror">
                                <option value="">Select Gender</option>
                                <option value="male" @selected(old('gender', strtolower($student->gender)) == 'male')>Male</option>
                                <option value="female" @selected(old('gender', strtolower($student->gender)) == 'female')>Female</option>
                            </select>
                            <div
                                class="absolute inset-y-0 right-0 flex items-center px-4 pointer-events-none text-zinc-400">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path d="M19 9l-7 7-7-7" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </svg>
                            </div>
                        </div>
                        @error('gender')
                            <p class="text-[10px] font-bold text-rose-500 mt-1 uppercase px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="date_of_birth" class="text-xs font-bold text-zinc-700 uppercase px-1">Date of
                            Birth</label>
                        <input type="date" name="date_of_birth" id="date_of_birth"
                            value="{{ old('date_of_birth', $student->date_of_birth ? \Carbon\Carbon::parse($student->date_of_birth)->format('Y-m-d') : '') }}"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all @error('date_of_birth') border-rose-500 @enderror">
                        @error('date_of_birth')
                            <p class="text-[10px] font-bold text-rose-500 mt-1 uppercase px-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="space-y-2">
                        <label for="contact" class="text-xs font-bold text-zinc-700 uppercase px-1">Contact
                            Number</label>
                        <input type="text" name="contact" id="contact"
                            value="{{ old('contact', $student->contact) }}" placeholder="09XXXXXXXXX"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all @error('contact') border-rose-500 @enderror">
                        @error('contact')
                            <p class="text-[10px] font-bold text-rose-500 mt-1 uppercase px-1">{{ $message }}</p>
                        @enderror
                    </div>
                </div>
            </div>

            <div class="bg-white p-6 sm:p-8 rounded-3xl border border-zinc-100 shadow-sm">
                <div class="flex items-center gap-2 mb-6 text-amber-600">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z" />
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M15 11a3 3 0 11-6 0 3 3 0 016 0z" />
                    </svg>
                    <h3 class="font-bold uppercase tracking-wider text-xs">Address Information</h3>
                </div>

                <div class="grid grid-cols-1 gap-6">
                    <div class="space-y-2">
                        <label for="present_address" class="text-xs font-bold text-zinc-700 uppercase px-1">Present
                            Address</label>
                        <textarea name="present_address" id="present_address" rows="2"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all resize-none min-h-[80px] @error('present_address') border-rose-500 @enderror">{{ old('present_address', $student->present_address) }}</textarea>
                        @error('present_address')
                            <p class="text-[10px] font-bold text-rose-500 mt-1 uppercase px-1">{{ $message }}</p>
                        @enderror
                    </div>
                    <div class="space-y-2">
                        <label for="permanent_address"
                            class="text-xs font-bold text-zinc-700 uppercase px-1">Permanent Address</label>
                        <textarea name="permanent_address" id="permanent_address" rows="2"
                            class="w-full px-4 py-3 bg-zinc-50 border border-zinc-200 rounded-xl text-sm focus:border-amber-500 outline-none transition-all resize-none min-h-[80px]">{{ old('permanent_address', $student->permanent_address) }}</textarea>
                    </div>
                </div>
            </div>

            <div class="flex flex-col-reverse sm:flex-row items-center justify-end gap-4 pb-12">
                <button type="reset"
                    class="w-full sm:w-auto px-6 py-3 text-sm font-bold text-zinc-400 hover:text-zinc-900 transition-all text-center">
                    Reset Changes
                </button>
                <button type="submit"
                    class="w-full sm:w-auto px-10 py-3 bg-zinc-900 text-amber-500 font-bold rounded-2xl shadow-xl shadow-zinc-200 hover:shadow-amber-500/20 transition-all active:scale-95 text-center">
                    Save Updated Record
                </button>
            </div>
        </form>
    </div>
</x-layouts.admin-layout>
