@extends('layouts.app')
@section('title','جميع السياقات')
@section('description','السياقات - موقع لعرض السياقات والمواضيع من قبل المحترفين في الوطن العربي')
@section('content')

<div class="container py-4">
    <h2 class="mb-4"><i class="fas fa-hashtag"></i> جميع السياقات</h2>
    
    <div class="row">
        @forelse ($shortcuts as $context)
            <div class="col-md-4 mb-4">
                <div class="card h-100" style="border-radius: 10px; background: linear-gradient({{ $context->color }}); min-height: 280px;">
                    <div class="card-body text-center d-flex flex-column">
                        <h1 class="text-white mb-3"><i class="fas fa-hashtag"></i></h1>
                        <h4 class="text-white mb-2">{{ $context->title }}</h4>
                        <p class="text-white small flex-grow-1">{{ Str::limit($context->body, 100) }}</p>
                        <div class="mt-auto">
                            <div class="mb-3">
                                <span class="badge badge-light ml-2"><i class="fas fa-heart"></i> {{ $context->likeCount }}</span>
                                <span class="badge badge-light"><i class="fas fa-comment"></i> {{ $context->tweets->count() }}</span>
                            </div>
                            <a href="/shortcuts/{{ $context->id }}" class="btn btn-light btn-sm">عرض السياق</a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="alert alert-info text-center">
                    <i class="fas fa-info-circle"></i> لا توجد سياقات حالياً
                </div>
            </div>
        @endforelse
        
        @auth
            <div class="col-md-4 mb-4">
                <div class="card h-100 bg-light text-center" style="border-radius: 10px; min-height: 280px; border: 2px dashed #dee2e6;">
                    <div class="card-body d-flex flex-column justify-content-center align-items-center">
                        <h1 class="text-primary mb-3"><i class="far fa-plus-square"></i></h1>
                        <h4 class="text-primary mb-3">إضافة سياق جديد</h4>
                        <p class="text-muted mb-3">شارك سياقك مع المجتمع</p>
                        <a href="/shortcuts/create" class="btn btn-primary">إنشاء سياق</a>
                    </div>
                </div>
            </div>
        @endauth
    </div>
    
    <div class="d-flex justify-content-center mt-4">
        {{ $shortcuts->links("pagination::bootstrap-4") }}
    </div>
</div>

@include('includes._footer')
@endsection

