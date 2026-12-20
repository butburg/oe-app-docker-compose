<x-app-layout>
    <x-slot name="header">
        <x-header2>Profile settings</x-header2>
    </x-slot>

    <div class="py-5 sm:py-8">

        <div class="mx-auto max-w-7xl space-y-4 px-4 sm:space-y-5 sm:px-6 lg:px-8">
            <!-- New Section for Profile Image Update -->
            <div
                class="app-surface p-4 sm:p-6">
                <div class="max-w-xl">
                    @include('profile.partials.update-profile-image-form')
                </div>
            </div>

            <div
            class="app-surface-accent p-4 sm:p-6">
            <div class="max-w-xl">
                @include('profile.partials.update-description-form')
            </div>
        </div>

            <div id="notifications" class="app-surface scroll-mt-20 p-4 sm:p-6">
                <div class="max-w-xl">
                    @include('profile.partials.update-notification-settings-form')
                </div>
            </div>

            <div
                class="app-surface p-4 sm:p-6">
                <div class="max-w-xl">
                    @include('profile.partials.update-password-form')
                </div>
            </div>

            <div
                class="app-surface-accent p-4 sm:p-6">
                <div class="flex flex-col lg:flex-row lg:items-start lg:gap-1">
                    <div class="max-w-xl">
                        @include('profile.partials.update-profile-information-form')
                    </div>

                    {{-- info box --}}
                    <div class="mt-4 max-w-xl flex-shrink-0 lg:ml-4">
                        <div class="flex rounded-md border border-rose-400/30 bg-rose-500/10 p-4 text-sm text-rose-100"
                            role="alert">
                            <x-icons.information class="me-3 mt-[2px] inline h-4 w-4 flex-shrink-0" />
                            <span class="sr-only">Info</span>
                            <div>
                                <span class="font-medium">Keep in mind if you
                                    want to change your username:</span>
                                <ul class="mt-2 list-outside list-disc space-y-1 pl-5 leading-6">
                                    <li>A username is how others recognize you.
                                    </li>
                                    <li>You can only change your username once a
                                        month.</li>
                                    <li>All your previous posts and comments
                                        will display the new username.</li>
                                    <li>Sometimes, your old username may be
                                        shown as "formerly known as".</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div
                class="app-surface p-4 sm:p-6">
                <div class="max-w-xl">
                    @include('profile.partials.delete-user-form')
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
