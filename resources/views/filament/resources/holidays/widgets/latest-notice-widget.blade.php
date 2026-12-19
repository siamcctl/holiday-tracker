<x-filament-widgets::widget>
    <x-filament::section>
        {{-- Widget content --}}

        {{-- <h1>Hello World!!</h1> --}}

        @if ($this->latestHolidayNotice)
        <div class="rounded-xl bg-white dark:bg-gray-900 shadow-sm ring-1 ring-gray-950/5 dark:ring-white/10">
            {{-- Header --}}
            <div class="px-6 py-3 border-b border-gray-200 dark:border-white/10">
                <h3 class="text-sm font-semibold text-gray-950 dark:text-white">Holiday Notice</h3>
            </div>

            {{-- Body --}}
            <div class="px-6 py-4 flex items-center justify-between gap-4">
                <p class="text-sm text-gray-700 dark:text-gray-300 truncate">
                    {{ $this->latestHolidayNotice->name }}
                </p>

                <div class="shrink-0">
                    {{ $this->viewHolidayNoticeAction }}
                </div>
            </div>
        </div>

        <x-filament-actions::modals />
        @endif


    </x-filament::section>
</x-filament-widgets::widget>