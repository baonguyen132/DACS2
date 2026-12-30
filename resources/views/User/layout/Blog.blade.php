@extends('GreenPoint.layout')

@section('head')
<style>
    .gp-blog-content h4, .gp-blog-content h3, .gp-blog-content h5 {
        font-size: 1.08rem;
        font-weight: 700;
        color: var(--gp-forest);
        margin-bottom: 0.5rem;
    }
    .gp-blog-content p {
        color: #334155;
        font-size: 0.94rem;
        line-height: 1.65;
        margin-bottom: 0;
    }
    .gp-blog-content img {
        max-width: 100%;
        height: auto;
        border-radius: 12px;
        margin-top: 0.75rem;
    }
</style>
@endsection

@section('content')
    {{-- Header Cộng đồng Xanh --}}
    <div class="gp-eco-hero mb-4 py-4 px-4 px-md-5">
        <div class="row g-4 align-items-center">
            <div class="col-lg-8">
                <span class="gp-badge gp-badge-green px-3 py-2 mb-2">
                    <i class="bx bx-message-rounded-dots me-1"></i> Cộng đồng Xanh
                </span>
                <h1 class="fw-bold mb-2" style="color:var(--gp-forest);font-size:2rem;">Chia sẻ hành động bảo vệ môi trường</h1>
                <p class="text-muted mb-0" style="max-width:600px;">
                    Nơi học sinh, GVCN và Đoàn trường cùng chia sẻ kinh nghiệm thu gom pin an toàn, mẹo sống xanh và những câu chuyện đổi đặc quyền ý nghĩa.
                </p>
            </div>
            <div class="col-lg-4 text-center text-lg-end">
                <div class="d-inline-flex align-items-center gap-3 bg-white border rounded-4 px-4 py-3 shadow-sm">
                    <span class="gp-icon-box gp-icon-green" style="width:46px;height:46px;font-size:1.35rem;">
                        <i class="bx bxs-book-heart"></i>
                    </span>
                    <div class="text-start">
                        <div class="fs-4 fw-bold text-success lh-1">{{ $posts ? $posts->total() : $fallbackPosts->count() }}</div>
                        <div class="small text-muted">Câu chuyện xanh</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row g-4">
        {{-- Cột trái: Luồng bài viết Cộng đồng --}}
        <div class="col-lg-8">
            <div class="d-flex flex-column gap-3">
                @if($posts && $posts->count() > 0)
                    @foreach($posts as $post)
                        @php
                            $author = $post->author;
                            $authorName = $author?->name ?? 'Thành viên GREEN POINT';
                            $authorBg = $author ? $author->avatarColor() : 'linear-gradient(135deg,#10b981,#047857)';
                            $authorMeta = $author
                                ? ($author->roleLabel() . ($author->class_name ? ' · Lớp ' . $author->class_name : ''))
                                : 'Thành viên xanh';
                        @endphp
                        <article class="gp-card p-4">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    <span class="gp-avatar flex-shrink-0" style="background:{{ $authorBg }};">
                                        {{ mb_strtoupper(mb_substr($authorName, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="fw-bold text-truncate">{{ $authorName }}</div>
                                        <div class="small text-muted text-truncate">
                                            {{ $authorMeta }}
                                            @if($post->created_at) · {{ $post->created_at->diffForHumans() }} @endif
                                        </div>
                                    </div>
                                </div>
                                <span class="gp-badge gp-badge-green">Chia sẻ xanh</span>
                            </div>

                            <div class="gp-blog-content">
                                {!! strip_tags($post->content, '<h3><h4><h5><p><br><strong><b><em><i><ul><ol><li><a>') !!}
                            </div>
                        </article>
                    @endforeach

                    @if($posts->hasPages())
                        <div class="mt-2 d-flex justify-content-center">
                            {{ $posts->links() }}
                        </div>
                    @endif
                @else
                    @foreach($fallbackPosts as $fp)
                        <article class="gp-card p-4">
                            <div class="d-flex justify-content-between align-items-center gap-2 mb-3">
                                <div class="d-flex align-items-center gap-3 min-w-0">
                                    <span class="gp-avatar flex-shrink-0" style="background:{{ $fp->avatar_bg }};">
                                        {{ mb_strtoupper(mb_substr($fp->author_name, 0, 1)) }}
                                    </span>
                                    <div class="min-w-0">
                                        <div class="fw-bold text-truncate">{{ $fp->author_name }}</div>
                                        <div class="small text-muted text-truncate">{{ $fp->author_meta }} · {{ $fp->time }}</div>
                                    </div>
                                </div>
                                <span class="gp-badge gp-badge-green">{{ $fp->tag }}</span>
                            </div>
                            <div class="gp-blog-content">
                                <h4>{{ $fp->title }}</h4>
                                <p>{{ $fp->body }}</p>
                            </div>
                        </article>
                    @endforeach
                @endif
            </div>
        </div>

        {{-- Cột phải: Khung đăng bài & Mẹo xanh --}}
        <div class="col-lg-4">
            <div class="sticky-lg-top d-flex flex-column gap-3" style="top: 86px;">
                <div class="gp-card p-4">
                    <h5 class="fw-bold mb-3"><i class="bx bx-edit text-success me-1"></i> Đăng bài chia sẻ</h5>
                    @auth
                        <form action="{{ route('blog.store') }}" method="POST">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Tiêu đề ngắn (tùy chọn)</label>
                                <input type="text" name="titleBlog" class="form-control rounded-3" placeholder="VD: Mẹo gom pin an toàn tại nhà..." value="{{ old('titleBlog') }}">
                            </div>
                            <div class="mb-3">
                                <label class="form-label small fw-semibold">Nội dung chia sẻ</label>
                                <textarea name="contentBlog" rows="5" class="form-control rounded-3" placeholder="Chia sẻ câu chuyện thu gom pin, sống xanh hoặc trải nghiệm đổi đặc quyền của bạn..." required>{{ old('contentBlog') }}</textarea>
                                @error('contentBlog')
                                    <div class="text-danger small mt-1">{{ $message }}</div>
                                @enderror
                            </div>
                            <button type="submit" class="btn btn-gp w-100 py-2">
                                <i class="bx bx-send me-1"></i> Đăng bài viết
                            </button>
                        </form>
                    @else
                        <div class="text-center py-3">
                            <span class="gp-icon-box gp-icon-green mx-auto mb-3" style="width:56px;height:56px;">
                                <i class="bx bx-lock-alt"></i>
                            </span>
                            <p class="small text-muted mb-3">Đăng nhập để chia sẻ bài viết và kinh nghiệm sống xanh cùng cộng đồng trường.</p>
                            <a href="{{ route('login.get') }}" class="btn btn-gp px-4 py-2 w-100">Đăng nhập ngay</a>
                        </div>
                    @endauth
                </div>

                <div class="gp-card p-4">
                    <h6 class="fw-bold mb-3"><i class="bx bxs-bulb text-warning me-1"></i> Chủ đề gợi ý</h6>
                    <div class="d-flex flex-wrap gap-2">
                        <span class="gp-badge gp-badge-green">#ThuGomPin</span>
                        <span class="gp-badge gp-badge-blue">#AnToanPin</span>
                        <span class="gp-badge gp-badge-amber">#GreenQuiz</span>
                        <span class="gp-badge gp-badge-violet">#DacQuyenXanh</span>
                        <span class="gp-badge gp-badge-gray">#SongXanh</span>
                    </div>
                    <div class="small text-muted mt-3 pt-3 border-top">
                        <i class="bx bx-shield-check text-success me-1"></i>
                        Hãy giữ bình luận tích cực, tôn trọng cộng đồng và chia sẻ thông tin chính xác về an toàn pin.
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
