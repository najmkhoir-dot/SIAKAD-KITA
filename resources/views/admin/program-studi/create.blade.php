@extends('layouts.app')

@section('title', 'Tambah Program Studi')
@section('page_title', 'Tambah Program Studi')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <h2>Tambah Program Studi</h2>
            <p>Masukkan informasi program studi baru.</p>
        </div>
    </section>
    <section style="margin-top:24px;padding:24px;background:white;border-radius:14px;">
        <form action="{{ route('admin.program-studi.store') }}" method="POST">
            @csrf
            @include('admin.program-studi._form')
        </form>
    </section>
</div>
@endsection
