<x-app-layout title="Konto">
    <header class="mb-5">
        <h1 class="page-title">Konto</h1>
        <p class="mt-1 text-ink2">Deine Zugangsdaten – alles andere stellst du unter „Ziele“ ein.</p>
    </header>

    <div class="card-grid">
        {{-- Profil --}}
        <x-card title="Name & E-Mail">
            @if (session('status') === 'profile-updated')
                <x-auth-session-status class="mt-4" status="Gespeichert." />
            @endif
            <form method="post" action="{{ route('profile.update') }}" class="mt-4 space-y-5">
                @csrf
                @method('patch')
                <div>
                    <x-input-label for="name" value="Name" />
                    <x-text-input id="name" name="name" type="text" :value="old('name', $user->name)" required autocomplete="name" />
                    <x-input-error :messages="$errors->get('name')" />
                </div>
                <div>
                    <x-input-label for="email" value="E-Mail-Adresse" />
                    <x-text-input id="email" name="email" type="email" :value="old('email', $user->email)" required autocomplete="username" />
                    <x-input-error :messages="$errors->get('email')" />
                </div>
                <x-primary-button class="w-full">Speichern</x-primary-button>
            </form>
        </x-card>

        {{-- Passwort --}}
        <x-card title="Passwort ändern">
            @if (session('status') === 'password-updated')
                <x-auth-session-status class="mt-4" status="Dein Passwort wurde geändert." />
            @endif
            <form method="post" action="{{ route('password.update') }}" class="mt-4 space-y-5">
                @csrf
                @method('put')
                <div>
                    <x-input-label for="update_password_current_password" value="Aktuelles Passwort" />
                    <x-text-input id="update_password_current_password" name="current_password" type="password" autocomplete="current-password" />
                    <x-input-error :messages="$errors->updatePassword->get('current_password')" />
                </div>
                <div>
                    <x-input-label for="update_password_password" value="Neues Passwort" />
                    <x-text-input id="update_password_password" name="password" type="password" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password')" />
                </div>
                <div>
                    <x-input-label for="update_password_password_confirmation" value="Neues Passwort wiederholen" />
                    <x-text-input id="update_password_password_confirmation" name="password_confirmation" type="password" autocomplete="new-password" />
                    <x-input-error :messages="$errors->updatePassword->get('password_confirmation')" />
                </div>
                <x-primary-button class="w-full">Passwort speichern</x-primary-button>
            </form>
        </x-card>

        {{-- Abmelden & Löschen --}}
        <x-card title="Abmelden & Konto löschen" x-data="{ deleting: {{ $errors->userDeletion->isNotEmpty() ? 'true' : 'false' }} }">
            <form method="POST" action="{{ route('logout') }}" class="mt-4">
                @csrf
                <button type="submit" class="btn-outline w-full min-h-[52px]"><x-app-icon name="logout" size="20"/> Abmelden</button>
            </form>
            <p class="mt-5 text-[15px] text-ink2">Wenn du dein Konto löschst, werden alle deine Einträge, Vitalwerte, Termine und Wunsch-Töpfe dauerhaft entfernt.</p>
            <button type="button" class="btn-ghost mt-2 w-full min-h-[48px] !text-ink2" x-on:click="deleting = true">Konto dauerhaft löschen …</button>

            <x-sheet show="deleting" close="deleting = false" title="Konto wirklich löschen?" label-id="delete-title">
                <form method="post" action="{{ route('profile.destroy') }}" class="space-y-5">
                    @csrf
                    @method('delete')
                    <p class="text-ink2">Das lässt sich nicht rückgängig machen. Bitte bestätige mit deinem Passwort.</p>
                    <div>
                        <x-input-label for="delete_password" value="Passwort" />
                        <x-text-input id="delete_password" name="password" type="password" autocomplete="current-password" />
                        <x-input-error :messages="$errors->userDeletion->get('password')" />
                    </div>
                    <div class="grid grid-cols-2 gap-3">
                        <button type="button" class="btn-outline min-h-[52px]" x-on:click="deleting = false">Abbrechen</button>
                        <button type="submit" class="btn-pri min-h-[52px]">Endgültig löschen</button>
                    </div>
                </form>
            </x-sheet>
        </x-card>
    </div>
</x-app-layout>
