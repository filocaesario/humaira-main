<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Table;
use SimpleSoftwareIO\QrCode\Facades\QrCode; // <-- Import QR Code

class TableController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $tables = Table::latest()->paginate(15);
        return view('admin.tables.index', ['tables' => $tables]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Langsung tampilkan view form-nya
        return view('admin.tables.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // 1. Validasi input (pastikan nama meja diisi)
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:tables',
        ]);

        // 2. Buat data meja baru
        // Status 'available' akan otomatis terisi (default dari database)
        Table::create($validatedData);

        // 3. Redirect kembali ke halaman index
        return redirect()->route('admin.tables.index')
                         ->with('success', 'Meja baru berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Table $table)
    {
        // Langsung kirim data meja ke view form edit
        return view('admin.tables.edit', [
            'table' => $table
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Table $table)
    {
        // 1. Validasi (pastikan nama tidak duplikat dengan meja LAIN)
        $validatedData = $request->validate([
            'name' => 'required|string|max:255|unique:tables,name,' . $table->id,
        ]);

        // 2. Update data di database
        $table->update($validatedData);

        // 3. Redirect kembali ke halaman index
        return redirect()->route('admin.tables.index')
                         ->with('success', 'Nama meja berhasil di-update!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Table $table)
    {
        // Hati-hati: Jika meja sudah punya order, ini bisa error
        // Untuk sekarang, kita asumsikan bisa dihapus
        try {
            $table->delete();
            return redirect()->route('admin.tables.index')
                             ->with('success', 'Meja berhasil dihapus!');
        } catch (\Exception $e) {
            // Jika gagal (karena ada order terkait), kirim pesan error
            return redirect()->route('admin.tables.index')
                             ->with('error', 'Gagal menghapus meja. Pastikan tidak ada order yang terkait dengan meja ini.');
        }
    }
}
