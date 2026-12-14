@extends('layouts.app')

@section('content')
<div class="header"><div><p class="eyebrow">Data aset</p><h1>Edit Sarana</h1></div></div>
<form class="card form" method="POST" action="{{ route('saranas.update', $sarana) }}">
@method('PUT')
@include('saranas.form')
</form>
@endsection
