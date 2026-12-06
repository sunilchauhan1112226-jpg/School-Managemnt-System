<x-filament-panels::page>
    <div class="space-y-6">

        <x-filament::section>
            <form wire:submit="loadStudents" class="grid grid-cols-1">
                {{ $this->form }}
            </form>
        </x-filament::section>

        @if (is_array($students) && count($students) > 0)
            <x-filament::section>
                <x-slot name="heading">
                    Students ({{ count($students) }})
                </x-slot>

                <x-slot name="headerEnd">
                    <x-filament::button wire:click="saveFees" color="primary" icon="heroicon-m-check">
                        Save All Bills
                    </x-filament::button>
                </x-slot>

                <div class="divide-y divide-gray-200 dark:divide-white/10">
                    @foreach ($students as $student)
                        <div class="py-6 flex flex-col md:flex-row md:items-center justify-between gap-6">

                            <div class="w-full md:w-1/3">
                                <p class="font-bold text-gray-950 dark:text-white text-lg">{{ $student['first_name'] }} {{ $student['last_name'] }}</p>
                                <p class="text-sm text-gray-500 dark:text-gray-400">{{ $student['student_id'] }}</p>
                            </div>

                            <div class="w-full md:w-2/3 grid grid-cols-1 sm:grid-cols-3 gap-4">

                                <div>
                                    <x-filament::input.wrapper>
                                        <x-filament::input
                                            type="text"
                                            wire:model="fees.{{ $student['id'] }}.title"
                                            placeholder="e.g. Tuition Fee"
                                        />
                                    </x-filament::input.wrapper>
                                </div>

                                <div>
                                    <x-filament::input.wrapper prefix="Rs.">
                                        <x-filament::input
                                            type="number"
                                            wire:model="fees.{{ $student['id'] }}.amount"
                                            placeholder="Amount"
                                        />
                                    </x-filament::input.wrapper>
                                </div>

                                <div>
                                    <x-filament::input.wrapper>
                                        <x-filament::input
                                            type="date"
                                            wire:model="fees.{{ $student['id'] }}.due_date"
                                        />
                                    </x-filament::input.wrapper>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="mt-6 flex justify-end">
                    <x-filament::button wire:click="saveFees" color="primary" icon="heroicon-m-check">
                        Save All Bills
                    </x-filament::button>
                </div>
            </x-filament::section>
        @elseif(!empty($data['grade']))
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
