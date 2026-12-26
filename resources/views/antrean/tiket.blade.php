@extends('layouts.app')
@section('content')
<div class="mx-auto max-w-sm rounded-3xl border-2 border-dashed border-emerald-600 bg-white p-8 text-center shadow-lg">
    <p class="font-semibold text-slate-500">{{ $antrean->poli->nama }}</p>
    <p class="my-4 text-6xl font-black text-emerald-700">{{ $antrean->kode }}</p>
    <p>{{ $di_depan }} orang menunggu di depan Anda</p>
    <p class="mt-1 text-sm text-slate-500">{{ $antrean->tanggal }} · simpan atau foto tiket ini</p>
    <a href="{{ route('beranda') }}" class="mt-6 inline-block rounded-xl bg-emerald-700 px-6 py-3 font-bold text-white">Selesai</a>
</div>
@endsection
