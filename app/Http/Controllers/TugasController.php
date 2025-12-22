<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kelas;
use App\Models\Tugas;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use App\Models\Tugassiswa;
use App\Models\Nilai;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use App\Models\Materi;

class TugasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($kelas_id)
    {
        $kelas = Kelas::find($kelas_id);
        $tugas = Tugas::where('kelas_id', $kelas_id)->get();
        return view('tugas/index', ['kelas' => $kelas, 'tugas' => $tugas]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($kelas_id)
    {
        $kelas = Kelas::find($kelas_id);
        return view('tugas/create', ['kelas' => $kelas]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {

        if (
            empty($request->judul) ||
            empty($request->deskripsi) ||
            empty($request->deadline) ||
            !$request->hasFile('file_tugas')
        ) {
            return redirect()->back()
                ->withInput()
                ->with('notif', [
                    'status' => false,
                    'msg' => 'Semua field wajib terisi.'
                ]);
        }

        // SIMPAN FILE
        $file = $request->file('file_tugas')->store('public/img');

        $data = [
            'kelas_id'    => $request->kelas_id,
            'judul'       => $request->judul,
            'deskripsi'   => $request->deskripsi,
            'nama_file'   => $request->file('file_tugas')->getClientOriginalName(),
            'binary_data' => $file,
            'deadline'    => $request->deadline
        ];

        try {
            Tugas::create($data);
        } catch (QueryException $err) {
            return redirect()->back()
                ->withInput()
                ->with('notif', [
                    'status' => false,
                    'msg' => 'Gagal menyimpan data tugas.'
                ]);
        }

        return redirect(url('/tugas/' . $request->kelas_id))
            ->with('notif', [
                'status' => true,
                'msg' => 'Tugas berhasil ditambahkan.'
            ]);
    }


    /**
     * Display the specified resource.
     */
    public function show($id)
    {
        $tugas = Tugas::where('id', $id)->get();
        $tugassiswa = Tugassiswa::where(['tugas_id' => $id, 'siswa_id' => Session::get('data_diri')["data"]->id])->first();
        // return $tugassiswa;
        // dd($tugassiswa);
        return view('tugas/detail', ['tugas' => $tugas, 'tugassiswa' => $tugassiswa]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */

    //  menghapus data di tabel tugas
    public function destroyTugas($kelas_id, $tugas_id)
    {
        $kelas = Kelas::find($kelas_id);
        $tugas = Tugas::find($tugas_id);
        // dd($tugas);
        // $tugas->delete();
        // return redirect()->back()->with('success', 'Tugas berhasil dihapus.');
        if ($tugas) {
            $tugas->delete();
            return redirect()->back()->with('success', 'Tugas berhasil dihapus.');
        } else {
            return redirect()->back()->with('error', 'Tugas tidak ditemukan.');
        }
    }


    public function detail($tugas_id)
    {
        // $siswa_id = Siswa::select('id')->where('user_id', auth()->user()->id)->first();
        $dtugas = Tugassiswa::select('tugas_siswa.*', 'siswa.nama', 'tugas.kelas_id', 'tugas.deadline')->join('siswa', 'tugas_siswa.siswa_id', '=', 'siswa.id')->join('tugas', 'tugas_siswa.tugas_id', '=', 'tugas.id')->where('tugas_id', $tugas_id)->get();

        return view('tugas/siswa', ['dtugas' => $dtugas]);
    }

    public function detail_all($id)
    {
        // ambil tugas siswa sesuai id
        $tugas = Tugassiswa::select(
                'tugas_siswa.*',
                'siswa.nama as nama_siswa',
                'tugas.judul',
                'tugas.deadline'
            )
            ->join('siswa', 'tugas_siswa.siswa_id', '=', 'siswa.id')
            ->join('tugas', 'tugas_siswa.tugas_id', '=', 'tugas.id')
            ->where('tugas.id', $id)
            ->get();

        return view('siswa.detail', compact('tugas'));
    }


    public function nilai(Request $request)
    {
        $request->validate([
            'tugas_siswa_id' => 'required',
            'siswa_id' => 'required',
            'kelas_id' => 'required',
            'skor' => 'required|numeric|min:0|max:100',
        ]);

        // Cegah nilai dobel
        $cek = Nilai::where('tugas_siswa_id', $request->tugas_siswa_id)->first();

        if ($cek) {
            return back()->with('error', 'Nilai sudah pernah diinput!');
        }

        Nilai::create([
            'tugas_siswa_id' => $request->tugas_siswa_id,
            'siswa_id' => $request->siswa_id,
            'kelas_id' => $request->kelas_id,
            'skor' => $request->skor
        ]);

        return back()->with('success', 'Nilai berhasil diberikan!');
    }



    public function download(Request $request)
    {
        $request->validate([
            'filepath' => 'required|string'
        ]);

        $raw = $request->filepath; // apa yang di DB, misal "public/img/xxx.docx"
        $clean = preg_replace('#^public/#', '', $raw); // "img/xxx.docx"

        // cek existence di disk 'public' => storage/app/public/<clean>
        if (!Storage::disk('public')->exists($clean)) {
            // DEBUG: tampilkan path full supaya gampang trace
            $full = storage_path('app/public/' . $clean);
            return back()->with('error', "File tidak ditemukan. Cek: $full");
        }

        return Storage::disk('public')->download($clean);
    }

    public function downloadTugas($id)
    {
        $tugas = Tugas::findOrFail($id);

        // Path dari DB
        $path = preg_replace('#^public/#', '', $tugas->binary_data);

        if (!Storage::disk('public')->exists($path)) {
            return back()->with('error', 'File tidak ditemukan!');
        }

        $fullPath = storage_path('app/public/' . $path);

        return response()->download($fullPath, basename($path));
    }


}
