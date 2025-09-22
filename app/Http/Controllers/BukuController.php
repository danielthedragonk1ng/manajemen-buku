<?php


namespace App\Http\Controllers;

use Illuminate\Http\Request;

class BukuController extends Controller
{
    public function index(Request $request)
    {
        $bukus = $request->session()->get('bukus', []);
        return view('buku.index', compact('bukus'));
    }

    public function show(Request $request, $id)
    {
        $bukus = $request->session()->get('bukus', []);
        $buku = collect($bukus)->firstWhere('id', $id);
        if (!$buku) abort(404);
        return view('buku.show', compact('buku'));
    }

    public function create()
    {
        return view('buku.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'isbn' => 'required',
            'tahun' => 'required|digits:4|integer',
            'deskripsi' => 'required',
        ]);
        $bukus = $request->session()->get('bukus', []);
    $validated['id'] = count($bukus) > 0 ? max(array_column($bukus, 'id')) + 1 : 1;
    $bukus[] = $validated;
    $request->session()->put('bukus', $bukus);
    return redirect()->route('buku.index')->with('success', 'Buku berhasil ditambahkan!');
    }

    public function edit(Request $request, $id)
    {
        $bukus = $request->session()->get('bukus', []);
        $buku = collect($bukus)->firstWhere('id', $id);
        if (!$buku) abort(404);
        return view('buku.edit', compact('buku'));
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'judul' => 'required',
            'penulis' => 'required',
            'isbn' => 'required',
            'tahun' => 'required|digits:4|integer',
            'deskripsi' => 'required',
        ]);
        $bukus = $request->session()->get('bukus', []);
        foreach ($bukus as &$buku) {
            if ($buku['id'] == $id) {
                $buku = array_merge($buku, $validated);
            }
        }
        $request->session()->put('bukus', $bukus);
        return redirect()->route('buku.index')->with('success', 'Buku berhasil diupdate!');
    }

    public function destroy(Request $request, $id)
    {
        $bukus = $request->session()->get('bukus', []);
        $bukus = array_filter($bukus, function($buku) use ($id) {
            return $buku['id'] != $id;
        });
        $request->session()->put('bukus', array_values($bukus));
        return redirect()->route('buku.index')->with('success', 'Buku berhasil dihapus!');
    }
}
