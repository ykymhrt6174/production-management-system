@extends('layout')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/production.css') }}">
@endsection

@section('content')

<div class="menu-page">

    <div class="menu-grid">
        <a href="{{ route('production.plan') }}" class="menu-card">
            <h2>生産計画</h2>
        </a>

        <a href="{{ route('production.record') }}" class="menu-card">
            <h2>生産履歴</h2>
        </a>
    </div>

</div>

@endsection