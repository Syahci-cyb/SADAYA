@props(['comment', 'depth' => 0, 'postSlug' => null])

<div id="comment-{{ $comment->id }}" class="{{ $depth === 0 ? 'comment-item' : '' }}">
    <div class="flex gap-4">
        <div class="flex-shrink-0">
            @if ($comment->user->avatar_url)
                <img src="{{ $comment->user->avatar_url }}" alt="{{ $comment->user->name }}" loading="lazy" class="w-10 h-10 rounded-full object-cover">
            @else
                <div class="w-10 h-10 rounded-full bg-primary-100 text-primary-700 flex items-center justify-center font-bold uppercase">
                    {{ substr($comment->user->name, 0, 1) }}
                </div>
            @endif
        </div>
        <div class="flex-grow min-w-0">
            <div class="flex items-center justify-between gap-2 flex-wrap">
                <div class="flex items-center gap-2 flex-wrap">
                    <h4 class="text-sm font-bold text-gray-900">{{ $comment->user->name }}</h4>
                    @if ($comment->user->role === 'admin')
                        <span class="px-1.5 py-0.5 rounded text-[10px] font-bold uppercase bg-primary-600 text-white">MPS</span>
                    @endif
                </div>
                <span class="text-xs text-gray-400">{{ $comment->created_at->diffForHumans() }}</span>
            </div>
            <p class="mt-1 text-sm text-gray-700 leading-relaxed break-words">{{ $comment->body }}</p>

            @auth
                <div class="mt-2 flex items-center gap-3 text-xs">
                    @if ($depth === 0)
                        <button type="button" class="font-semibold text-primary-600 hover:text-primary-700 transition" data-reply-toggle="reply-form-{{ $comment->id }}">
                            Balas
                        </button>
                    @endif
                    @if (auth()->id() === $comment->user_id)
                        <button type="button" class="font-semibold text-red-500 hover:text-red-600 transition" data-comment-delete>
                            Hapus
                        </button>
                    @endif
                </div>
            @endauth
        </div>
    </div>

    @if ($depth === 0)
        {{-- Form Balas --}}
        <div id="reply-form-{{ $comment->id }}" class="hidden mt-3 ml-14">
            <form method="POST"
                  data-comment-form
                  data-action="{{ route('frontend.posts.comment', $postSlug ?? $comment->post->slug) }}"
                  data-parent-id="{{ $comment->id }}">
                @csrf
                <textarea rows="2" placeholder="Tulis balasan Anda..." maxlength="1000" class="w-full rounded-xl border-gray-300 focus:border-primary-500 focus:ring-primary-500 text-sm"></textarea>
                <div class="mt-1.5 flex items-center justify-between gap-2">
                    <button type="submit" class="px-3 py-1.5 bg-primary-600 text-white text-xs font-bold rounded-lg hover:bg-primary-700 transition shadow-sm">Kirim Balasan</button>
                    <span class="comment-error hidden text-xs text-red-600"></span>
                </div>
            </form>
        </div>

        {{-- Daftar Balasan --}}
        <div id="replies-{{ $comment->id }}" class="mt-4 ml-12 sm:ml-14 space-y-4 border-l-2 border-gray-100 pl-4">
            @foreach ($comment->replies as $reply)
                @include('frontend.berita._comment', ['comment' => $reply, 'depth' => 1])
            @endforeach
        </div>
    @endif
</div>