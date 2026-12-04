@extends('layouts.app')

@section('title', 'Tambah Periode Akademik')
@section('page_title', 'Tambah Periode Akademik')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <h2>Tambah Periode Akademik</h2>
            <p>Masukkan informasi periode akademik baru.</p>
        </div>
    </section>
    <section style="margin-top:24px;padding:24px;background:white;border-radius:14px;">
        <form action="{{ route('admin.periode-akademik.store') }}" method="POST">
            @csrf
            @include('admin.periode-akademik._form')
        </form>
    </section>
</div>
@endsection
