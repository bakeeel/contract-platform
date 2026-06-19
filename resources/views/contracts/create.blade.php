@extends('layouts.app')

@section('content')
    <div class="container mx-auto py-6">
        {{-- استدعاء المكون الذي أنشأناه لبناء العقد --}}
        @livewire('contract-builder')
    </div>
@endsection