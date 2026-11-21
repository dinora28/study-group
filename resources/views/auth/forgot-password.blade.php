<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Забули пароль? Не проблема. Вкажіть адресу електронної пошти, і ми надішлемо посилання для скидання пароля.') }}
    </div>

    <!-- Session Status -->
    <x-auth-session-status class="mb-4" :status="session('status')" />

    <form method="POST" action="{{ route('password.email') }}">
        @csrf

        <!-- Email Address -->
        <div>
            <x-input-label for="email" :value="__('Електронна пошта')" />
            <x-text-input id="email" class="block mt-1 w-full" type="email" name="email" :value="old('email')" required autofocus />
            <x-input-error :messages="$errors->get('email')" class="mt-2" />
        </div>

        <div class="flex items-center justify-end mt-4">
            <x-primary-button>
                {{ __('Надіслати посилання для скидання пароля') }}
            </x-primary-button>
        </div>
    </form>
</x-guest-layout>
