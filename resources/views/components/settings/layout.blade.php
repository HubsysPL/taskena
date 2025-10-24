<div class="flex items-start max-md:flex-col">
    <div class="me-10 w-full pb-4 md:w-[220px]">
        <flux:navlist>
            <flux:navlist.item :href="route('profile.edit')" wire:navigate><ion-icon name="person-outline"></ion-icon> Profil</flux:navlist.item>
            <flux:navlist.item :href="route('user-password.edit')" wire:navigate><ion-icon name="star"></ion-icon> Hasło</flux:navlist.item>
            <flux:navlist.item :href="route('profile.passkeys')" wire:navigate><ion-icon name="keypad"></ion-icon> Passkey</flux:navlist.item>
            @if (Laravel\Fortify\Features::canManageTwoFactorAuthentication())
                <flux:navlist.item :href="route('two-factor.show')" wire:navigate><ion-icon name="lock-closed"></ion-icon> 2FA</flux:navlist.item>
            @endif
            <flux:navlist.item :href="route('appearance.edit')" wire:navigate><ion-icon name="invert-mode-outline"></ion-icon> Wygląd</flux:navlist.item>
        </flux:navlist>
    </div>

    <flux:separator class="md:hidden" />

    <div class="flex-1 self-stretch max-md:pt-6">
        <flux:heading>{{ $heading ?? '' }}</flux:heading>
        <flux:subheading>{{ $subheading ?? '' }}</flux:subheading>

        <div class="mt-5 w-full max-w-lg">
            {{ $slot }}
        </div>
    </div>
</div>
