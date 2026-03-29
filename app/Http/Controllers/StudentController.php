<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Barryvdh\DomPDF\Facade\Pdf; // Import di bagian atas file
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class StudentController extends Controller
{
    // Halaman Pencarian untuk Siswa (Tanpa Login)
public function index(Request $request)
{
    $student = null;
    $search = $request->input('search');

    if ($search) {
        $student = \App\Models\Student::where(function($query) use ($search) {
            $query->where('nis', $search)
                  ->orWhere('nisn', $search)
                  ->orWhere('nama_lengkap', 'like', "%{$search}%");
        })->first(); // Mengambil 1 data pertama yang cocok
    }

    return view('siswa.index', compact('student'));
}

    // Form Input untuk Admin (Perlu Login)
    public function create()
    {
return view('admin.students.create');    }


public function downloadPdf($id)
{
    $student = \App\Models\Student::findOrFail($id);

    // Menyiapkan data untuk dikirim ke view PDF
    $pdf = Pdf::loadView('siswa.pdf', compact('student'));

    // Download file dengan nama sesuai nama siswa
    return $pdf->download('Biodata_' . $student->nis . '.pdf');
}

    // Simpan Data dari Admin
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_lengkap'  => 'required|string|max:255',
            'nis'           => 'required|unique:students,nis',
            'nisn'          => 'required|unique:students,nisn',
            'foto'          => 'nullable|image|mimes:jpg,png,jpeg|max:2048',
            // ... tambahkan validasi lainnya
        ]);

        if ($request->hasFile('foto')) {
            $validated['foto'] = $request->file('foto')->store('siswa-photos', 'public');
        }

        Student::create($validated);

        return redirect()->back()->with('success', 'Biodata siswa berhasil ditambahkan!');
    }


    /**
     * Display the specified resource.
     */
    public function show(Student $student)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Student $student)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Student $student)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Student $student)
    {
        //
    }
}
