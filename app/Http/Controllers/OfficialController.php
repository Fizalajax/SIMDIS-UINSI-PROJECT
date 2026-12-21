<?php

namespace App\Http\Controllers;

use App\Models\Official;
use Illuminate\Http\Request;

use Illuminate\Routing\Controllers\HasMiddleware;
use Illuminate\Routing\Controllers\Middleware;

class OfficialController extends Controller implements HasMiddleware
{
    public static function middleware(): array
    {
        return [

            new Middleware(
                'permission:officials.view',
                only: ['index', 'show']
            ),

            new Middleware(
                'permission:officials.create',
                only: ['create', 'store']
            ),

            new Middleware(
                'permission:officials.edit',
                only: ['edit', 'update']
            ),

            new Middleware(
                'permission:officials.delete',
                only: ['destroy']
            ),

        ];
    }

    public function index()
    {
        $officials = Official::latest()->paginate(10);

        return view('officials.index', compact('officials'));
    }

    public function create()
    {
        return view('officials.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|max:150',
            'position' => 'required|max:150',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama pejabat wajib diisi.',
            'name.max' => 'Nama pejabat maksimal 150 karakter.',
            'position.required' => 'Jabatan wajib diisi.',
            'position.max' => 'Jabatan maksimal 150 karakter.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        Official::create($validated);

        return redirect()
            ->route('officials.index')
            ->with('success', 'Data pejabat berhasil ditambahkan.');
    }

    public function show(Official $official)
    {
        return redirect()->route('officials.index');
    }

    public function edit(Official $official)
    {
        return view('officials.edit', compact('official'));
    }

    public function update(Request $request, Official $official)
    {
        $validated = $request->validate([
            'name' => 'required|max:150',
            'position' => 'required|max:150',
            'is_active' => 'nullable|boolean',
        ], [
            'name.required' => 'Nama pejabat wajib diisi.',
            'name.max' => 'Nama pejabat maksimal 150 karakter.',
            'position.required' => 'Jabatan wajib diisi.',
            'position.max' => 'Jabatan maksimal 150 karakter.',
        ]);

        $validated['is_active'] = $request->boolean('is_active');

        $official->update($validated);

        return redirect()
            ->route('officials.index')
            ->with('success', 'Data pejabat berhasil diperbarui.');
    }

    public function destroy(Official $official)
    {
        $official->delete();

        return redirect()
            ->route('officials.index')
            ->with('success', 'Data pejabat berhasil dihapus.');
    }
}
