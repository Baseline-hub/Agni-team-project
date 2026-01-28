<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Publisher;
use Illuminate\Http\Request;

class PublisherController extends Controller
{
    /**
     * Show the publishers listing page 
     */
    public function index()
    {
        return view('admin.publishers.index');
    }

    /**
     * returns JSON data
     */
    public function data()
    {
        $publishers = Publisher::orderBy('id', 'desc')->get(['id', 'name']);

        $data = $publishers->map(function ($publisher) {
            return [
                'id' => $publisher->id,
                'name' => $publisher->name,
                'actions' => '
                    <button class="editBtn btn btn-sm btn-outline-primary me-2 px-3 py-1" style="color: #04beb3; border: 1px solid #04beb3; background-color: transparent;"
            onmouseover="this.style.backgroundColor=\'#04beb3\'; this.style.color=\'#fff\';"
            onmouseout="this.style.backgroundColor=\'transparent\'; this.style.color=\'#04beb3\';"
                            data-id="' . $publisher->id . '" 
                            data-name="' . htmlspecialchars($publisher->name, ENT_QUOTES) . '">
                        <i class="fa-solid fa-pen-to-square"></i>
                    </button>
                    <button class="deleteBtn btn btn-sm btn-outline-danger px-3 py-1" 
                            data-id="' . $publisher->id . '">
                        <i class="fa-solid fa-trash"></i>
                    </button>
                '
            ];
        });

        return response()->json([
            'data' => $data
        ]);
    }

    /**
     * Store a new publisher 
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:publishers,name',
        ]);

        $publisher = Publisher::create([
            'name' => $request->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Publisher created successfully.',
            'publisher' => $publisher
        ]);
    }

    /**
     * Update an existing publisher 
     */
    public function update(Request $request, Publisher $publisher)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:publishers,name,' . $publisher->id,
        ]);

        $publisher->update([
            'name' => $request->name,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Publisher updated successfully.'
        ]);
    }

    /**
     * Delete a publisher 
     */
    public function destroy(Publisher $publisher)
    {
        $publisher->delete();

        return response()->json([
            'success' => true,
            'message' => 'Publisher deleted successfully.'
        ]);
    }

    // Optional: traditional create/edit forms 
    public function create()
    {
        return view('admin.publishers.create');
    }

    public function edit(Publisher $publisher)
    {
        return view('admin.publishers.edit', compact('publisher'));
    }
}