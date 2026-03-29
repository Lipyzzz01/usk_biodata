<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cek Biodata Siswa | SMK Assyafiiyah</title>
    @vite('resources/css/app.css')
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Plus Jakarta Sans', sans-serif; }
        .glass { background: rgba(255, 255, 255, 0.7); backdrop-filter: blur(10px); }
    </style>
</head>
<body class="bg-gradient-to-br from-blue-50 via-white to-indigo-50 min-h-screen">

    <div class="container mx-auto px-4 py-12">
        <div class="text-center mb-10">
            <h1 class="text-4xl font-extrabold text-slate-800 tracking-tight mb-2">Sistem Informasi Siswa</h1>
            <p class="text-slate-500">Cari dan unduh biodata resmi Anda dengan mudah</p>
        </div>

        <div class="max-w-2xl mx-auto mb-8">
            <div class="glass border border-white shadow-xl rounded-2xl p-2 flex items-center gap-2">
                <form action="{{ route('siswa.index') }}" method="GET" class="flex w-full">
                    <input type="text" name="search" placeholder="Masukkan Nama, NIS, atau NISN..."
                           class="flex-1 bg-transparent px-4 py-3 outline-none text-slate-700 placeholder:text-slate-400"
                           value="{{ request('search') }}">
                    <button type="submit" class="bg-indigo-600 hover:bg-indigo-700 text-white px-6 py-3 rounded-xl font-semibold transition-all shadow-lg shadow-indigo-200">
                        Cari Data
                    </button>
                </form>
            </div>
        </div>

        @if(request('search'))
            @if($student)
                <div class="max-w-2xl mx-auto animate-in fade-in slide-in-from-bottom-4 duration-500">
                    <div class="bg-white rounded-3xl shadow-2xl shadow-slate-200/60 overflow-hidden border border-slate-100">
                        <div class="h-24 bg-gradient-to-r from-indigo-500 to-blue-600"></div>

                        <div class="px-8 pb-8">
                            <div class="relative -mt-12 mb-6 flex flex-col items-center">
                                @if($student->foto)
                                    <img src="{{ asset('storage/' . $student->foto) }}"
                                         class="w-32 h-32 rounded-2xl object-cover border-4 border-white shadow-xl">
                                @else
                                    <div class="w-32 h-32 rounded-2xl bg-slate-200 border-4 border-white shadow-xl flex items-center justify-center text-slate-400">
                                        No Photo
                                    </div>
                                @endif
                                <h2 class="mt-4 text-2xl font-bold text-slate-800">{{ $student->nama_lengkap }}</h2>
                                <span class="px-3 py-1 bg-indigo-50 text-indigo-600 rounded-full text-xs font-bold uppercase tracking-wider mt-1">
                                    Siswa Aktif
                                </span>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                                    <p class="text-slate-400 mb-1">NIS / NISN</p>
                                    <p class="font-semibold text-slate-700">{{ $student->nis }} / {{ $student->nisn }}</p>
                                </div>
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100">
                                    <p class="text-slate-400 mb-1">Tempat, Tgl Lahir</p>
                                    <p class="font-semibold text-slate-700">{{ $student->tempat_lahir }}, {{ $student->tanggal_lahir->format('d M Y') }}</p>
                                </div>
                                <div class="p-4 bg-slate-50 rounded-xl border border-slate-100 md:col-span-2">
                                    <p class="text-slate-400 mb-1">Alamat Lengkap</p>
                                    <p class="font-semibold text-slate-700 leading-relaxed">{{ $student->alamat }}</p>
                                </div>
                            </div>

                            <div class="mt-8">
                                <a href="{{ route('siswa.cetak', $student->id) }}"
                                   class="w-full flex items-center justify-center gap-2 bg-slate-900 hover:bg-black text-white py-4 rounded-xl font-bold transition-all transform hover:-translate-y-1">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                    </svg>
                                    Download Kartu Biodata (PDF)
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @else
                <div class="max-w-md mx-auto text-center p-8 bg-red-50 rounded-2xl border border-red-100">
                    <p class="text-red-600 font-medium">Data tidak ditemukan. Silakan cek kembali NIS/Nama Anda.</p>
                </div>
            @endif
        @endif
    </div>

</body>
</html>
