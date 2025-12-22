@extends('template.layout')
@section('content')
<main>
    <section class="signup__area p-relative z-index-1 pt-100 pb-145">
        <div class="container">
            <div class="row">
                <div class="col-xxl-8 offset-xxl-2 col-xl-8 offset-xl-2">
                    <div class="section__title-wrapper text-center mb-55">
                        <h2 class="section__title">Tambah tugas {{ $kelas->nama }}</h2>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-xxl-6 offset-xxl-3 col-xl-6 offset-xl-3 col-lg-8 offset-lg-2">
                    <div class="sign__wrapper white-bg">

                        {{-- ALERT --}}
                        @if(session('notif'))
                            <div class="alert {{ session('notif')['status'] ? 'alert-success' : 'alert-warning' }}">
                                {{ session('notif')['msg'] }}
                            </div>
                        @endif

                        <div class="sign__form">
                            <form action="{{ url('/tugas') }}" method="post" enctype="multipart/form-data">
                                @csrf

                                <input type="hidden" name="kelas_id" value="{{ $kelas->id }}">

                                <div class="sign__input-wrapper mb-25">
                                    <h5>Judul</h5>
                                    <div class="checkout-form-list">
                                        <input type="text" name="judul" value="{{ old('judul') }}">
                                    </div>
                                </div>

                                <div class="sign__input-wrapper mb-25">
                                    <h5>Deskripsi</h5>
                                    <div class="contact__form-input">
                                        <textarea name="deskripsi">{{ old('deskripsi') }}</textarea>
                                    </div>
                                </div>

                                <div class="sign__input-wrapper mb-25">
                                    <h5>File</h5>
                                    <div class="checkout-form-list">
                                        <input type="file" name="file_tugas">
                                    </div>
                                </div>

                                <div class="sign__input-wrapper mb-25">
                                    <h5>Deadline</h5>
                                    <div class="checkout-form-list">
                                        <input type="datetime-local" name="deadline" value="{{ old('deadline') }}">
                                    </div>
                                </div>

                                <button class="tp-btn w-100">Tambahkan</button>
                            </form>
                        </div>

                    </div>
                </div>
            </div>
        </div>
    </section>
</main>
@endsection
