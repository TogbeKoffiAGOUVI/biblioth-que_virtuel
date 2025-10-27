<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document; // Ajouté: Bonne pratique même si non strictement nécessaire ici
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $categories = Category::all();
        // Cible la vue 'home' (confirmé par votre méthode store)
        return view('home', [
            'categories' => $categories
        ]);
    }

    public function show($id)
    {
        // BONNE PRATIQUE : Charge la catégorie et ses documents en 1 seule requête (Eager Loading)
        $category = Category::with('documents')->findOrFail($id);
        
     
        $documents = $category->documents; 
        
        
        return view('categories.show', compact('category', 'documents'));

    }

    public function create()
    {
        return view('categories.create');
    }

    public function store(Request $request)
    {
        $request->validate(
            [
                'name' => "required|string|max:255|unique:categories"
            ]
        );

        Category::create([
            'name' => $request->name
        ]);

        return redirect()->route('home')->with('success', 'La rubrique est créée avec succès');
    }

    public function edit(Category $category)
    {
        return view('categories.edit', compact('category'));
    }

    public function update(Request $request, Category $category)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:categories,name,' . $category->id,
        ]);

        $category->update($request->all());
        // CORRECTION D'INCONSISTANCE : Uniformisation de la redirection vers 'home'
        return redirect()->route('home') 
            ->with('success', 'Rubrique mise à jour avec succès.');
    }


    public function destroy(Category $category)
    {
        // Optionnel : Vous pourriez vouloir supprimer les documents liés ici
        $category->documents()->delete();
        
        $category->delete();
        // CORRECTION D'INCONSISTANCE : Uniformisation de la redirection vers 'home'
        return redirect()->route('home')
            ->with('success', 'Rubrique supprimée avec succès.');
    }
}
