@php
    $events = [
        ['id' => '1', 'title' => 'Event Conf.', 'start' => now()->format('Y-m-d'), 'allDay' => true, 'extendedProps' => ['calendar' => 'Danger']],
        ['id' => '2', 'title' => 'Meeting', 'start' => now()->addDay()->format('Y-m-d'), 'allDay' => true, 'extendedProps' => ['calendar' => 'Success']],
        ['id' => '3', 'title' => 'Workshop', 'start' => now()->addDays(2)->format('Y-m-d'), 'end' => now()->addDays(3)->format('Y-m-d'), 'allDay' => true, 'extendedProps' => ['calendar' => 'Primary']],
    ];
@endphp

<x-layouts.admin title="Calendar">
    <x-shared.page-breadcrumb pageTitle="Calendar" />

    <div x-data="fullCalendarWidget(@js($events))" class="rounded-2xl border border-gray-200 bg-white dark:border-gray-800 dark:bg-white/[0.03]">
        <div class="custom-calendar">
            <div x-ref="calendar" class="min-h-screen"></div>
        </div>

        <x-base.modal state="modalOpen" size="lg">
            <x-slot:header>
                <h3 class="text-lg font-semibold text-gray-800 dark:text-white/90" x-text="editingId ? 'Edit Event' : 'Add Event'"></h3>
            </x-slot:header>

            <p class="text-sm text-gray-500 dark:text-gray-400">
                Plan your next big moment: schedule or edit an event to stay on track
            </p>

            <div class="mt-8">
                <div>
                    <x-base.label>Event Title</x-base.label>
                    <x-base.input type="text" x-model="form.title" />
                </div>

                <div class="mt-6">
                    <x-base.label>Event Color</x-base.label>
                    <div class="flex flex-wrap items-center gap-4 sm:gap-5">
                        @foreach (['Danger', 'Success', 'Primary', 'Warning'] as $color)
                            <x-base.radio
                                name="event-level"
                                :value="$color"
                                :label="$color"
                                x-model="form.calendar"
                            />
                        @endforeach
                    </div>
                </div>

                <div class="mt-6">
                    <x-base.label>Enter Start Date</x-base.label>
                    <x-base.input type="date" x-model="form.start" />
                </div>

                <div class="mt-6">
                    <x-base.label>Enter End Date</x-base.label>
                    <x-base.input type="date" x-model="form.end" />
                </div>
            </div>

            <x-slot:footer>
                <x-base.button variant="outline" @click="close()">Close</x-base.button>
                <x-base.button @click="save()">
                    <span x-text="editingId ? 'Update Changes' : 'Add Event'">Add Event</span>
                </x-base.button>
                <x-base.button variant="danger" x-show="editingId" x-cloak @click="remove()">
                    Delete Event
                </x-base.button>
            </x-slot:footer>
        </x-base.modal>
    </div>
</x-layouts.admin>
