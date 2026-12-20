<x-app-layout>
    <x-slot name="header">
        <x-header2>Impressum</x-header2>
    </x-slot>

    <div class="py-6">
        <div class="mx-auto max-w-7xl px-4 py-2 sm:px-6 lg:px-8">
            <div class="app-surface overflow-hidden p-4 sm:p-6">
                <x-header2>Impressum</x-header2>
                <div class="my-2">
                    <img src="{{ asset('images/impressum-contact-protected.png') }}" alt=" Information" width="180" data-protected>
                </div>

                <x-header2>Kontakt</x-header2>
                <div class="my-2">
                    <img src="{{ asset('images/impressum-mail-protected.png') }}" alt="Mail Contact Information"
                        width="200" data-protected>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
