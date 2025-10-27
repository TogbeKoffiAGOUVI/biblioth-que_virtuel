<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Document;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage; // Nécessaire pour gérer la suppression des fichiers

class DocumentController extends Controller
{
    /**
     * Affiche la liste de tous les documents.
     */
    public function index()
    {
        $documents = Document::all();
        return view('documents.index', [
            'documents' => $documents,
        ]);
    }

    /**
     * Affiche le formulaire de création de document.
     * Récupère toutes les catégories pour le formulaire.
     */
    public function create(Request $request)
    {
        $categories = Category::all();
        // Optionnel: charger la catégorie si un ID est passé (par exemple, depuis une liste de catégories)
        $category = $request->category_id ? Category::find($request->category_id) : null;

        return view('documents.create', [
            'categories' => $categories,
            'category' => $category,
            'category_id' => $request->category_id,
        ]);
    }

    /**
     * Stocke un nouveau document dans la base de données et sur le disque.
     */
    public function store(Request $request)
    {
        // 1. Validation de la requête
        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'file' => 'required|file|mimes:pdf,doc,docx,epub,jpg,jpeg,png|max:50000', // Exemple de validation de fichier
            'category_id' => 'required|exists:categories,id',
        ]);

        $file = $request->file('file');

        // 2. STOCKAGE CRITIQUE : Utiliser le disque 'public'
        // Ceci stocke le fichier dans le dossier 'storage/app/public/documents'
        // et retourne le chemin relatif (ex: 'documents/nom_unique.pdf').
        // $filePath = $file->store('documents', 'public');

        // NOUVEAU CODE CORRECT (utilise le disque 'public')
        // Le fichier va dans storage/app/public/documents/... (accessible)
        $filePath = $request->file('file')->store('documents', 'public');

        // 3. Enregistrement en base de données
        Document::create([
            'title' => $request->title,
            'description' => $request->description,
            'category_id' => $request->category_id,
            'file_path' => $filePath, // On enregistre le chemin obtenu
        ]);

        return redirect()->route('documents.index')
            ->with('success', 'Le document a été ajouté avec succès.');
    }

    /**
     * Affiche un document spécifique.
     * Utilise la Route Model Binding (Document $document) pour gérer le 404 automatiquement.
     */
    public function show(Document $document)
    {
        return view('documents.show', [
            'document' => $document,
        ]);
    }

    /**
     * Affiche le formulaire d'édition pour un document.
     * Utilise la Route Model Binding (Document $document).
     */
    public function edit(Document $document)
    {
        // On récupère aussi les catégories pour la sélection
        $categories = Category::all();

        return view('documents.edit', [
            'document' => $document,
            'categories' => $categories,
        ]);
    }

    /**
     * Met à jour le document dans la base de données.
     * Utilise la Route Model Binding (Document $document).
     */
    public function update(Request $request, Document $document)
    {
        // 1. Validation des données
        $validatedData = $request->validate([
            'title' => 'required|string|max:255', // Correction: Ajout de la virgule (,)
            'description' => 'nullable|string', // Correction: Ajout de la virgule (,) et du type
            'category_id' => 'required|exists:categories,id', // Correction: Règle 'exists' pour la catégorie
            'file' => 'nullable|file|max:10240', // Le fichier est optionnel lors de la mise à jour
        ]);

        // Gérer le remplacement du fichier
        if ($request->hasFile('file')) {
            // 1. Supprimer l'ancien fichier s'il existe
            if ($document->file_path) {
                Storage::delete($document->file_path);
            }

            // 2. Stocker le nouveau fichier
            $validatedData['file_path'] = $request->file('file')->store('documents');
        }

        // Mettre à jour les données (y compris le nouveau 'file_path' si un fichier a été uploadé)
        $document->update($validatedData);

        return redirect()->route('documents.index')->with('success', 'Mise à jour effectuée avec succès.');
    }

    /**
     * Supprime le document et son fichier associé.
     * Utilise la Route Model Binding (Document $document).
     */
    public function destroy(Document $document)
    {
        // 1. Supprimer le fichier du système de fichiers
        if ($document->file_path) {
            Storage::delete($document->file_path);
        }

        // 2. Supprimer l'entrée de la base de données
        $document->delete();

        return redirect()->route('documents.index')->with('success', 'Document supprimé avec succès.');
    }
}
