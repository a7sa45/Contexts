{{-- Context Card Component --}}
<div class="col-md-4 mb-4">
  <div class="card h-100" style="border-radius: 10px; background: linear-gradient({{ $context->color }}); min-height: 280px;">
    <div class="card-body text-center d-flex flex-column">
      <h1 class="text-white mb-3"><i class="fas fa-hashtag"></i></h1>
      <h4 class="text-white mb-2">{{ $context->title }}</h4>
      <p class="text-white small flex-grow-1">{{ Str::limit($context->body, 100) }}</p>
      <div class="mt-auto">
        <div class="mb-3">
          <span class="badge badge-light ml-2"><i class="fas fa-heart"></i> {{ $context->likeCount ?? 0 }}</span>
          <span class="badge badge-light"><i class="fas fa-comment"></i> {{ $context->tweets->count() ?? 0 }}</span>
        </div>
        <a href="/shortcuts/{{ $context->id }}" class="btn btn-light btn-sm">عرض السياق</a>
      </div>
    </div>
  </div>
</div>
