@extends('template.layout')
@section('content')
<main>

    @foreach ($siswa as $value)

        @php
            // Path asli dalam DB (biasanya: public/uploads/xxxx.jpg)
            $raw = $value->binary_data;

            // Hapus prefix 'public/'
            $clean = preg_replace('#^public/#', '', $raw);

            // URL publik untuk preview
            $fileUrl = Storage::url($clean);

            // Cek ekstensi
            $ext = strtolower(pathinfo($clean, PATHINFO_EXTENSION));

            $imageExt = ['jpg','jpeg','png','gif','bmp','svg','webp'];
            $isImage = in_array($ext, $imageExt);

            $modalId = "fileModal_" . $value->id;

            // AMBIL NILAI
            $nilai = \App\Models\Nilai::where('tugas_siswa_id', $value->id)->first();
        @endphp

        <section class="teacher__area pt-100 pb-90">
            <div class="d-flex justify-content-center">
                <div class="col-xxl-10">

                    <div class="course__sidebar-widget-2 white-bg mb-10">

                        <div class="container">
                            <div class="row">
                                <div class="col-xxl-12">

                                    <div class="teacher__wrapper">
                                        <div class="teacher__top d-md-flex justify-content-between">

                                            <div class="teacher__info">
                                                <h5>{{ $value->judul }} | {{ $value->nama_siswa }}</h5>
                                            </div>

                                            <div class="teacher__follow mb-4">
                                                <button type="button"
                                                    class="teacher__follow-btn"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#{{ $modalId }}">
                                                    Open File
                                                </button>
                                            </div>

                                        </div>
                                    </div>

                                    {{-- LATE SUBMISSION --}}
                                    @if (strtotime($value->created_at) > strtotime($value->deadline))
                                        <div class="alert alert-danger">
                                            Pengumpulan melewati batas waktu
                                        </div>
                                    @endif

                                    <div class="teacher__bio">
                                        <p>{{ $value->deskripsi }}</p>
                                    </div>
                                    @if ($nilai)
                                        <div class="alert alert-success mt-3">
                                            <strong>Nilai:</strong> {{ $nilai->skor }} / 100
                                        </div>
                                    @else
                                        <div class="alert alert-warning mt-3">
                                            Belum dinilai 
                                        </div>
                                    @endif

                                </div>
                            </div>
                        </div>

                    </div>

                </div>
            </div>

            {{-- MODAL PREVIEW FILE --}}
            <div class="modal fade" id="{{ $modalId }}" tabindex="-1">
                <div class="modal-dialog modal-lg modal-dialog-centered">
                    <div class="modal-content">

                        <div class="modal-header">
                            <h5 class="modal-title">File Tugas</h5>
                            <button type="button" class="close" data-bs-dismiss="modal"></button>
                        </div>

                        <div class="modal-body text-center">

                            {{-- PREVIEW GAMBAR --}}
                            @if ($isImage)
                                <img src="{{ $fileUrl }}" class="img-fluid" style="max-height:400px; object-fit:contain;">

                            {{-- PREVIEW PDF --}}
                            @elseif ($ext === 'pdf')
                                <iframe src="{{ $fileUrl }}" style="width:100%; height:500px; border:0;"></iframe>

                            {{-- FILE TIDAK BISA DI-PREVIEW --}}
                            @else
                                <p class="mb-3">Preview tidak tersedia untuk tipe file: {{ strtoupper($ext) }}</p>

                                <a href="{{ route('file.download', $value->id) }}"
                                   class="btn btn-primary">
                                    Download File
                                </a>
                            @endif

                        </div>

                    </div>
                </div>
            </div>

        </section>

    @endforeach

</main>
@endsection
