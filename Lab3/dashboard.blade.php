// Create resources/views/dashboard.blade.php and paste this code.

<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            Moj profil: {{ Auth::user()->name }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if (session('success'))
                <div class="p-4 bg-green-100 text-green-800 rounded">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Projekti na kojima sam voditelj --}}
            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg text-gray-900 dark:text-gray-100">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-lg font-bold">Projekti koje vodim</h3>
                    <a href="{{ route('projects.create') }}"
                       class="px-4 py-2 bg-indigo-600 text-white rounded">Novi projekt</a>
                </div>

                @forelse (Auth::user()->projects as $project)
                    <div class="border-b py-2">
                        <a href="{{ route('projects.show', $project) }}" class="text-indigo-500 font-semibold">
                            {{ $project->naziv }}
                        </a>
                        <span class="text-sm">
                            ({{ $project->datum_pocetka->format('d.m.Y.') }} -
                            {{ $project->datum_zavrsetka->format('d.m.Y.') }})
                        </span>
                    </div>
                @empty
                    <p>Nemate projekata kao voditelj.</p>
                @endforelse
            </div>

            {{-- Projekti na kojima sam član --}}
            <div class="p-6 bg-white dark:bg-gray-800 shadow sm:rounded-lg text-gray-900 dark:text-gray-100">
                <h3 class="text-lg font-bold mb-4">Projekti na kojima sam član tima</h3>

                @forelse (Auth::user()->memberProjects as $project)
                    <div class="border-b py-2">
                        <a href="{{ route('projects.show', $project) }}" class="text-indigo-500 font-semibold">
                            {{ $project->naziv }}
                        </a>
                        <span class="text-sm">(voditelj: {{ $project->owner->name }})</span>
                    </div>
                @empty
                    <p>Niste član niti jednog projekta.</p>
                @endforelse
            </div>

        </div>
    </div>
</x-app-layout>