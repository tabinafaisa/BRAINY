<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use App\Models\Tugassiswa;
use App\Models\Siswa;
use App\Models\Tugas;
use Illuminate\Support\Facades\DB;
use App\Models\Nilai;

class TugassiswaController extends Controller
{
    public function index($id)
    {
        $siswa = Siswa::select('id')->where('user_id', auth()->user()->id)->first();
        $tugas = Tugas::find($id);
        $tugassiswa = Tugassiswa::where('tugas_id', $id)->first();
        // return $tugas;
        return view('siswa/tugas', ['siswa' => $siswa, 'tugas' => $tugas, 'tugassiswa' => $tugassiswa]);
    }

    public function create(Request $request)
    {


        $file = $request->file('file_tugas')->store('public/img');

        $data = [
            'siswa_id' => $request->siswa_id,
            'tugas_id' => $request->tugas_id,
            'deskripsi' => $request->deskripsi,
            'binary_data' => $file
        ];

        try {
            $tugassiswa = Tugassiswa::create($data);
        } catch (QueryException $err) {
            return redirect()->back()->with('notif', ['status' => false, 'msg' => 'gagal menyimpan data']);
        }
        return redirect(url('/tugas/' . $request->kelas_id))->with('notif', ['status' => true, 'msg' => 'berhasil menyimpan data']);
    }

    public function detail($kelas_id)
    {
        $siswa_id = Siswa::select('id')->where('user_id', auth()->user()->id)->first();
        $siswa = Tugassiswa::select('tugas_siswa.*', 'siswa.nama as nama_siswa', 'tugas.judul', 'tugas.deadline')->join('siswa', 'tugas_siswa.siswa_id', '=', 'siswa.id')->join('tugas', 'tugas_siswa.tugas_id', 'tugas.id')->where('tugas.kelas_id', $kelas_id)->where('siswa.id', $siswa_id->id)->get();
        // $nilai = Nilai::where('tugas_siswa_id', $siswa->id)->first();
        // return $siswa;
        // return $nilai;

        return view('/siswa/detail', ['siswa' => $siswa]);
    }

    public function view($id)
    {
        $file = Tugassiswa::findOrFail($id);

        $path = preg_replace('#^public/#', '', $file->binary_data);

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'File tidak ditemukan');
        }

        $fullPath = storage_path('app/public/' . $path);

        return response()->file($fullPath);
    }


    public function download($id)
    {
        $file = Tugassiswa::findOrFail($id);

        $path = preg_replace('#^public/#', '', $file->binary_data);

        if (!Storage::disk('public')->exists($path)) {
            abort(404, 'File tidak ditemukan');
        }

        $fullPath = storage_path('app/public/' . $path);

        return response()->download($fullPath, basename($path));
    }

    
}
