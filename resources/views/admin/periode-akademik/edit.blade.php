@extends('layouts.app')

@section('title', 'Edit Periode Akademik')
@section('page_title', 'Edit Periode Akademik')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <h2>Edit Periode Akademik</h2>
            <p>Perbarui informasi periode akademik.</p>
        </div>
    </section>
    <section style="margin-top:24px;padding:24px;background:white;border-radius:14px;">
        <form action="{{ route('admin.periode-akademik.update', $periodeAkademik->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.periode-akademik._form')
        </form>
    </section>
</div>
@endsection
