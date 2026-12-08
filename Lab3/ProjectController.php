// Replace app/Http/Controllers/ProjectController.php with this file.

<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\Auth;

class ProjectController extends Controller
{
    // Forma za novi projekt
    public function create()
    {
        // svi korisnici osim prijavljenog (on je voditelj)
        $users = User::where('id', '!=', Auth::id())->get();
        return view('projects.create', compact('users'));
    }

    // Spremanje novog projekta
    public function store(Request $request)
    {
        $data = $request->validate([
            'naziv' => 'required|string|max:255',
            'opis' => 'required|string',
            'cijena' => 'required|numeric|min:0',
            'obavljeni_poslovi' => 'nullable|string',
            'datum_pocetka' => 'required|date',
            'datum_zavrsetka' => 'required|date|after_or_equal:datum_pocetka',
            'members' => 'nullable|array',
            'members.*' => 'exists:users,id',
        ]);

        // voditelj = prijavljeni korisnik (user_id se postavlja automatski)
        $project = Auth::user()->projects()->create(Arr::except($data, 'members'));

        // dodaj članove (voditelja ne dodajemo kao člana)
        $members = array_diff($request->members ?? [], [Auth::id()]);
        $project->members()->sync($members);

        return redirect()->route('dashboard')->with('success', 'Projekt je kreiran.');
    }

    // Prikaz projekta
    public function show(Project $project)
    {
        $this->checkAccess($project);
        return view('projects.show', compact('project'));
    }

    // Forma za uređivanje
    public function edit(Project $project)
    {
        $this->checkAccess($project);
        $users = User::where('id', '!=', Auth::id())->get();
        return view('projects.edit', compact('project', 'users'));
    }

    // Spremanje promjena
    public function update(Request $request, Project $project)
    {
        $this->checkAccess($project);

        if ($project->user_id === Auth::id()) {
            // VODITELJ: može mijenjati sve
            $data = $request->validate([
                'naziv' => 'required|string|max:255',
                'opis' => 'required|string',
                'cijena' => 'required|numeric|min:0',
                'obavljeni_poslovi' => 'nullable|string',
                'datum_pocetka' => 'required|date',
                'datum_zavrsetka' => 'required|date|after_or_equal:datum_pocetka',
                'members' => 'nullable|array',
                'members.*' => 'exists:users,id',
            ]);

            $project->update(Arr::except($data, 'members'));
            $members = array_diff($request->members ?? [], [Auth::id()]);
            $project->members()->sync($members);
        } else {
            // ČLAN: samo obavljeni poslovi
            $data = $request->validate([
                'obavljeni_poslovi' => 'nullable|string',
            ]);
            $project->update(['obavljeni_poslovi' => $data['obavljeni_poslovi']]);
        }

        return redirect()->route('projects.show', $project)->with('success', 'Projekt je spremljen.');
    }

    // Brisanje (samo voditelj)
    public function destroy(Project $project)
    {
        if ($project->user_id !== Auth::id()) {
            abort(403);
        }
        $project->delete();
        return redirect()->route('dashboard')->with('success', 'Projekt je obrisan.');
    }

    // Pomoćna metoda: pristup imaju samo voditelj i članovi
    private function checkAccess(Project $project)
    {
        $jeVoditelj = $project->user_id === Auth::id();
        $jeClan = $project->members->contains(Auth::id());

        if (!$jeVoditelj && !$jeClan) {
            abort(403);
        }
    }
}