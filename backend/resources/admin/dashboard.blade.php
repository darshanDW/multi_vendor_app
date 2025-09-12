@extends('layouts.app')

@section('content')
<div class="max-w-6xl mx-auto p-6">
    <h1 class="text-2xl font-bold">Super Admin Dashboard 👑</h1>
    <p class="mt-2">Only Super Admins can access this page.</p>

    {{-- Put your cards/links here, e.g.: --}}
    <div class="mt-6 grid gap-4 md:grid-cols-3">
        <a href="#" class="p-4 border rounded-lg">Manage Users</a>
        <a href="#" class="p-4 border rounded-lg">Site Settings</a>
        <a href="#" class="p-4 border rounded-lg">Reports</a>
    </div>
</div>
@endsection