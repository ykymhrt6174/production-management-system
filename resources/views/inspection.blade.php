@extends('layout')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/inspection.css') }}">
@endsection

@section('content')

<div class="menu-page">

    <div class="menu-grid">
        <a href="{{ route('inspection.incomplete') }}" class="menu-card">
            <h2>検査未完了</h2>
        </a>

        <a href="{{ route('inspection.record') }}" class="menu-card">
            <h2>検査履歴</h2>
        </a>
    </div>

</div>

@endsection