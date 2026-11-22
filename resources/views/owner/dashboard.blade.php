<x-layouts::app :title="__('Owner panel')">
    <div class="flex flex-col gap-6">
        <flux:heading size="xl" level="1">{{ __('Owner panel') }}</flux:heading>

        <div class="rounded-xl border border-dashed border-zinc-300 p-8 text-center dark:border-zinc-700">
            <flux:heading>{{ __('Coming soon') }}</flux:heading>
            <flux:text class="mt-2">{{ __('This area will show the month revenue, upcoming appointments and the barbershop settings.') }}</flux:text>
        </div>
    </div>
</x-layouts::app>
