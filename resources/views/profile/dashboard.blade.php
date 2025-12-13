@extends('layouts.app')

@section('title', 'My Dashboard')

@section('content')
<div class="container">
    <h1>My Dashboard</h1>
    <p>Welcome back, {{ auth()->user()->name }}.</p>
    <p>View your orders, account details and saved items here.</p>
</div>@endsection
