@extends('layouts.app')
@section('title', 'Tambah Data Sarana')
@section('content')
<div class="container py-5">
    <div class="row justify-content-center"><div class="col-lg-8">
        <div class="card shadow-sm border-0"><div class="card-body p-4">
            <h1 class="h4 fw-bold mb-4">Tambah Data Sarana Prasarana</h1>
            @include('admin.sarana.form', ['action' => route('admin.sarana.store'), 'method' => 'POST', 'item' => null])
        </div></div>
    </div></div>
</div>
@endsection
