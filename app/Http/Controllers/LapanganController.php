<?php

namespace App\Http\Controllers;

use App\Models\Lapangan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Log;

class LapanganController extends Controller
{
    public function index()
    {
        $lapangans = Lapangan::all();
        return view('admin.lapangan.index', compact('lapangans'));
    }

    public function create()
    {
        return view('admin.lapangan.create');
    }

    public function store(Request $request)
    {
        try {
            // Validasi manual
            $validated = $request->validate([
                'nama_lapangan' => 'required|string|max:255',
                'harga_per_jam' => 'required|numeric|min:0',
                'foto_lapangan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ], [
                'nama_lapangan.required' => 'Nama lapangan wajib diisi',
                'nama_lapangan.string' => 'Nama lapangan harus berupa teks',
                'nama_lapangan.max' => 'Nama lapangan maksimal 255 karakter',
                'harga_per_jam.required' => 'Harga per jam wajib diisi',
                'harga_per_jam.numeric' => 'Harga harus berupa angka',
                'harga_per_jam.min' => 'Harga tidak boleh negatif',
                'foto_lapangan.image' => 'File harus berupa gambar',
                'foto_lapangan.mimes' => 'Format gambar harus JPG, PNG, atau JPEG',
                'foto_lapangan.max' => 'Ukuran gambar maksimal 2MB',
            ]);

            // Proses upload foto
            if ($request->hasFile('foto_lapangan')) {
                $file = $request->file('foto_lapangan');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('lapangan', $filename, 'public');
                $validated['foto_lapangan'] = $path;
            }

            // Simpan data
            $lapangan = Lapangan::create($validated);

            return redirect()->route('admin.lapangan.index')
                ->with('success', 'Lapangan "' . $lapangan->nama_lapangan . '" berhasil ditambahkan!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            Log::error('Error menyimpan lapangan: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal menyimpan lapangan: ' . $e->getMessage());
        }
    }

    public function edit(Lapangan $lapangan)
    {
        return view('admin.lapangan.edit', compact('lapangan'));
    }

    public function update(Request $request, Lapangan $lapangan)
    {
        try {
            // Validasi manual
            $validated = $request->validate([
                'nama_lapangan' => 'required|string|max:255',
                'harga_per_jam' => 'required|numeric|min:0',
                'foto_lapangan' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            ], [
                'nama_lapangan.required' => 'Nama lapangan wajib diisi',
                'nama_lapangan.string' => 'Nama lapangan harus berupa teks',
                'nama_lapangan.max' => 'Nama lapangan maksimal 255 karakter',
                'harga_per_jam.required' => 'Harga per jam wajib diisi',
                'harga_per_jam.numeric' => 'Harga harus berupa angka',
                'harga_per_jam.min' => 'Harga tidak boleh negatif',
                'foto_lapangan.image' => 'File harus berupa gambar',
                'foto_lapangan.mimes' => 'Format gambar harus JPG, PNG, atau JPEG',
                'foto_lapangan.max' => 'Ukuran gambar maksimal 2MB',
            ]);

            // Proses upload foto baru
            if ($request->hasFile('foto_lapangan')) {
                // Hapus foto lama
                if ($lapangan->foto_lapangan) {
                    Storage::disk('public')->delete($lapangan->foto_lapangan);
                }
                
                $file = $request->file('foto_lapangan');
                $filename = time() . '_' . $file->getClientOriginalName();
                $path = $file->storeAs('lapangan', $filename, 'public');
                $validated['foto_lapangan'] = $path;
            }

            // Update data
            $lapangan->update($validated);

            return redirect()->route('admin.lapangan.index')
                ->with('success', 'Lapangan "' . $lapangan->nama_lapangan . '" berhasil diupdate!');
                
        } catch (\Illuminate\Validation\ValidationException $e) {
            return redirect()->back()
                ->withErrors($e->errors())
                ->withInput();
        } catch (\Exception $e) {
            Log::error('Error update lapangan: ' . $e->getMessage());
            return redirect()->back()
                ->withInput()
                ->with('error', 'Gagal update lapangan: ' . $e->getMessage());
        }
    }

    public function destroy(Lapangan $lapangan)
    {
        try {
            // Hapus foto jika ada
            if ($lapangan->foto_lapangan) {
                Storage::disk('public')->delete($lapangan->foto_lapangan);
            }
            
            $nama = $lapangan->nama_lapangan;
            $lapangan->delete();

            return redirect()->route('admin.lapangan.index')
                ->with('success', 'Lapangan "' . $nama . '" berhasil dihapus!');
                
        } catch (\Exception $e) {
            Log::error('Error hapus lapangan: ' . $e->getMessage());
            return redirect()->back()
                ->with('error', 'Gagal hapus lapangan: ' . $e->getMessage());
        }
    }
}