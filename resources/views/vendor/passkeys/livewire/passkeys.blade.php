<div>
    <h1>Logowanie za pomocą Passkey</h1>
    <div class="mt-2">
        <form id="passkeyForm" wire:submit="validatePasskeyProperties" class="flex items-center space-x-2">
            <div class="w-full">
                <label class="input w-full">
                    <ion-icon name="key-outline"></ion-icon>
                    <input type="text" class="!w-full" placeholder="Nazwa Passkey..." autocomplete="off" wire:model="name" />
                </label>
                @error('name')
                <span class="text-red-500 text-sm">{{ $message }}</span>
                @enderror
            </div>

            <button type="submit" class="btn btn-info ml-1">
                <ion-icon name="add-outline"></ion-icon>
                Dodaj
            </button>
        </form>
    </div>

    <div class="mt-6">
        <ul class="space-y-4">
            @foreach($passkeys as $passkey)
                <li class="flex justify-between items-center p-4 bg-gray-800 rounded-lg shadow-sm">
                    <div class="text-white">
                        {{ $passkey->name }}
                    </div>
                    <div class="ml-2">
                        <strong>Ostatnie użycie:</strong> {{ $passkey->last_used_at?->diffForHumans() ?? "Nigdy nie użyto" }}
                    </div>


                    <div>
                        <button wire:click="deletePasskey({{ $passkey->id }})" class="inline-flex justify-center py-2 px-4 text-sm font-medium text-white bg-red-600">
                            Usuń
                        </button>
                    </div>
                </li>
            @endforeach
        </ul>
    </div>
</div>

@include('passkeys::livewire.partials.createScript')
