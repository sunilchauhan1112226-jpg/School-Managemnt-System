<x-filament-panels::page>
    <div class="space-y-5">

        {{-- Top Filter Card --}}
        <x-filament::section>
            <form wire:submit="loadStudents" class="grid grid-cols-1 gap-4 md:grid-cols-2 md:gap-6">
                {{ $this->form }}
            </form>
        </x-filament::section>

        {{-- Student List Card --}}
        @if (is_array($students) && count($students) > 0)
            <x-filament::section>
                <x-slot name="heading">
                    Students ({{ count($students) }})
                </x-slot>

                <x-slot name="headerEnd">
                    <div class="flex flex-wrap items-center gap-2">
                        <x-filament::button wire:click="markAllHoliday" color="gray" icon="heroicon-m-calendar">
                            Mark All as Holiday
                        </x-filament::button>
                        <x-filament::button wire:click="saveAttendance" color="primary" icon="heroicon-m-check">
                            Save Attendance
                        </x-filament::button>
                    </div>
                </x-slot>

                <div class="divide-y divide-gray-200 dark:divide-white/10">
                    @foreach ($students as $student)
                        <div class="flex flex-col justify-between gap-3 py-4 sm:flex-row sm:items-center sm:gap-4">

                            {{-- Student Info (Using Array Syntax) --}}
                            <div>
                                <p class="font-medium text-gray-950 dark:text-white">{{ $student['first_name'] }} {{ $student['last_name'] }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $student['student_id'] }}</p>
                            </div>

                            {{-- Toggle buttons --}}
                            <div class="flex flex-wrap items-center gap-2">
                                <x-filament::button
                                    wire:click="$set('attendanceStatus.{{ $student['id'] }}', 'present')"
                                    :color="$attendanceStatus[$student['id']] === 'present' ? 'success' : 'gray'"
                                    :outlined="$attendanceStatus[$student['id']] !== 'present'"
                                    size="sm">
                                    Present
                                </x-filament::button>

                                <x-filament::button
                                    wire:click="$set('attendanceStatus.{{ $student['id'] }}', 'absent')"
                                    :color="$attendanceStatus[$student['id']] === 'absent' ? 'danger' : 'gray'"
                                    :outlined="$attendanceStatus[$student['id']] !== 'absent'"
                                    size="sm">
                                    Absent
                                </x-filament::button>

                                <x-filament::button
                                    wire:click="$set('attendanceStatus.{{ $student['id'] }}', 'holiday')"
                                    :color="$attendanceStatus[$student['id']] === 'holiday' ? 'gray' : 'gray'"
                                    :outlined="$attendanceStatus[$student['id']] !== 'holiday'"
                                    size="sm">
                                    Holiday
                                </x-filament::button>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-5 flex flex-col-reverse gap-2 border-t border-gray-200 pt-4 dark:border-white/10 sm:flex-row sm:justify-end">
                    <x-filament::button wire:click="saveAttendance" color="primary" icon="heroicon-m-check" class="w-full sm:w-auto">
                        Save Attendance
                    </x-filament::button>
                </div>
            </x-filament::section>
        @elseif(!empty($data['grade']) && !empty($data['date']))
            <x-filament::section>
                <div class="text-center py-8">
                    <x-filament::icon icon="heroicon-o-users" class="mx-auto h-12 w-12 text-gray-400" />
                    <h3 class="mt-2 text-sm font-semibold text-gray-900 dark:text-white">No students found</h3>
                    <p class="mt-1 text-sm text-gray-500 dark:text-gray-400">There are no students registered in this class yet.</p>
                </div>
            </x-filament::section>
        @endif
    </div>
</x-filament-panels::page>
