@extends('layouts.app')
@section('title','سياق')
@section('description','موقع يمكنك من العثور على السياقات والمواضيع والتفاعل معها ومشاركة سياقاتك للجميع')
@section('content')
  <div class="container py-4">
    <div class="p-5 mb-4 bg-light rounded-3">
      <div class="container-fluid py-5">
        <h1 class="display-5 fw-bold">مرحباً بك في سياق</h1>
        <p class="col-md-8 p-0 fs-4">موقعنا يساعد على نشر السياقات والمواضيع , بحيث يتيح للمستخدمين نشر سياقاتهم و الحصول على سياقات احترافية من مستخدمين آخرين .</p>
        <button class="btn btn-primary btn-lg ml-2" type="button" onclick="window.location.href='/shortcuts';"><i class="far fa-eye"></i> مشاهدة السياقات</button>
        <button class="btn btn-outline-primary btn-lg" type="button" onclick="window.location.href='/tweets';"><i class="fas fa-comment"></i> التغريدات</button>
      </div>
    </div>

    {{-- أشهر 3 سياقات --}}
    <div class="mb-5">
      <h3 class="mb-3"><i class="fas fa-fire text-danger"></i> أشهر السياقات</h3>
      <div class="row">
        @forelse($topContexts as $context)
          <div class="col-md-4 mb-3">
            <div class="card h-100" style="border-radius: 10px; background: linear-gradient({{ $context->color }});">
              <div class="card-body text-center">
                <h1 class="text-white"><i class="fas fa-hashtag"></i></h1>
                <h4 class="text-white">{{ $context->title }}</h4>
                <p class="text-white small">{{ Str::limit($context->body, 80) }}</p>
                <div class="mt-3">
                  <span class="badge badge-light ml-2"><i class="fas fa-heart"></i> {{ $context->likes_count }}</span>
                  <span class="badge badge-light"><i class="fas fa-comment"></i> {{ $context->tweets_count }}</span>
                </div>
              </div>
              <div class="card-footer bg-transparent border-0 text-center">
                <a href="/shortcuts/{{ $context->id }}" class="btn btn-light btn-sm">عرض السياق</a>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <p class="text-muted text-center">لا توجد سياقات بعد</p>
          </div>
        @endforelse
      </div>
    </div>

    {{-- أشهر 10 تغريدات اليوم --}}
    <div class="mb-5">
      <h3 class="mb-3"><i class="fas fa-chart-line text-primary"></i> تغريدات اليوم الأكثر تفاعلاً</h3>
      <div class="row">
        @forelse($topTweetsToday as $tweet)
          <div class="col-12 mb-3">
            <div class="card" style="border-radius: 10px; cursor: pointer;" onclick="window.location.href='/tweets/{{ $tweet->id }}'">
              <div class="card-body">
                <div class="d-flex align-items-start">
                  <a href="/{{ '@' . $tweet->user->username }}" onclick="event.stopPropagation();">
                    <img src="{{ $tweet->user->photo_url }}" class="rounded-circle ml-3" style="width: 48px; height: 48px;" alt="{{ $tweet->user->name }}">
                  </a>
                  <div class="flex-grow-1">
                    <div class="mb-2">
                      <a href="/{{ '@' . $tweet->user->username }}" class="text-dark font-weight-bold" onclick="event.stopPropagation();" style="text-decoration: none;">{{ $tweet->user->name }}</a>
                      <small class="text-muted mr-1">{{ $tweet->user->username }}@</small>
                      <small class="text-muted">· {{ $tweet->created_at->diffForHumans() }}</small>
                    </div>
                    <p class="mb-2">{{ $tweet->content }}</p>
                    @if($tweet->shortcut)
                      <span class="badge badge-primary"><i class="fas fa-hashtag"></i> {{ $tweet->shortcut->title }}</span>
                    @endif
                    <div class="mt-2 text-muted small">
                      <span class="ml-3"><i class="fas fa-heart text-danger"></i> {{ $tweet->likes_count }}</span>
                      <span class="ml-3"><i class="fas fa-comment text-primary"></i> {{ $tweet->comments_count }}</span>
                      <span><i class="fas fa-retweet text-success"></i> {{ $tweet->retweets_count }}</span>
                    </div>
                  </div>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <p class="text-muted text-center">لا توجد تغريدات اليوم</p>
          </div>
        @endforelse
      </div>
    </div>

    {{-- أكثر 5 مستخدمين تفاعلاً --}}
    <div class="mb-5">
      <h3 class="mb-3"><i class="fas fa-users text-success"></i> أكثر المستخدمين نشاطاً</h3>
      <div class="row justify-content-center">
        @forelse($topUsers as $user)
          <div class="col-6 col-sm-4 col-md-3 col-lg-2 mb-3">
            <div class="card text-center h-100" style="border-radius: 10px;">
              <div class="card-body p-3">
                <a href="/{{ '@' . $user->username }}">
                  <img src="{{ $user->photo_url }}" class="rounded-circle mb-2" style="width: 60px; height: 60px; object-fit: cover;" alt="{{ $user->name }}">
                </a>
                <h6 class="mb-0 text-truncate" style="font-size: 0.9rem;">
                  <a href="/{{ '@' . $user->username }}" class="text-dark" style="text-decoration: none;">{{ $user->name }}</a>
                </h6>
                <small class="text-muted d-block text-truncate" style="font-size: 0.75rem;">{{ $user->username }}@</small>
                <div class="mt-2" style="font-size: 0.8rem;">
                  <div class="mb-1"><i class="fas fa-hashtag text-primary"></i> {{ $user->shortcuts_count }}</div>
                  <div><i class="fas fa-comment text-info"></i> {{ $user->tweets_count }}</div>
                </div>
              </div>
            </div>
          </div>
        @empty
          <div class="col-12">
            <p class="text-muted text-center">لا يوجد مستخدمين بعد</p>
          </div>
        @endforelse
      </div>
    </div>

    <div class="row align-items-md-stretch mt-5">
      <div class="col-md-6">
        <div class="h-100 p-5 text-white bg-dark rounded-3">
          <h2>السياقات والمواضيع</h2>
          <p>استكشف السياقات المختلفة وشارك في النقاشات حول المواضيع التي تهمك.</p>
          <button class="btn btn-outline-light" type="button" onclick="window.location.href='/shortcuts';"><i class="fas fa-hashtag"></i> تصفح السياقات</button>
        </div>
      </div>
      
      <div class="col-md-6">
        <div class="h-100 p-5 bg-light border rounded-3">
          <h2>شارك أفكارك</h2>
          <p>أنشئ سياقات جديدة وشارك تغريداتك مع المجتمع في المواضيع المختلفة.</p>
          <button class="btn btn-outline-secondary" onclick="window.location.href='/shortcuts/create';" type="button"><i class="fas fa-plus"></i> إنشاء سياق</button>
        </div>
      </div>
    </div>
  </div>
@include('includes._footer')
@endsection
