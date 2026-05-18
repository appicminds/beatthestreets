<x-filament-panels::page>
    <form wire:submit.prevent="send">
        {{ $this->form }}

        <div class="mt-6 flex justify-end">
            <x-filament::button type="submit" color="primary" size="lg">
                Send Announcement
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
