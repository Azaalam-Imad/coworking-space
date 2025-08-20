<?php

namespace App\Http\Controllers;

use App\Models\Space;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SpaceController extends Controller
{
    /**
     * Display the dashboard with filtered spaces for users
     */
    public function dashboard(Request $request)
    {
        $query = Space::query();

        // Filtre par disponibilité (par défaut, seulement les disponibles)
        $availability = $request->get('availability', 'available');
        if ($availability === 'available') {
            $query->where('available', true);
        } elseif ($availability === 'unavailable') {
            $query->where('available', false);
        }
        // Si 'availability' est vide, on affiche tous les espaces

        // Filtre par nom
        if ($name = $request->get('name')) {
            $query->where('name', 'like', "%{$name}%");
        }

        // Filtre par capacité
        if ($capacity = $request->get('capacity')) {
            switch ($capacity) {
                case '1-5':
                    $query->whereBetween('capacity', [1, 5]);
                    break;
                case '6-10':
                    $query->whereBetween('capacity', [6, 10]);
                    break;
                case '11-20':
                    $query->whereBetween('capacity', [11, 20]);
                    break;
                case '20+':
                    $query->where('capacity', '>', 20);
                    break;
            }
        }

        // Filtre par type
        if ($type = $request->get('type')) {
            $query->where('type', $type);
        }

        // Filtre par prix
        if ($priceRange = $request->get('price_range')) {
            switch ($priceRange) {
                case '0-20':
                    $query->whereBetween('price', [0, 20]);
                    break;
                case '21-50':
                    $query->whereBetween('price', [21, 50]);
                    break;
                case '51-100':
                    $query->whereBetween('price', [51, 100]);
                    break;
                case '100+':
                    $query->where('price', '>', 100);
                    break;
            }
        }

        // Filtre VIP
        if ($vipFilter = $request->get('vip_filter')) {
            if ($vipFilter === 'vip_only') {
                $query->where('is_vip', true);
            } elseif ($vipFilter === 'standard_only') {
                $query->where('is_vip', false);
            }
        }

        // Filtre par adresse/localisation
        if ($location = $request->get('location')) {
            $query->where('adress', 'like', "%{$location}%");
        }

        // Tri
        $sortBy = $request->get('sort_by', 'name');
        $sortOrder = $request->get('sort_order', 'asc');

        if (in_array($sortBy, ['name', 'price', 'capacity', 'created_at'])) {
            $query->orderBy($sortBy, $sortOrder);
        }

        $spaces = $query->paginate(6)->withQueryString(); // Conserver les paramètres de requête

        return view('dashboard', compact('spaces'));
    }

    public function index()
    {
        $spaces = Space::all();
        return view('admin.dashboard', compact('spaces'));
    }
    public function store(Request $request)
{
    $validated = $request->validate([
        'name' => 'required',
        'type' => 'required|string|in:private-office,meeting-room,open-space,phone-booth,collaboration-zone',
        'capacity' => 'required',
        'price' => 'required',
        'adress' => 'required',
        'description' => 'required',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
        'available' => 'nullable',
        'is_vip' => 'nullable|boolean',
        'vip_price' => 'nullable|numeric|min:0',
        'vip_services' => 'nullable|array',
        'vip_description' => 'nullable|string',
    ], [
        'name.required' => 'Le nom de l\'espace est obligatoire',
        'name.min' => 'Le nom doit contenir au moins 3 caractères',
        'type.required' => 'Le type d\'espace est obligatoire',
        'type.in' => 'Le type doit être : Bureau privé, Salle de réunion, Espace ouvert, Cabine téléphonique, ou Zone de collaboration',
        'capacity.required' => 'La capacité est obligatoire',
        'capacity.min' => 'La capacité doit être d\'au moins 1 personne',
        'capacity.max' => 'La capacité ne peut pas dépasser 100 personnes',
        'price.required' => 'Le prix est obligatoire',
        'price.min' => 'Le prix ne peut pas être négatif',
        'price.max' => 'Le prix ne peut pas dépasser 1000€',
        'adress.required' => 'L\'adresse est obligatoire',
        'adress.min' => 'L\'adresse doit contenir au moins 10 caractères',
        'description.required' => 'La description est obligatoire',
        'description.min' => 'La description doit contenir au moins 20 caractères',
        'image.image' => 'Le fichier doit être une image',
        'image.mimes' => 'L\'image doit être au format : jpeg, png, jpg, gif ou svg',
        'image.max' => 'L\'image ne doit pas dépasser 2MB',
    ]);
    
    // Upload image si fournie
    $imagePath = null;
    if ($request->hasFile('image')) {
        $imagePath = $request->file('image')->store('spaces', 'public'); 
    }

    Space::create([
        'name' => $validated['name'],
        'type' => $validated['type'],
        'capacity' => $validated['capacity'],
        'adress' => $validated['adress'],
        'price' => $validated['price'],
        'description' => $validated['description'] ?? null,
        'available' => $request->has('available') ? true : false,
        'is_vip' => $request->has('is_vip') ? true : false,
        'vip_price' => $validated['vip_price'] ?? null,
        'vip_services' => $validated['vip_services'] ?? null,
        'vip_description' => $validated['vip_description'] ?? null,
        'image' => $imagePath,
    ]);

    return redirect()->back()->with('success', 'Espace créé avec succès !');
}

public function update(Request $request, Space $space)
{
    $validated = $request->validate([
        'name' => 'required|string|max:255|min:3',
        'type' => 'required|string|in:private-office,meeting-room,open-space,phone-booth,collaboration-zone',
        'capacity' => 'required|integer|min:1|max:100',
        'adress' => 'required|string|min:10|max:500',
        'price' => 'required|numeric|min:0|max:1000',
        'description' => 'required|string|min:20|max:1000',
        'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,svg',
    ], [
        'name.required' => 'Le nom de l\'espace est obligatoire',
        'name.min' => 'Le nom doit contenir au moins 3 caractères',
        'type.required' => 'Le type d\'espace est obligatoire',
        'type.in' => 'Le type doit être : Bureau privé, Salle de réunion, Espace ouvert, Cabine téléphonique, ou Zone de collaboration',
        'capacity.required' => 'La capacité est obligatoire',
        'capacity.min' => 'La capacité doit être d\'au moins 1 personne',
        'capacity.max' => 'La capacité ne peut pas dépasser 100 personnes',
        'price.required' => 'Le prix est obligatoire',
        'price.min' => 'Le prix ne peut pas être négatif',
        'price.max' => 'Le prix ne peut pas dépasser 1000€',
        'adress.required' => 'L\'adresse est obligatoire',
        'adress.min' => 'L\'adresse doit contenir au moins 10 caractères',
        'description.required' => 'La description est obligatoire',
        'description.min' => 'La description doit contenir au moins 20 caractères',
        'image.image' => 'Le fichier doit être une image',
        'image.mimes' => 'L\'image doit être au format : jpeg, png, jpg, gif ou svg',
        'image.max' => 'L\'image ne doit pas dépasser 2MB',
    ]);

    // Upload image si fournie
    $imagePath = $space->image;
    if ($request->hasFile('image')) {
        if ($imagePath) {
            Storage::disk('public')->delete($imagePath);
        }
        $imagePath = $request->file('image')->store('images', 'public');
    }

    $space->update([
        'name' => $validated['name'],
        'type' => $validated['type'],
        'capacity' => $validated['capacity'],
        'price' => $validated['price'],
        'adress' => $validated['adress'],
        'description' => $validated['description'],
        'available' => $request->boolean('available'),
        'image' => $imagePath,
    ]);

    return redirect()->back();
}


    public function destroy(Space $space)
    {
        if ($space->image) {
            Storage::disk('public')->delete($space->image);
        }

        $space->delete();
        return redirect()->back();
    }


    public function show($id)
{
    $space = Space::find($id);
    return view('spaces.show', compact('space'));
}

}
