@extends('layouts.app')

@section('title', 'Edit Program Studi')
@section('page_title', 'Edit Program Studi')

@section('content')
<div class="sk-dashboard">
    <section class="sk-hero">
        <div>
            <h2>Edit Program Studi</h2>
            <p>Perbarui informasi program studi.</p>
        </div>
    </section>
    <section style="margin-top:24px;padding:24px;background:white;border-radius:14px;">
        <form action="{{ route('admin.program-studi.update', $programStudi->id) }}" method="POST">
            @csrf
            @method('PUT')
            @include('admin.program-studi._form')
        </form>
    </section>
</div>
@endsection
