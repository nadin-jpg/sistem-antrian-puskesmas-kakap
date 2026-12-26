@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-xl">
    <h1 class="text-3xl font-extrabold text-emerald-900">Ambil Nomor Antrean</h1>
    <p class="mt-1 text-slate-600">Isi nama, pilih poli, lalu tunggu nomor Anda dipanggil.</p>
    <form method="POST" action="{{ route('antrean.store') }}" class="mt-6 space-y-5 rounded-2xl bg-white p-6 shadow-lg">
        @csrf
        @if ($errors->any())
            <p class="rounded-lg bg-red-50 p-3 text-sm text-red-700">{{ $errors->first() }}</p>
        @endif
        <label class="block font-semibold">Nama pasien
            <input name="nama_pasien" value="{{ old('nama_pasien') }}" required maxlength="100" class="mt-1 w-full rounded-xl border border-slate-300 p-3 font-normal focus:border-emerald-600 focus:outline-none">
        </label>
        <fieldset>
            <legend class="font-semibold">Pilih poli</legend>
            <div class="mt-2 grid grid-cols-2 gap-3">
                @foreach ($polis as $poli)
                    <label class="cursor-pointer rounded-xl border-2 border-slate-200 p-4 text-center transition has-[:checked]:border-emerald-600 has-[:checked]:bg-emerald-50">
                        <input type="radio" name="poli_id" value="{{ $poli->id }}" required class="sr-only">
                        <span class="block text-2xl font-black text-emerald-700">{{ $poli->kode }}</span>{{ $poli->nama }}
                    </label>
                @endforeach
            </div>
        </fieldset>
        <button class="w-full rounded-xl bg-emerald-700 py-3 font-bold text-white hover:bg-emerald-800">Ambil Nomor</button>
    </form>
</div>
@endsection
