<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {{ $project->naziv }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">
            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg text-gray-900 dark:text-gray-100 space-y-3">

                @if (session('success'))
                    <div class="p-3 bg-green-100 text-green-800 rounded">{{ session('success') }}</div>
                @endif

                <p><strong>Voditelj:</strong> {{ $project->owner->name }}</p>
                <p><strong>Opis:</strong> {{ $project->opis }}</p>
                <p><strong>Cijena:</strong> {{ number_format($project->cijena, 2, ',', '.') }} €</p>
                <p><strong>Obavljeni poslovi:</strong> {{ $project->obavljeni_poslovi ?? 'Nema unosa.' }}</p>
                <p><strong>Datum početka:</strong> {{ $project->datum_pocetka->format('d.m.Y.') }}</p>
                <p><strong>Datum završetka:</strong> {{ $project->datum_zavrsetka->format('d.m.Y.') }}</p>

                <div>
                    <strong>Članovi tima:</strong>
                    <ul class="list-disc ml-6">
                        @forelse ($project->members as $member)
                            <li>{{ $member->name }}</li>
                        @empty
                            <li>Nema članova.</li>
                        @endforelse
                    </ul>
                </div>

                <div class="flex gap-3 pt-4">
                    <a href="{{ route('projects.edit', $project) }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded">Uredi</a>

                    @if ($project->user_id === Auth::id())
                        <form method="POST" action="{{ route('projects.destroy', $project) }}"
                              onsubmit="return confirm('Obrisati projekt?')">
                            @csrf
                            @method('DELETE')
                            <button class="px-4 py-2 bg-red-600 text-white rounded">Obriši</button>
                        </form>
                    @endif

                    <a href="{{ route('dashboard') }}" class="px-4 py-2 bg-gray-500 text-white rounded">Natrag</a>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>