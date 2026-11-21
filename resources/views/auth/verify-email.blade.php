<x-guest-layout>
    <div class="mb-4 text-sm text-gray-600">
        {{ __('Дякуємо за реєстрацію! Перед початком роботи підтвердіть адресу електронної пошти за посиланням, яке ми надіслали. Якщо лист не надійшов, ми надішлемо ще один.') }}
    </div>

    @if (session('status') == 'verification-link-sent')
        <div class="mb-4 font-medium text-sm text-green-600">
            {{ __('Нове посилання для підтвердження надіслано на адресу, вказану під час реєстрації.') }}
        </div>
    @endif

    <div class="mt-4 flex items-center justify-between">
        <form method="POST" action="{{ route('verification.send') }}">
            @csrf

            <div>
                <x-primary-button>
                    {{ __('Надіслати повторно лист підтвердження') }}
                </x-primary-button>
            </div>
        </form>

        <form method="POST" action="{{ route('logout') }}">
            @csrf

            <button type="submit" class="underline text-sm text-gray-600 hover:text-gray-900 rounded-md focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                {{ __('Вийти') }}
            </button>
        </form>
    </div>
</x-guest-layout>
