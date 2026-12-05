@extends('layouts.app')

@section('title', $page->title.' – DrinkDrink Coffee')

@section('content')
<div class="container py-4">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb small">
            <li class="breadcrumb-item"><a href="{{ route('home') }}">Trang chủ</a></li>
            <li class="breadcrumb-item active">{{ $page->title }}</li>
        </ol>
    </nav>

    <div class="card border-0 shadow-sm rounded-4">
        <div class="card-body p-4 p-md-5">
            <h1 class="h3 fw-bold text-espresso mb-4">{{ $page->title }}</h1>
            <div class="lh-lg">
                {!! $page->content !!}
            </div>
        </div>
    </div>
</div>
@endsection
