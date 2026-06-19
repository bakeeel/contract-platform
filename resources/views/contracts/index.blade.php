@extends('layouts.app')

@section('content')
    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            {{-- التأكد من اسم مكون لايف واير كما هو في مجلد livewire بالصورة --}}
            @livewire('contract-management')
        </div>
    </div>
@endsection