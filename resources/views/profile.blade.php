@extends('layouts.app')
@section('title','الملف الشخصي')
@section('content')
<div class="container d-flex justify-content-center" style="margin-top: 0;">
    <div class="card" style="width: 100%">
        <div class="media" style="margin: 20px;"> <img style="border-radius: 50%; max-height: 70px;" src="{{ $username->photo_url }}" class="mr-3" height="120">
            <div class="media-body" style="margin-right: 10px">
                <h4 class="mt-1 mb-0">{{ $username->name }}</h4> <span class="text-muted">{{ $username->username }}@</span>
                <p>{{ $username->bio }}</p>
                <a href="{{ $username->url }}">{{ $username->url }}</a>
                @auth
                    @if(Auth::user()->id == $username->id)
                        <p class="pt-1"><a href="/<?php echo '@'.$username->username ?>/edit"><i class="fas fa-edit"></i> {{__('Edit profile')}}</a></p>
                    @endif
                @endauth
            </div>
        </div>
        <!--
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3">
            <div class="d-flex flex-row align-items-center"><i class="fas fa-suitcase"></i>
                <div class="d-flex flex-row align-items-start ml-3"><span>Upcoming trips</span></div>
            </div>
            <div class="d-flex flex-row align-items-center mt-2"><i class="fas fa-angle-right"></i></div>
        </div>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3 sample">
            <div class="d-flex flex-row align-items-center"><i class="fas fa-bell preview"></i>
                <div class="d-flex flex-row align-items-start ml-3"><span>Notification settings</span></div>
            </div>
            <div class="d-flex flex-row align-items-center mt-2"><i class="fas fa-angle-right preview"></i></div>
        </div>
        <div class="d-flex flex-row justify-content-between align-items-center p-3 mx-3">
            <div class="d-flex flex-row align-items-center"><i class="fas fa-money-bill-wave-alt"></i>
                <div class="d-flex flex-row align-items-start ml-3"><span>Payment history</span></div>
            </div>
            <div class="d-flex flex-row align-items-center mt-2"><i class="fas fa-angle-right"></i></div>
        </div>
    -->
    </div>
</div>

