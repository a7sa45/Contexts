@extends('layouts.app')
@section('title', 'تعديل التغريدة')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card" style="border-radius: 10px;">
                <div class="card-header bg-white">
                    <h4 class="mb-0">تعديل التغريدة</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('tweets.update', $tweet) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="form-group">
                            <textarea 
                                class="form-control @error('content') is-invalid @enderror" 
                                name="content" 
                                rows="5" 
                                maxlength="500"
                                required>{{ old('content', $tweet->content) }}</textarea>
                            <small class="form-text text-muted">الحد الأقصى 500 حرف</small>
                            @error('content')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('tweets.show', $tweet) }}" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">حفظ التعديلات</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('includes._footer')
@endsection
