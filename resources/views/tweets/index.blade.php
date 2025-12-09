@extends('layouts.app')
@section('title', 'التغريدات')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2>التغريدات</h2>
                @auth
                    <a href="{{ route('tweets.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> تغريدة جديدة
                    </a>
                @endauth
            </div>

            {{-- نموذج البحث --}}
            <div class="card mb-4" style="border-radius: 10px;">
                <div class="card-body p-3">
                    <form action="{{ route('tweets.index') }}" method="GET">
                        <div class="input-group">
                            <input type="text" name="search" class="form-control" placeholder="ابحث في التغريدات..." value="{{ request('search') }}" style="border-radius: 20px 0 0 20px;">
                            <div class="input-group-append">
                                <button class="btn btn-primary" type="submit" style="border-radius: 0 20px 20px 0;">
                                    <i class="fas fa-search"></i> بحث
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

            @if(request('search'))
                <div class="alert alert-info mb-3">
                    <i class="fas fa-info-circle"></i> نتائج البحث عن: <strong>{{ request('search') }}</strong>
                    <a href="{{ route('tweets.index') }}" class="btn btn-sm btn-outline-secondary mr-2">
                        <i class="fas fa-times"></i> إلغاء البحث
                    </a>
                </div>
            @endif

            @forelse ($tweets as $tweet)
                <div class="card mb-3" style="border-radius: 10px; cursor: pointer; transition: all 0.3s ease;" onmouseover="this.style.boxShadow='0 4px 8px rgba(0,0,0,0.1)'; this.style.transform='translateY(-2px)';" onmouseout="this.style.boxShadow=''; this.style.transform='';" onclick="window.location.href='{{ route('tweets.show', $tweet) }}'">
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
                                @if($tweet->shortcut)
                                    <div class="mb-2">
                                        <a href="/shortcuts/{{ $tweet->shortcut->id }}" 
                                           onclick="event.stopPropagation();" 
                                           class="badge badge-pill" 
                                           style="background: linear-gradient({{ $tweet->shortcut->color }}); color: white; text-decoration: none; padding: 5px 12px;">
                                            <i class="fas fa-hashtag"></i> {{ $tweet->shortcut->title }}
                                        </a>
                                    </div>
                                @endif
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
            @empty
                <div class="card bg-light">
                    <div class="card-body text-center py-5">
                        @if(request('search'))
                            <h1 class="text-muted"><i class="fas fa-search"></i></h1>
                            <h4 class="text-muted">لا توجد نتائج للبحث</h4>
                            <p class="text-muted">جرب كلمات بحث مختلفة</p>
                            <a href="{{ route('tweets.index') }}" class="btn btn-secondary mt-3">
                                عرض جميع التغريدات
                            </a>
                        @else
                            <h1 class="text-muted"><i class="fas fa-comment-slash"></i></h1>
                            <h4 class="text-muted">لا توجد تغريدات بعد</h4>
                            @auth
                                <a href="{{ route('tweets.create') }}" class="btn btn-primary mt-3">
                                    كن أول من يغرد!
                                </a>
                            @endauth
                        @endif
                    </div>
                </div>
            @endforelse

            @if($tweets->hasPages())
                <div class="d-flex justify-content-center mt-4">
                    {{ $tweets->appends(['search' => request('search')])->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@include('includes._footer')
@endsection
