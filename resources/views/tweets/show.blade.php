@extends('layouts.app')
@section('title', 'تغريدة')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            {{-- التغريدة الرئيسية --}}
            <div class="card mb-4" style="border-radius: 10px;">
                <div class="card-body p-4">
                    <div class="d-flex align-items-start mb-3">
                        <a href="/{{ '@' . $tweet->user->username }}" class="ml-2">
                            <img src="{{ $tweet->user->photo_url }}" class="rounded-circle" style="width: 56px; height: 56px;" alt="{{ $tweet->user->name }}">
                        </a>
                        <div class="flex-grow-1">
                            <h5 class="mb-1">
                                <a href="/{{ '@' . $tweet->user->username }}" class="text-dark font-weight-bold" style="text-decoration: none;">{{ $tweet->user->name }}</a>
                            </h5>
                            <small class="text-muted">{{ $tweet->user->username }}@</small>
                        </div>
                        @auth
                            @if(Auth::id() === $tweet->user_id)
                                <div class="dropdown">
                                    <button class="btn btn-sm btn-link text-muted" type="button" data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-h"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-left">
                                        <a class="dropdown-item" href="{{ route('tweets.edit', $tweet) }}">
                                            <i class="fas fa-edit"></i> تعديل
                                        </a>
                                        <form action="{{ route('tweets.destroy', $tweet) }}" method="POST" class="d-inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="dropdown-item text-danger" onclick="return confirm('هل أنت متأكد من حذف هذه التغريدة؟')">
                                                <i class="fas fa-trash"></i> حذف
                                            </button>
                                        </form>
                                    </div>
                                </div>
                            @endif
                        @endauth
                    </div>
                    
                    @if($tweet->shortcut)
                        <div class="mb-3">
                            <a href="/shortcuts/{{ $tweet->shortcut->id }}" 
                               class="badge badge-pill" 
                               style="background: linear-gradient({{ $tweet->shortcut->color }}); color: white; text-decoration: none; padding: 8px 16px; font-size: 0.95rem;">
                                <i class="fas fa-hashtag"></i> {{ $tweet->shortcut->title }}
                            </a>
                        </div>
                    @endif
                    
                    <p class="my-3" style="font-size: 1.15rem; line-height: 1.6;">{{ $tweet->content }}</p>
                    
                    <small class="text-muted d-block mb-3">{{ $tweet->created_at->format('h:i A · d M Y') }}</small>
                    
                    <hr class="my-3">
                    
                    <div class="d-flex align-items-center" style="font-size: 0.95rem;">
                        @auth
                            @if($tweet->liked(Auth::id()))
                                <form action="{{ route('unlike.tweet', $tweet->id) }}" method="POST" class="d-inline ml-4">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link text-danger p-0" style="text-decoration: none;">
                                        <i class="fas fa-heart ml-1"></i> <span>{{ $tweet->likeCount }} إعجاب</span>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('like.tweet', $tweet->id) }}" method="POST" class="d-inline ml-4">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link text-muted p-0" style="text-decoration: none;">
                                        <i class="far fa-heart ml-1"></i> <span>{{ $tweet->likeCount }} إعجاب</span>
                                    </button>
                                </form>
                            @endif
                        @else
                            <span class="ml-4 text-muted">
                                <i class="far fa-heart ml-1"></i> {{ $tweet->likeCount }} إعجاب
                            </span>
                        @endauth
                        <span class="text-muted ml-4">
                            <i class="fas fa-comment ml-1"></i> {{ $tweet->comments->count() }} تعليق
                        </span>
                        @auth
                            @if($tweet->retweetedBy(Auth::id()))
                                <form action="{{ route('unretweet', $tweet->id) }}" method="POST" class="d-inline ml-4">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link text-success p-0" style="text-decoration: none;">
                                        <i class="fas fa-retweet ml-1"></i> <span>{{ $tweet->retweets->count() }} إعادة نشر</span>
                                    </button>
                                </form>
                            @else
                                <form action="{{ route('retweet', $tweet->id) }}" method="POST" class="d-inline ml-4">
                                    @csrf
                                    <button type="submit" class="btn btn-sm btn-link text-muted p-0" style="text-decoration: none;">
                                        <i class="fas fa-retweet ml-1"></i> <span>{{ $tweet->retweets->count() }} إعادة نشر</span>
                                    </button>
                                </form>
                            @endif
                        @else
                            <span class="text-muted ml-4">
                                <i class="fas fa-retweet ml-1"></i> {{ $tweet->retweets->count() }} إعادة نشر
                            </span>
                        @endauth
                    </div>
                </div>
            </div>

            {{-- نموذج إضافة تعليق --}}
            @auth
                <div class="card mb-4" style="border-radius: 10px;">
                    <div class="card-body">
                        <form method="POST" action="{{ route('tweets.comments.store', $tweet) }}">
                            @csrf
                            <div class="form-group">
                                <textarea 
                                    class="form-control @error('comment') is-invalid @enderror" 
                                    name="comment" 
                                    rows="3" 
                                    placeholder="اكتب تعليقك..." 
                                    maxlength="500"
                                    required>{{ old('comment') }}</textarea>
                                @error('comment')
                                    <span class="invalid-feedback" role="alert">
                                        <strong>{{ $message }}</strong>
                                    </span>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-primary btn-sm">إضافة تعليق</button>
                        </form>
                    </div>
                </div>
            @endauth

            {{-- التعليقات --}}
            <h5 class="mb-3">التعليقات</h5>
            @forelse ($tweet->comments as $comment)
                <div class="card mb-3" style="border-radius: 10px;">
                    <div class="card-body p-3">
                        <div class="d-flex align-items-start">
                            <a href="/{{ '@' . $comment->user->username }}" class="ml-2">
                                <img src="{{ $comment->user->photo_url }}" class="rounded-circle" style="width: 40px; height: 40px;" alt="{{ $comment->user->name }}">
                            </a>
                            <div class="flex-grow-1">
                                <div class="mb-1">
                                    <a href="/{{ '@' . $comment->user->username }}" class="text-dark font-weight-bold" style="text-decoration: none;">{{ $comment->user->name }}</a>
                                    <small class="text-muted mr-1">{{ $comment->user->username }}@</small>
                                    <small class="text-muted">· {{ $comment->created_at->diffForHumans() }}</small>
                                </div>
                                <p class="mb-0" style="line-height: 1.5;">{{ $comment->comment }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card bg-light">
                    <div class="card-body text-center py-4">
                        <p class="text-muted mb-0">لا توجد تعليقات بعد</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@include('includes._footer')
@endsection
