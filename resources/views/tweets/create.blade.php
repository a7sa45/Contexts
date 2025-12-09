@extends('layouts.app')
@section('title', 'تغريدة جديدة')
@section('content')
<div class="container mt-4">
    <div class="row">
        <div class="col-12">
            <div class="card" style="border-radius: 10px;">
                <div class="card-header bg-white">
                    <h4 class="mb-0">تغريدة جديدة</h4>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('tweets.store') }}">
                        @csrf
                        
                        <div class="form-group">
                            <label for="shortcut_id">السياق *</label>
                            <select 
                                class="form-control @error('shortcut_id') is-invalid @enderror" 
                                name="shortcut_id" 
                                id="shortcut_id"
                                required>
                                <option value="">اختر السياق</option>
                                @foreach(\App\Models\Shortcut::all() as $context)
                                    <option value="{{ $context->id }}" 
                                            {{ old('shortcut_id', request('shortcut_id')) == $context->id ? 'selected' : '' }}
                                            data-icon="{{ $context->icon }}"
                                            data-color="{{ $context->color }}">
                                        {{ $context->title }}
                                    </option>
                                @endforeach
                            </select>
                            @error('shortcut_id')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="form-group">
                            <label for="content">محتوى التغريدة *</label>
                            <textarea 
                                class="form-control @error('content') is-invalid @enderror" 
                                name="content" 
                                id="content"
                                rows="5" 
                                placeholder="ماذا يحدث؟" 
                                maxlength="500"
                                required>{{ old('content') }}</textarea>
                            <small class="form-text text-muted">الحد الأقصى 500 حرف</small>
                            @error('content')
                                <span class="invalid-feedback" role="alert">
                                    <strong>{{ $message }}</strong>
                                </span>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <a href="{{ route('tweets.index') }}" class="btn btn-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">نشر التغريدة</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@include('includes._footer')
@endsection
