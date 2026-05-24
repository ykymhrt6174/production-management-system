@extends('layout')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/index.css') }}">
@endsection

@section('content')

<div class="menu-page">

    <div class="menu-grid">

        <a href="{{ route('production.index') }}" class="menu-card">
            <h2>生産管理</h2>
        </a>

        <a href="{{ route('inspection.index') }}" class="menu-card">
            <h2>検査管理</h2>
        </a>

        <a href="{{ route('inventory.index') }}" class="menu-card">
            <h2>在庫管理</h2>
        </a>

    </div>

</div>

@endsection