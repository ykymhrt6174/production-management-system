@extends('layout')

@section('css')
    <link rel="stylesheet" href="{{ asset('css/inventory.css') }}">
@endsection

@section('content')

<div class="menu-page">

    <div class="menu-grid">
        <a href="{{ route('inventory.list') }}" class="menu-card">
            <h2>在庫一覧</h2>
        </a>

        <a href="{{ route('inventory.shipment') }}" class="menu-card">
            <h2>出荷履歴</h2>
        </a>
    </div>

</div>

@endsection