<div class="container">
    <br>
    
    <ul class="nav nav-tabs" id="myTab" role="tablist">
        <li class="nav-item" role="presentation">
          <a class="nav-link active" id="home-tab" data-toggle="tab" href="#home" role="tab" aria-controls="home" aria-selected="true">السياقات</a>
        </li>
        <li class="nav-item" role="presentation">
          <a class="nav-link" id="contact-tab" data-toggle="tab" href="#contact" role="tab" aria-controls="contact" aria-selected="false">الاعجابات</a>
        </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="comment-tab" data-toggle="tab" href="#comment" role="tab" aria-controls="comment" aria-selected="false">التعليقات والردود</a>
          </li>
        <li class="nav-item" role="presentation">
            <a class="nav-link" id="tweets-tab" data-toggle="tab" href="#tweets" role="tab" aria-controls="tweets" aria-selected="false">التغريدات</a>
          </li>
      </ul>
      <div class="tab-content" id="myTabContent">
        <div class="tab-pane fade show active" id="home" role="tabpanel" aria-labelledby="home-tab">
            <div class="row pt-3">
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
                            <i class="fas fa-info-circle"></i> لا توجد سياقات
                        </div>
                    </div>
                @endforelse
                
                @auth
                    @if(Auth::user()->id == $username->id)
                        <div class="col-md-4 mb-4">
                            <div class="card h-100 bg-light text-center" style="border-radius: 10px; min-height: 280px; border: 2px dashed #dee2e6;">
                                <div class="card-body d-flex flex-column justify-content-center align-items-center">
                                    <h1 class="text-primary mb-3"><i class="far fa-plus-square"></i></h1>
                                    <h4 class="text-primary mb-3">إضافة سياق جديد</h4>
                                    <a href="/shortcuts/create" class="btn btn-primary">إنشاء سياق</a>
                                </div>
                            </div>
                        </div>
                    @endif
                @endauth
            </div>
        </div>
        <div class="tab-pane fade" id="contact" role="tabpanel" aria-labelledby="contact-tab">
            <div class="row pt-3">
            @forelse ($likes as $context)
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
                        <i class="fas fa-heart-broken"></i> لا توجد إعجابات
                    </div>
                </div>
            @endforelse
            </div>
        </div>
        <div class="tab-pane fade" id="comment" role="tabpanel" aria-labelledby="comment-tab">
            <div class="row pt-3">
            @forelse ($comments as $comment)
                <div class="col-md-4 mb-4">
                    <div class="card h-100" style="border-radius: 10px; background: linear-gradient({{ $comment->shortcut->color }}); min-height: 280px;">
                        <div class="card-body text-center d-flex flex-column">
                            <h1 class="text-white mb-3"><i class="fas fa-hashtag"></i></h1>
                            <h4 class="text-white mb-2">{{ $comment->shortcut->title }}</h4>
                            <div class="mb-2 flex-grow-1">
                                <p class="text-white small mb-0" style="font-style: italic; opacity: 0.9;"><i class="fas fa-quote-right"></i> "{{ Str::limit($comment->comment, 80) }}"</p>
                            </div>
                            <div class="mt-auto">
                                <a href="/shortcuts/{{ $comment->shortcut->id }}" class="btn btn-light btn-sm">عرض السياق</a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="alert alert-info text-center">
                        <i class="fas fa-comment-slash"></i> لا توجد تعليقات أو ردود
                    </div>
                </div>
            @endforelse
            </div>
        </div>
        
        {{-- تبويب التغريدات --}}
        <div class="tab-pane fade" id="tweets" role="tabpanel" aria-labelledby="tweets-tab">
            <div class="row pt-3">
            @forelse ($tweets as $tweet)
                <div class="col-12 mb-3">
                    <div class="card" style="border-radius: 10px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 4px 8px rgba(0,0,0,0.1)'; this.style.transform='translateY(-2px)';" onmouseout="this.style.boxShadow=''; this.style.transform='';" onclick="window.location.href='/tweets/{{ $tweet->id }}'">
                        <div class="card-body p-3">
                            <div class="d-flex align-items-start">
                                <a href="/{{ '@' . $tweet->user->username }}" onclick="event.stopPropagation();" class="ml-2">
                                    <img src="{{ $tweet->user->photo_url }}" class="rounded-circle" style="width: 48px; height: 48px;" alt="{{ $tweet->user->name }}">
                                </a>
                                <div class="flex-grow-1">
                                    <div class="mb-1">
                                        <a href="/{{ '@' . $tweet->user->username }}" class="text-dark font-weight-bold" onclick="event.stopPropagation();" style="text-decoration: none;">{{ $tweet->user->name }}</a>
                                        <small class="text-muted mr-1">{{ $tweet->user->username }}@</small>
                                        <small class="text-muted">· {{ $tweet->created_at->diffForHumans() }}</small>
                                    </div>
                                    <p class="mb-3" style="line-height: 1.5;">{{ $tweet->content }}</p>
                                    <div class="d-flex align-items-center text-muted" style="font-size: 0.9rem;">
                                        @auth
                                            @if($tweet->liked(Auth::id()))
                                                <form action="{{ route('unlike.tweet', $tweet->id) }}" method="POST" class="d-inline ml-4" onclick="event.stopPropagation();">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0" style="text-decoration: none;">
                                                        <i class="fas fa-heart ml-1"></i> <span>{{ $tweet->likeCount }}</span>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('like.tweet', $tweet->id) }}" method="POST" class="d-inline ml-4" onclick="event.stopPropagation();">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-link text-muted p-0" style="text-decoration: none;">
                                                        <i class="far fa-heart ml-1"></i> <span>{{ $tweet->likeCount }}</span>
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="ml-4">
                                                <i class="far fa-heart ml-1"></i> {{ $tweet->likeCount }}
                                            </span>
                                        @endauth
                                        <span class="text-muted ml-4">
                                            <i class="fas fa-comment ml-1"></i> {{ $tweet->comments->count() }}
                                        </span>
                                        @auth
                                            @if($tweet->retweetedBy(Auth::id()))
                                                <form action="{{ route('unretweet', $tweet->id) }}" method="POST" class="d-inline ml-4" onclick="event.stopPropagation();">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-link text-success p-0" style="text-decoration: none;">
                                                        <i class="fas fa-retweet ml-1"></i> <span>{{ $tweet->retweets->count() }}</span>
                                                    </button>
                                                </form>
                                            @else
                                                <form action="{{ route('retweet', $tweet->id) }}" method="POST" class="d-inline ml-4" onclick="event.stopPropagation();">
                                                    @csrf
                                                    <button type="submit" class="btn btn-sm btn-link text-muted p-0" style="text-decoration: none;">
                                                        <i class="fas fa-retweet ml-1"></i> <span>{{ $tweet->retweets->count() }}</span>
                                                    </button>
                                                </form>
                                            @endif
                                        @else
                                            <span class="text-muted ml-4">
                                                <i class="fas fa-retweet ml-1"></i> {{ $tweet->retweets->count() }}
                                            </span>
                                        @endauth
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 mb-5">
                    <div class="card bg-light" style="border-radius: 10px;">
                        <div class="card-body text-center py-5">
                            <h1 class="text-muted"><i class="fas fa-comment-slash"></i></h1>
                            <h4 class="text-muted">لا توجد تغريدات</h4>
                        </div>
                    </div>
                </div>
            @endforelse
            @auth
                @if(Auth::user()->id == $username->id)
                    <div class="col-12 mb-3">
                        <div class="card bg-light" style="border-radius: 10px;">
                            <div class="card-body text-center">
                                <a href="/tweets/create" class="btn btn-primary">
                                    <i class="far fa-plus-square"></i> إضافة تغريدة جديدة
                                </a>
                            </div>
                        </div>
                    </div>
                @endif
            @endauth
            </div>
        </div>
      </div>
</div>
@include('includes._footer')
@endsection