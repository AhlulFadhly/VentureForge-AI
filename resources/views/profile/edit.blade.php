<x-app-layout>

    <x-slot name="header">
        <div class="mx-auto">

            <h1 class="text-3xl md:text-4xl font-bold tracking-tighter text-[#111111]">
                Profile Settings
            </h1>

            <p class="mt-4 text-lg text-mb-text-muted max-w-2xl">
                Manage your account information, password, and security settings.
            </p>

        </div>
    </x-slot>

    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 mt-10 pb-10">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">

            <section class="rounded-[40px] bg-mb-surface-alt p-10 h-full">
                @include('profile.partials.update-profile-information-form')
            </section>

            <section class="rounded-[40px] bg-mb-surface-alt p-10 h-full">
                @include('profile.partials.update-password-form')
            </section>

            <section class="rounded-[40px] bg-mb-surface-alt p-10 md:col-span-2">
                @include('profile.partials.delete-user-form')
            </section>

        </div>

    </div>

</x-app-layout>
