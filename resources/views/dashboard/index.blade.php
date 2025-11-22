@extends('layouts.app')
@section('content_title', 'Dashboard')
@section('content')

<div class="card">
<div class="card-body"> 
    Selamat Datang di Website PPDB biMBA AIUEO, <strong class="capitalize">{{ auth()->user()->name }} </strong>
</div>
</div>
    
@endsection