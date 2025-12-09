@extends('template.layout')
@section('content')
<main>

    @foreach ($dtugas as $value)
        @php
            // ekstensi yang dianggap image
            $imageExtensions = ['jpg','jpeg','png','gif','bmp','svg','webp'];

            // path mentah dari DB
            $raw = $value->binary_data ?? '';

            // hapus prefix "public/"
            $clean = preg_replace('#^public/#', '', $raw);

            // URL publik -> /storage/xxx
            $fileUrl = Storage::url($clean);

            // cek ekstensi file
            $ext = strtolower(pathinfo($clean, PATHINFO_EXTENSION));
            $isImage = in_array($ext, $imageExtensions);

            // ID unik modal
            $modalId = "fileModal_" . $value->id;
        @endphp

        <section class="teacher__area pt-120 pb-110">
            <div class="container">
                <div class="row">

                    <div class="col-xxl-12">
                        <div class="teacher__wrapper">
                            <div class="teacher__top d-md-flex align-items-end justify-content-between">

                                <div class="teacher__info">
                                    <h4>{{ $value->nama }}</h4>
                                </div>

                                <div class="teacher__follow mb-5">
                                    @php
                                        $nilai = \App\Models\Nilai::where('tugas_siswa_id', $value->id)->first();
                                    @endphp

                                    @if ($nilai)
                                        <h5>Nilai:</h5>
                                        <div class="course__rating-inner d-flex align-items-center">
                                            <input type="text" class="input-group-text" style="width: 60%" value="{{ $nilai->skor }}" readonly>
                                            <span class="badge bg-success ms-2">Sudah dinilai</span>
                                        </div>
                                    @else
                                        <form action="{{ url('/guru/nilai') }}" method="POST">
                                            @csrf
                                            <h5>Nilai:</h5>

                                            <div class="course__rating-inner d-flex align-items-center gap-2">

                                                <!-- ID tugas_siswa -->
                                                <input type="hidden" name="tugas_siswa_id" value="{{ $value->id }}">
                                                
                                                <!-- ID siswa -->
                                                <input type="hidden" name="siswa_id" value="{{ $value->siswa_id }}">

                                                <!-- ID kelas -->
                                                <input type="hidden" name="kelas_id" value="{{ $value->kelas_id }}">

                                                <input type="number" name="skor" min="0" max="100"
                                                    class="input-group-text" style="width: 70%" placeholder="Isi nilai..."
                                                    required>

                                                <button type="submit" class="btn btn-outline-success">
                                                    <ion-icon name="checkmark"></ion-icon>
                                                </button>

                                            </div>
                                        </form>
                                    @endif

                                </div>

                            </div>
                        </div>
                    </div>

                    {{-- Deadline Check --}}
                    @if (date('Y-m-d H:i', strtotime($value->created_at)) > date('Y-m-d H:i', strtotime($value->deadline)))
                        <div class="alert alert-danger">Pengumpulan melewati batas waktu</div>
                    @endif

                    {{-- Deskripsi --}}
                    <div class="teacher__bio">
                        <p>{{ $value->deskripsi }}</p>
                    </div>

                    {{-- Tombol Open File --}}
                    <div class="teacher__follow mt-3">
                        <button type="button" class="teacher__follow-btn" data-bs-toggle="modal" data-bs-target="#{{ $modalId }}">
                            Open File
                        </button>
                    </div>

                </div>
            </div>

            {{-- MODAL PREVIEW FILE --}}
            <div class="modal fade" id="{{ $modalId }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">File Tugas</h5>
                            <button type="button" class="close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body">

                            {{-- PREVIEW AREA --}}
                            <div class="text-center p-3" style="background:#f8f9fa; border-radius:10px;">

                                {{-- IMAGE --}}
                                @if ($isImage)
                                    <img src="{{ $fileUrl }}" 
                                         style="max-width:100%; max-height:350px; object-fit:contain; border-radius:12px;">

                                {{-- PDF --}}
                                @elseif ($ext === 'pdf')
                                    <iframe src="{{ $fileUrl }}" 
                                            style="width:100%; height:450px; border:0; border-radius:8px;">
                                    </iframe>

                                {{-- FILE LAIN --}}
                                @else
                                    <div class="p-4">
                                        <strong>Preview tidak tersedia untuk file tipe: {{ strtoupper($ext) }}</strong>
                                    </div>

                                    {{-- Tombol Download --}}
                                    <form method="POST" action="{{ url('/download') }}">
                                        @csrf
                                        <input type="hidden" name="filepath" value="{{ $raw }}">
                                        <button type="submit" class="btn btn-primary">Download File</button>
                                    </form>
                                @endif

                            </div>

                        </div>

                    </div>
                </div>
            </div>

        </section>
    @endforeach

</main>
@endsection
