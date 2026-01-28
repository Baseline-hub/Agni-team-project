<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Author;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AuthorController extends Controller
{
    /**
     * Show the authors listing page
     */
    public function index()
    {
        return view('admin.authors.index');
    }

    /**
     * Returns JSON data for DataTables
     */
    public function data()
    {
        $authors = Author::orderBy('id', 'desc')->get(['id', 'name', 'about', 'image']);

        $data = $authors->map(function ($author) {
            $imageHtml = $author->image
                ? '<img src="' . asset('storage/' . $author->image) . '" alt="' . htmlspecialchars($author->name) . '" class="rounded-circle" style="width:45px; height:45px; object-fit:cover; border:1px solid #e2e8f0;">'
                : '<span class="text-muted fst-italic">No image</span>';

            // Send clean full text (without HTML tags) → frontend will shorten it + add Read more
            $fullAbout = $author->about ? strip_tags($author->about) : '';

            return [
                'image'   => $imageHtml,
                'name'    => $author->name,
                'about'   => $fullAbout,   // ← full cleaned text for Read more
                'actions' => '
                    <button class="editBtn btn btn-sm btn-outline-primary me-2 px-3 py-1"
                            style="color: #04beb3; border-color: #04beb3;"
                            onmouseover="this.style.backgroundColor=\'#04beb3\'; this.style.color=\'#fff\';"
                            onmouseout="this.style.backgroundColor=\'transparent\'; this.style.color=\'#04beb3\';"
                            data-id="' . $author->id . '"
                            data-name="' . htmlspecialchars($author->name, ENT_QUOTES) . '"
                            data-about="' . htmlspecialchars($author->about ?? '', ENT_QUOTES) . '"
                            data-image="' . ($author->image ?? '') . '">
                        <i class="fa-solid fa-pen-to-square"></i> Edit
                    </button>
                    <button class="deleteBtn btn btn-sm btn-outline-danger px-3 py-1"
                            data-id="' . $author->id . '">
                        <i class="fa-solid fa-trash"></i> Delete
                    </button>
                '
            ];
        });

        return response()->json(['data' => $data]);
    }

    /**
     * Store a new author
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255|unique:authors,name',
            'about'  => 'nullable|string|max:6000',
            'image'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $data = [
            'name'  => $validated['name'],
            'about' => $validated['about'] ?? null,
        ];

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            $path = $request->file('image')->store('authors', 'public');
            $data['image'] = $path;
        }

        $author = Author::create($data);

        return response()->json([
            'success' => true,
            'message' => 'Author created successfully.',
            'author'  => $author
        ]);
    }

    /**
     * Update an existing author
     */
    public function update(Request $request, Author $author)
    {
        $validated = $request->validate([
            'name'   => 'required|string|max:255|unique:authors,name,' . $author->id,
            'about'  => 'nullable|string|max:6000',
            'image'  => 'nullable|image|mimes:jpeg,jpg,png,webp|max:2048',
        ]);

        $data = [
            'name'  => $validated['name'],
            'about' => $validated['about'] ?? null,
        ];

        if ($request->hasFile('image') && $request->file('image')->isValid()) {
            if ($author->image) {
                Storage::disk('public')->delete($author->image);
            }
            $path = $request->file('image')->store('authors', 'public');
            $data['image'] = $path;
        }

        $author->update($data);

        return response()->json([
            'success' => true,
            'message' => 'Author updated successfully.'
        ]);
    }

    /**
     * Delete an author
     */
    public function destroy(Author $author)
    {
        if ($author->image) {
            Storage::disk('public')->delete($author->image);
        }

        $author->delete();

        return response()->json([
            'success' => true,
            'message' => 'Author deleted successfully.'
        ]);
    }

    // Optional traditional methods
    public function create()
    {
        return view('admin.authors.create');
    }

    public function edit(Author $author)
    {
        return view('admin.authors.edit', compact('author'));
    }
}