<x-layouts.admin-layout title="Student Management">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/jquery.dataTables.min.css">

    <div x-data="{
        showModal: false,
        activeStudent: {},
        deleteUrl: '',
    
        openStudent(data, id) {
            this.activeStudent = data;
    
            let baseUrl = '{{ route('student.delete-student-page', ':id') }}';
            this.deleteUrl = baseUrl.replace(':id', id);
    
            this.showModal = true;
        }
    }">

        <div class="pb-4 border-b border-zinc-100 flex justify-between items-center">
            <div>
                <h3 class="text-lg font-bold text-zinc-900">Student Directory</h3>
                <p class="text-sm text-zinc-500 font-medium">Click any row to view full profile and addresses.</p>
            </div>
        </div>

        @if (session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative mb-6"
                role="alert">
                <span class="block sm:inline">{{ session('success') }}</span>
            </div>
        @endif


        <div class="bg-white rounded-2xl shadow-sm border border-zinc-100 overflow-hidden mt-6 p-4">
            <table id="studentsTable" class="w-full text-left border-collapse">
                <thead>
                    <tr>
                        <th>Roll No</th>
                        <th>Full Name</th>
                        <th>Gender</th>
                        <th>Date of Birth</th>
                        <th>Contact</th>
                        <th class="text-right">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($students as $student)
                        <tr @click="openStudent({
                                roll: '{{ $student->roll_no }}',
                                name: '{{ $student->last_name }}, {{ $student->first_name }} {{ $student->middle_name }}',
                                gender: '{{ $student->gender }}',
                                dob: '{{ \Carbon\Carbon::parse($student->date_of_birth)->format('F d, Y') }}',
                                contact: '{{ $student->contact }}',
                                permanent: '{{ $student->permanent_address }}',
                                present: '{{ $student->present_address }}'
                            }, '{{ $student->id }}')"
                            class="hover:bg-zinc-50/80 cursor-pointer transition-colors group">
                            <td class="font-mono text-xs font-bold text-zinc-600">{{ $student->roll_no }}</td>
                            <td>
                                <div class="flex items-center gap-3">
                                    <div
                                        class="w-9 h-9 rounded-full bg-zinc-100 flex items-center justify-center font-bold text-zinc-600 border border-zinc-200">
                                        {{ substr($student->first_name, 0, 1) }}{{ substr($student->last_name, 0, 1) }}
                                    </div>
                                    <div class="font-bold text-zinc-900">{{ $student->last_name }},
                                        {{ $student->first_name }}</div>
                                </div>
                            </td>
                            <td class="capitalize">{{ $student->gender }}</td>
                            <td>{{ \Carbon\Carbon::parse($student->date_of_birth)->format('M d, Y') }}</td>
                            <td class="text-zinc-600">{{ $student->contact }}</td>
                            <td class="text-right" @click.stop>
                                <a href="{{ route('student.edit-student-page', $student->id) }}"
                                    class="p-2 text-zinc-400 hover:text-amber-600 inline-block">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                            d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z">
                                        </path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div x-show="showModal"
            class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-zinc-900/60 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300" x-transition:enter-start="opacity-0 scale-95"
            x-transition:enter-end="opacity-100 scale-100" x-cloak>

            <div @click.away="showModal = false"
                class="bg-white rounded-3xl shadow-2xl max-w-lg w-full overflow-hidden border border-zinc-200">
                <div class="px-8 py-6 border-b border-zinc-100 bg-zinc-50/50 flex justify-between items-center">
                    <div>
                        <h2 class="text-xl font-bold text-zinc-900">Student Information</h2>
                        <p class="text-xs font-medium text-zinc-500 mt-1 uppercase tracking-wider"
                            x-text="'Roll: ' + activeStudent.roll"></p>
                    </div>
                    <button @click="showModal = false" class="text-zinc-400 hover:text-zinc-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>

                <div class="p-8 space-y-6">
                    <div class="grid grid-cols-2 gap-6">
                        <div class="col-span-2">
                            <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Full Name</label>
                            <p class="text-lg font-bold text-zinc-900" x-text="activeStudent.name"></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Gender</label>
                            <p class="text-zinc-700 capitalize font-semibold" x-text="activeStudent.gender"></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Date of
                                Birth</label>
                            <p class="text-zinc-700 font-semibold" x-text="activeStudent.dob"></p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Contact
                                Details</label>
                            <p class="text-zinc-700 font-semibold" x-text="activeStudent.contact"></p>
                        </div>
                    </div>

                    <div class="space-y-4 pt-4 border-t border-zinc-100">
                        <div>
                            <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Present
                                Address</label>
                            <p class="text-sm text-zinc-600 leading-relaxed" x-text="activeStudent.present || 'N/A'">
                            </p>
                        </div>
                        <div>
                            <label class="block text-[10px] font-bold text-zinc-400 uppercase mb-1">Permanent
                                Address</label>
                            <p class="text-sm text-zinc-600 leading-relaxed" x-text="activeStudent.permanent || 'N/A'">
                            </p>
                        </div>
                    </div>
                </div>

                <div class="px-8 py-6 bg-zinc-50 flex justify-between items-center gap-3">
                    <form :action="deleteUrl" method="POST"
                        onsubmit="return confirm('Are you absolutely sure you want to delete this student record? This action cannot be undone.');">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                            class="flex items-center gap-2 px-4 py-2 text-rose-600 hover:bg-rose-50 rounded-xl text-sm font-bold transition-all">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-4v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                </path>
                            </svg>
                            Delete Record
                        </button>
                    </form>
                    <button @click="showModal = false"
                        class="px-6 py-2 bg-zinc-900 text-white rounded-xl text-sm font-bold hover:shadow-lg hover:shadow-zinc-900/20 transition-all">
                        Close
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script>
        $(document).ready(function() {
            $('#studentsTable').DataTable({
                "pageLength": 10,
                "responsive": true,
                "language": {
                    "search": "",
                    "searchPlaceholder": "Search directory...",
                    "lengthMenu": "_MENU_ per page"
                },
                "columnDefs": [{
                    "orderable": false,
                    "targets": 5
                }],
                "order": [
                    [1, 'asc']
                ]
            });
        });
    </script>
</x-layouts.admin-layout>
