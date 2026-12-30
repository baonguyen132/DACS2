<?php

namespace App\Http\Controllers\User;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Throwable;

class BlogController extends Controller
{
    public function index()
    {
        $user = Auth::user();
        $title = 'Cộng đồng Xanh – GREEN POINT';
        $posts = null;
        $fallbackPosts = collect();

        try {
            $posts = Blog::with('author')->latest()->paginate(8);
            if ($posts->total() === 0) {
                $posts = null;
                $fallbackPosts = $this->defaultCommunityPosts();
            }
        } catch (Throwable $e) {
            $fallbackPosts = $this->defaultCommunityPosts();
        }

        return view('User.layout.Blog', compact('user', 'title', 'posts', 'fallbackPosts'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'contentBlog' => 'required|string|min:5|max:2000',
        ], [
            'contentBlog.required' => 'Vui lòng nhập nội dung chia sẻ.',
            'contentBlog.min' => 'Nội dung bài viết cần tối thiểu 5 ký tự.',
        ]);

        $raw = trim((string) $request->input('contentBlog'));
        $title = trim((string) $request->input('titleBlog', ''));

        $safeBody = nl2br(e($raw));
        $html = $title !== ''
            ? '<h4>' . e($title) . '</h4><p>' . $safeBody . '</p>'
            : '<p>' . $safeBody . '</p>';

        Blog::create([
            'content' => mb_substr($html, 0, 1000),
            'idUser' => Auth::id(),
        ]);

        return redirect()->route('blog.index')->with('success', 'Đã đăng bài chia sẻ lên Cộng đồng Xanh!');
    }

    private function defaultCommunityPosts()
    {
        return collect([
            (object) [
                'author_name' => 'BCH Đoàn Trường THPT Xanh',
                'author_meta' => 'Đoàn trường / Quản trị',
                'avatar_bg' => 'linear-gradient(135deg,#10b981,#047857)',
                'time' => '2 ngày trước',
                'tag' => 'Thông báo',
                'title' => '🚀 Đã bàn giao đợt 8: Hơn 18.400 viên pin cũ rời trường an toàn!',
                'body' => 'BCH Đoàn trường tuyên dương 31/36 chi đoàn đã đạt chuẩn thi đua Green Class. Toàn bộ pin thu gom tại Sảnh A và Thư viện đã được niêm phong bàn giao cho đơn vị xử lý chất thải nguy hại đúng quy chuẩn.',
            ],
            (object) [
                'author_name' => 'Trần Minh Khôi',
                'author_meta' => 'Học sinh · Lớp 10/1',
                'avatar_bg' => 'linear-gradient(135deg,#0ea5e9,#2563eb)',
                'time' => '4 ngày trước',
                'tag' => 'Kinh nghiệm',
                'title' => '🌱 Mẹo làm hộp thu gom pin mini tại nhà từ lọ nhựa cũ',
                'body' => 'Mình đặt một chiếc lọ nhựa khô ráo có nắp đậy ngay kệ tivi. Cả nhà và cô chú hàng xóm đều gom pin điều khiển, pin đồng hồ vào đó. Vừa an toàn cho trẻ nhỏ vừa tích thêm nhiều GP cho cá nhân và lớp 10/1!',
            ],
            (object) [
                'author_name' => 'Phạm Thùy Dương',
                'author_meta' => 'Học sinh · Lớp 11/1',
                'avatar_bg' => 'linear-gradient(135deg,#f59e0b,#ea580c)',
                'time' => '6 ngày trước',
                'tag' => 'An toàn pin',
                'title' => '⚡ Nhớ dán băng keo 2 cực pin điện thoại cũ trước khi nộp',
                'body' => 'Pin Lithium-ion cũ rất dễ chập mạch khi va chạm với vật kim loại. Chỉ cần dán một miếng băng keo trong lên chân tiếp xúc là cực kỳ an toàn, lại được nhân viên trạm thu gom xác nhận cộng +5 GP/viên ngay!',
            ],
            (object) [
                'author_name' => 'Nguyễn Bảo An',
                'author_meta' => 'Học sinh · Lớp 10/1',
                'avatar_bg' => 'linear-gradient(135deg,#8b5cf6,#6d28d9)',
                'time' => '1 tuần trước',
                'tag' => 'Đặc quyền',
                'title' => '📚 Đổi thành công đặc quyền Ưu tiên chọn sách mới tại Thư viện',
                'body' => 'Chỉ với 30 GP tích lũy từ pin cũ và GREEN QUIZ tuần, mình đã được cô thủ thư duyệt suất mượn sớm đầu sách khoa học mới nhập về. Đúng nghĩa Tích pin xanh – Nhận đặc quyền thật!',
            ],
        ]);
    }
}
