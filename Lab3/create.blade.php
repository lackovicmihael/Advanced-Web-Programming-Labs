<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">Novi projekt</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <form method="POST" action="{{ route('projects.store') }}"
                  class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg space-y-4">
                @csrf

                <div>
                    <x-input-label for="naziv" value="Naziv projekta" />
                    <x-text-input id="naziv" name="naziv" class="block w-full mt-1" :value="old('naziv')" />
                    <x-input-error :messages="$errors->get('naziv')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="opis" value="Opis projekta" />
                    <textarea id="opis" name="opis" rows="3"
                              class="block w-full mt-1 rounded-md border-gray-300">{{ old('opis') }}</textarea>
                    <x-input-error :messages="$errors->get('opis')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="cijena" value="Cijena projekta" />
                    <x-text-input id="cijena" name="cijena" type="number" step="0.01"
                                  class="block w-full mt-1" :value="old('cijena')" />
                    <x-input-error :messages="$errors->get('cijena')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="obavljeni_poslovi" value="Obavljeni poslovi" />
                    <textarea id="obavljeni_poslovi" name="obavljeni_poslovi" rows="3"
                              class="block w-full mt-1 rounded-md border-gray-300">{{ old('obavljeni_poslovi') }}</textarea>
                    <x-input-error :messages="$errors->get('obavljeni_poslovi')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="datum_pocetka" value="Datum početka" />
                    <x-text-input id="datum_pocetka" name="datum_pocetka" type="date"
                                  class="block w-full mt-1" :value="old('datum_pocetka')" />
                    <x-input-error :messages="$errors->get('datum_pocetka')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="datum_zavrsetka" value="Datum završetka" />
                    <x-text-input id="datum_zavrsetka" name="datum_zavrsetka" type="date"
                                  class="block w-full mt-1" :value="old('datum_zavrsetka')" />
                    <x-input-error :messages="$errors->get('datum_zavrsetka')" class="mt-2" />
                </div>

                <div>
                    <x-input-label for="members" value="Članovi tima (Ctrl + klik za više)" />
                    <select id="members" name="members[]" multiple
                            class="block w-full mt-1 rounded-md border-gray-300">
                        @foreach ($users as $user)
                            <option value="{{ $user->id }}"
                                {{ in_array($user->id, old('members', [])) ? 'selected' : '' }}>
                                {{ $user->name }} ({{ $user->email }})
                            </option>
                        @endforeach
                    </select>
                    <x-input-error :messages="$errors->get('members')" class="mt-2" />
                </div>

                <x-primary-button>Spremi projekt</x-primary-button>
            </form>
        </div>
    </div>
</x-app-layout>