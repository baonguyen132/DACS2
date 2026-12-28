@extends('GreenPoint.layout')

@section('head')
<script src="{{ asset('asset/javascript/User/ckeditor/ckeditor.js') }}"></script>
<style>
    #blogList .card {
        border: 1px solid var(--gp-border);
        border-radius: 16px;
        box-shadow: var(--gp-shadow-sm);
        margin-bottom: 1rem;
        padding: 1rem 1.25rem;
        background: #fff;
    }
    #blogList .card-title { font-weight: 700; color: var(--gp-forest); }
</style>
@endsection

@section('content')
<div class="d-flex justify-content-between align-items-end flex-wrap gap-3 mb-4">
    <div>
        <span class="gp-badge gp-badge-green mb-2"><i class="bx bx-message-rounded-dots"></i> Cộng đồng xanh</span>
        <h2 class="fw-bold mb-1">Chia sẻ hành động bảo vệ môi trường</h2>
        <p class="text-muted mb-0">Nơi học sinh trao đổi kinh nghiệm thu gom pin an toàn, tái chế và sống xanh mỗi ngày.</p>
    </div>
    <button id="toggleBlogForm" class="btn btn-gp d-lg-none">
        <i class="bx bx-edit me-1"></i> Viết bài mới
    </button>
</div>

<div class="row g-4">
    <div class="col-lg-7 order-2 order-lg-1">
        <div id="blogList" class="d-flex flex-column gap-2"></div>

        <nav id="paginationNav" aria-label="Phân trang bài viết" class="mt-3">
            <ul class="pagination justify-content-center gap-1">
                <li class="page-item">
                    <a class="page-link rounded-3" href="#" data-page="prev">&laquo;</a>
                </li>
                <li class="page-item">
                    <a class="page-link rounded-3" href="#" data-page="1">1</a>
                </li>
                <li class="page-item">
                    <a class="page-link rounded-3" href="#" data-page="next">&raquo;</a>
                </li>
            </ul>
        </nav>
    </div>

    <div class="col-lg-5 order-1 order-lg-2">
        <div id="blogFormContainer" class="gp-card sticky-lg-top d-none d-lg-block" style="top:88px;">
            <h5 class="fw-bold mb-3"><i class="bx bx-edit text-success me-1"></i> Đăng bài chia sẻ</h5>
            @auth
                <form action="{{ route('blog.store') }}" method="POST">
                    @csrf
                    <div class="mb-3">
                        <textarea id="ckeditor" class="ckeditor form-control" rows="6" name="contentBlog" required placeholder="Chia sẻ câu chuyện xanh của bạn..."></textarea>
                    </div>
                    <button name="submitInsertBlog" id="submitBtn" class="btn btn-gp w-100">
                        <i class="bx bx-send me-1"></i> Đăng bài viết
                    </button>
                </form>
            @else
                <div class="text-center py-4">
                    <i class="bx bx-lock-alt fs-1 text-muted"></i>
                    <p class="small text-muted mt-2 mb-3">Đăng nhập để chia sẻ bài viết và kinh nghiệm sống xanh cùng cộng đồng trường.</p>
                    <a href="{{ route('login.get') }}" class="btn btn-gp btn-sm px-4">Đăng nhập ngay</a>
                </div>
            @endauth
        </div>
    </div>
</div>

<div id="blogContentContainer" class="d-none"></div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="{{ asset('asset/javascript/User/appBlog.js') }}"></script>
<script>
    const toggleBtn = document.getElementById('toggleBlogForm');
    if (toggleBtn) {
        toggleBtn.addEventListener('click', function () {
            document.getElementById('blogFormContainer').classList.toggle('d-none');
        });
    }
</script>
@endsection
