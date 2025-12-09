@extends('layouts.app')
@section('title','البحث عن السياقات')
@section('description','سياق - موقع لعرض السياقات والمواضيع من قبل المحترفين في الوطن العربي')
@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-12 col-md-10 col-lg-8">
            <form class="card card-sm" action="{{ route('search') }}" method="GET">
                <div class="card-body row no-gutters align-items-center">
                    <div class="col-auto">
                        <i class="fas fa-search h4 text-body"></i>
                    </div>
                    <!--end of col-->
                    <div class="col">
                        <input class="form-control form-control-lg form-control-borderless" name="search" type="search" placeholder="ابحث باسم السياق او بالوصف">
                    </div>
                    <!--end of col-->
                    <!--
                    <div class="col-auto">
                        <button class="btn btn-lg" type="submit"><i class="fas fa-search"></i></button>
                    </div>-->
                    <!--end of col-->
                </div>
            </form>
        </div>
        <!--end of col-->
    </div>
    <br>
    <!-- <div class="nav-scroller py-1 mb-2">
        <nav class="nav d-flex justify-content-between">
          <a class="p-2 text-muted" href="#">البحث</a>
        </nav>
      </div> -->
    <hr>
    @if($shortcuts->isNotEmpty())
        <h4 class="mb-4">نتائج البحث عن: "{{ $search }}"</h4>
        <div class="row">
            @foreach ($shortcuts as $context)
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
            @endforeach
        </div>
    @else 
        <div class="alert alert-warning text-center mt-4">
            <i class="fas fa-search"></i> لم نعثر على نتائج للبحث عن "{{ $search }}"
        </div>
    @endif
</div>
@include('includes._footer')
@endsection
