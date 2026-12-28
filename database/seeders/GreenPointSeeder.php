<?php

namespace Database\Seeders;

use App\Models\Battery;
use App\Models\ClassPointTransaction;
use App\Models\GreenActivity;
use App\Models\PointTransaction;
use App\Models\QuizQuestion;
use App\Models\QuizWeek;
use App\Models\Reward;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\WeeklyClassSummary;
use App\Services\GreenPointService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GreenPointSeeder extends Seeder
{
    public function run()
    {
        $weekKey = GreenPointService::currentWeekKey();
        $prevWeekKey = now()->subWeek()->format('o-\WW');

        // 1. Tạo các lớp học
        $classNames = ['10/1', '10/2', '10/3', '11/1', '11/2', '12/1'];
        $classes = [];
        foreach ($classNames as $name) {
            $classes[$name] = SchoolClass::firstOrCreate(
                ['name' => $name],
                ['grade' => explode('/', $name)[0], 'current_week_points' => 0]
            );
        }

        // 2. Tài khoản mẫu đủ 4 vai trò theo đặc tả
        $admin = User::firstOrCreate(
            ['email' => 'doantruong@greenpoint.edu.vn'],
            [
                'name' => 'Ban Chấp hành Đoàn trường',
                'password' => Hash::make('GreenPoint@123'),
                'status' => User::ROLE_ADMIN,
                'student_code' => 'AD-001',
                'class_name' => null,
                'point' => 0,
            ]
        );

        $staff = User::firstOrCreate(
            ['email' => 'thugom@greenpoint.edu.vn'],
            [
                'name' => 'Nhân viên Điểm thu gom',
                'password' => Hash::make('GreenPoint@123'),
                'status' => User::ROLE_STAFF,
                'student_code' => 'NV-001',
                'point' => 0,
            ]
        );

        $teacher = User::firstOrCreate(
            ['email' => 'gvcn10a1@greenpoint.edu.vn'],
            [
                'name' => 'Cô Nguyễn Thị Lan (GVCN 10/1)',
                'password' => Hash::make('GreenPoint@123'),
                'status' => User::ROLE_TEACHER,
                'student_code' => 'GV-101',
                'class_name' => '10/1',
                'point' => 0,
            ]
        );
        $classes['10/1']->update(['homeroom_teacher_id' => $teacher->id]);

        $studentsData = [
            ['name' => 'Trần Minh Khôi', 'email' => 'hocsinh@greenpoint.edu.vn', 'student_code' => 'HS1001', 'class_name' => '10/1', 'point' => 126, 'battery_points' => 98, 'quiz_points' => 18, 'activity_points' => 10, 'total_batteries' => 35],
            ['name' => 'Nguyễn Bảo An', 'email' => 'baoan101@greenpoint.edu.vn', 'student_code' => 'HS1002', 'class_name' => '10/1', 'point' => 94, 'battery_points' => 70, 'quiz_points' => 14, 'activity_points' => 10, 'total_batteries' => 28],
            ['name' => 'Lê Hoàng Nam', 'email' => 'hoangnam102@greenpoint.edu.vn', 'student_code' => 'HS1003', 'class_name' => '10/2', 'point' => 82, 'battery_points' => 62, 'quiz_points' => 10, 'activity_points' => 10, 'total_batteries' => 24],
            ['name' => 'Phạm Thùy Dương', 'email' => 'thuyduong111@greenpoint.edu.vn', 'student_code' => 'HS1101', 'class_name' => '11/1', 'point' => 112, 'battery_points' => 84, 'quiz_points' => 18, 'activity_points' => 10, 'total_batteries' => 33],
            ['name' => 'Võ Gia Huy', 'email' => 'giahuy121@greenpoint.edu.vn', 'student_code' => 'HS1201', 'class_name' => '12/1', 'point' => 68, 'battery_points' => 52, 'quiz_points' => 16, 'activity_points' => 0, 'total_batteries' => 22],
        ];

        $students = [];
        foreach ($studentsData as $s) {
            $students[] = User::firstOrCreate(
                ['email' => $s['email']],
                array_merge($s, [
                    'password' => Hash::make('GreenPoint@123'),
                    'status' => User::ROLE_STUDENT,
                ])
            );
        }

        // 3. Loại pin theo bảng điểm khởi tạo
        $batteries = [
            ['name_battery' => 'Pin tiểu AA', 'size' => '14.5 x 50.5 mm', 'shape' => 'Trụ tròn', 'point' => 2, 'image' => 'pin-aa'],
            ['name_battery' => 'Pin tiểu AAA', 'size' => '10.5 x 44.5 mm', 'shape' => 'Trụ tròn', 'point' => 2, 'image' => 'pin-aaa'],
            ['name_battery' => 'Pin cúc áo', 'size' => '11.6 x 5.4 mm', 'shape' => 'Hình nút', 'point' => 2, 'image' => 'pin-button'],
            ['name_battery' => 'Pin điện thoại', 'size' => 'Đa dạng (Li-ion)', 'shape' => 'Chữ nhật dẹt', 'point' => 5, 'image' => 'pin-phone'],
        ];
        foreach ($batteries as $b) {
            Battery::firstOrCreate(['name_battery' => $b['name_battery']], $b);
        }

        // 4. Danh mục 8 phần thưởng GREEN REWARDS theo đặc tả
        $rewards = [
            ['name' => 'Mượn thêm 1 cuốn sách thư viện', 'description' => 'Tăng giới hạn mượn thêm 1 đầu sách yêu thích tại thư viện trường.', 'points_required' => 20, 'quantity' => 50, 'remaining' => 42, 'condition_text' => 'Một lần đổi', 'manager_name' => 'Thư viện nhà trường', 'icon' => 'bx-book-open'],
            ['name' => 'Ưu tiên chọn sách mới', 'description' => 'Quyền đăng ký mượn sớm nhất các đầu sách mới nhập trong 1 tuần.', 'points_required' => 30, 'quantity' => 30, 'remaining' => 25, 'condition_text' => 'Một tuần', 'manager_name' => 'Thư viện nhà trường', 'icon' => 'bx-bookmark-star'],
            ['name' => 'Giấy chứng nhận Chiến binh xanh', 'description' => 'Giấy chứng nhận đóng góp bảo vệ môi trường có xác nhận của Đoàn trường.', 'points_required' => 40, 'quantity' => 100, 'remaining' => 88, 'condition_text' => 'Một lần', 'manager_name' => 'Đoàn trường', 'icon' => 'bx-award'],
            ['name' => 'Tham gia sinh hoạt CLB môi trường', 'description' => 'Vé mời đặc biệt tham dự 1 buổi sinh hoạt thực hành của CLB Môi trường.', 'points_required' => 50, 'quantity' => 40, 'remaining' => 36, 'condition_text' => 'Một buổi', 'manager_name' => 'CLB Môi trường', 'icon' => 'bx-leaf'],
            ['name' => 'Đề xuất hoạt động với Đoàn trường', 'description' => 'Gặp gỡ trực tiếp BCH Đoàn trường để đề xuất ý tưởng hoạt động xanh của riêng bạn.', 'points_required' => 70, 'quantity' => 15, 'remaining' => 14, 'condition_text' => 'Một lần', 'manager_name' => 'BCH Đoàn trường', 'icon' => 'bx-bulb'],
            ['name' => 'Giao lưu cùng BCH Đoàn trường', 'description' => 'Tham gia buổi trà chiều giao lưu, chia sẻ kỹ năng lãnh đạo cùng BCH Đoàn trường.', 'points_required' => 80, 'quantity' => 20, 'remaining' => 18, 'condition_text' => 'Theo lịch', 'manager_name' => 'BCH Đoàn trường', 'icon' => 'bx-group'],
            ['name' => 'Ăn cơm cùng Bí thư Đoàn trường', 'description' => 'Một suất cơm trưa thân mật cùng Bí thư Đoàn trường trao đổi định hướng học tập & hoạt động.', 'points_required' => 100, 'quantity' => 10, 'remaining' => 9, 'condition_text' => 'Một suất', 'manager_name' => 'Bí thư Đoàn trường', 'icon' => 'bx-restaurant'],
            ['name' => 'Tham gia trải nghiệm môi trường', 'description' => 'Suất tham gia chuyến đi thực tế tìm hiểu hệ sinh thái và nhà máy tái chế.', 'points_required' => 150, 'quantity' => 15, 'remaining' => 15, 'condition_text' => 'Theo kế hoạch', 'manager_name' => 'Đoàn trường & BGH', 'icon' => 'bx-compass'],
        ];
        foreach ($rewards as $r) {
            Reward::firstOrCreate(['name' => $r['name']], array_merge($r, [
                'valid_until' => now()->addMonths(6)->toDateString(),
                'is_active' => true,
            ]));
        }

        // 5. Ngân hàng câu hỏi GREEN QUIZ (20 câu đủ 5 chủ đề & nhiều dạng câu hỏi)
        if (QuizQuestion::count() === 0) {
            $questions = [
                // Chủ đề: Kiến thức về pin
                [
                    'topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'easy',
                    'question_text' => 'Pin tiểu thông dụng dùng trong điều khiển tivi thường là loại nào?',
                    'options' => ['A' => 'Pin AAA / AA', 'B' => 'Pin ô tô 12V', 'C' => 'Pin mặt trời', 'D' => 'Pin nhiên liệu'],
                    'correct_option' => 'A',
                    'explanation' => 'Điều khiển từ xa, đồng hồ treo tường thường dùng pin AA hoặc AAA do kích thước nhỏ gọn, điện áp 1.5V.',
                ],
                [
                    'topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'medium',
                    'question_text' => 'Kim loại nặng nào thường có trong pin cũ và gây hại nghiêm trọng cho sức khỏe?',
                    'options' => ['A' => 'Canxi và Magie', 'B' => 'Chì, Thủy ngân, Cadimi', 'C' => 'Sắt và Nhôm tinh khiết', 'D' => 'Natri và Kali'],
                    'correct_option' => 'B',
                    'explanation' => 'Pin cũ chứa các kim loại nặng độc hại như chì (Pb), thủy ngân (Hg), cadimi (Cd) có thể tích tụ sinh học và gây bệnh.',
                ],
                [
                    'topic' => 'pin', 'question_type' => 'true_false', 'difficulty' => 'easy',
                    'question_text' => 'Đúng hay Sai: Pin cúc áo (dùng trong đồng hồ đeo tay, cân điện tử) tuy nhỏ nhưng vẫn cần được thu gom riêng như pin AA?',
                    'options' => ['A' => 'Đúng', 'B' => 'Sai'],
                    'correct_option' => 'A',
                    'explanation' => 'Pin cúc áo có thể chứa thủy ngân hoặc lithium, cực kỳ nguy hiểm nếu bị trẻ nhỏ nuốt phải hoặc thải lẫn vào rác sinh hoạt.',
                ],
                [
                    'topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'medium',
                    'question_text' => 'Pin điện thoại thông minh hiện đại chủ yếu thuộc công nghệ nào?',
                    'options' => ['A' => 'Pin kẽm-carbon', 'B' => 'Pin Lithium-ion (Li-ion)', 'C' => 'Pin kiềm dùng một lần', 'D' => 'Pin chì-axit'],
                    'correct_option' => 'B',
                    'explanation' => 'Pin Lithium-ion có mật độ năng lượng cao, sạc lại được nhiều lần nên được dùng phổ biến trong điện thoại và laptop.',
                ],
                // Chủ đề: An toàn pin
                [
                    'topic' => 'an_toan', 'question_type' => 'situation', 'difficulty' => 'easy',
                    'question_text' => 'Tình huống: Nếu phát hiện viên pin bị rò rỉ chất lỏng trắng hoặc sẫm màu, em nên làm gì đầu tiên?',
                    'options' => ['A' => 'Dùng tay không lau sạch và giữ lại dùng tiếp', 'B' => 'Không chạm trực tiếp, đeo găng tay/dùng kẹp cho vào túi kín và báo người lớn', 'C' => 'Ngâm pin vào nước sạch để rửa', 'D' => 'Mở vỏ pin để kiểm tra bên trong'],
                    'correct_option' => 'B',
                    'explanation' => 'Chất rò rỉ từ pin có thể gây kích ứng da và mắt. Cần tránh tiếp xúc trực tiếp, bọc kín và bàn giao cho người phụ trách.',
                ],
                [
                    'topic' => 'an_toan', 'question_type' => 'behavior', 'difficulty' => 'easy',
                    'question_text' => 'Hành vi nào sau đây là SAI khi bảo quản pin đã qua sử dụng?',
                    'options' => ['A' => 'Đựng pin trong lọ nhựa hoặc hộp khô ráo có nắp đậy', 'B' => 'Dán băng dính cách điện ở hai cực pin lithium/pin điện thoại', 'C' => 'Đặt pin cũ gần bếp gas hoặc nơi nắng nóng trực tiếp', 'D' => 'Để xa tầm tay trẻ em'],
                    'correct_option' => 'C',
                    'explanation' => 'Nhiệt độ cao có thể làm pin cũ bị phồng, rò rỉ hoặc thậm chí cháy nổ.',
                ],
                [
                    'topic' => 'an_toan', 'question_type' => 'true_false', 'difficulty' => 'easy',
                    'question_text' => 'Đúng hay Sai: Học sinh nên tự tháo vỏ pin để phân loại kim loại bên trong trước khi mang đến điểm thu gom.',
                    'options' => ['A' => 'Đúng', 'B' => 'Sai'],
                    'correct_option' => 'B',
                    'explanation' => 'Tuyệt đối KHÔNG tự tháo, mở, cắt hoặc thử nghiệm pin vì rất dễ gây bỏng hóa chất hoặc chập cháy.',
                ],
                [
                    'topic' => 'an_toan', 'question_type' => 'situation', 'difficulty' => 'medium',
                    'question_text' => 'Khi cất trữ nhiều pin cũ trước ngày nộp tại trường, cách nào giúp hạn chế chập điện giữa các cực pin?',
                    'options' => ['A' => 'Đổ chung với chìa khóa kim loại trong túi', 'B' => 'Dán băng keo che cực pin điện thoại/pin 9V và để trong hộp khô ráo', 'C' => 'Bọc pin bằng giấy bạc nhôm', 'D' => 'Để pin ngoài trời cho thoáng'],
                    'correct_option' => 'B',
                    'explanation' => 'Dán băng keo cách điện lên các cực pin giúp ngăn ngừa đoản mạch khi các viên pin chạm vào nhau.',
                ],
                // Chủ đề: Thu gom pin
                [
                    'topic' => 'thu_gom', 'question_type' => 'mcq', 'difficulty' => 'easy',
                    'question_text' => 'Tại trường học triển khai GREEN POINT, pin cũ sau khi thu gom sẽ được cộng điểm khi nào?',
                    'options' => ['A' => 'Ngay khi học sinh tự khai báo trên web', 'B' => 'Khi nhân viên điểm thu gom kiểm tra và xác nhận hợp lệ', 'C' => 'Khi vứt vào thùng rác lớp', 'D' => 'Sau khi chụp ảnh bất kỳ trên mạng'],
                    'correct_option' => 'B',
                    'explanation' => 'Để đảm bảo minh bạch và chống gian lận, chỉ pin được nhân viên tiếp nhận kiểm tra và xác nhận mới được cộng điểm.',
                ],
                [
                    'topic' => 'thu_gom', 'question_type' => 'mcq', 'difficulty' => 'medium',
                    'question_text' => 'Loại pin nào sau đây KHÔNG đủ điều kiện tiếp nhận thông thường tại điểm thu gom GREEN POINT?',
                    'options' => ['A' => 'Pin tiểu AA còn nguyên vẹn', 'B' => 'Pin tiểu AAA đã hết điện', 'C' => 'Pin đã bị tháo rời hoặc rò rỉ nặng mất an toàn', 'D' => 'Pin cúc áo còn nguyên vỏ'],
                    'correct_option' => 'C',
                    'explanation' => 'Pin tháo rời, rò rỉ hoặc không đảm bảo an toàn không được tính điểm và nhân viên có quyền từ chối tiếp nhận.',
                ],
                [
                    'topic' => 'thu_gom', 'question_type' => 'behavior', 'difficulty' => 'easy',
                    'question_text' => 'Mỗi học sinh có thể đóng góp cho cả điểm cá nhân và điểm thi đua lớp bằng hành động nào?',
                    'options' => ['A' => 'Mua điểm lớp bằng điểm cá nhân', 'B' => 'Mang pin cũ hợp lệ đến điểm thu gom để được xác nhận', 'C' => 'Chơi lại GREEN QUIZ nhiều lần', 'D' => 'Đổi tài khoản để nhận điểm'],
                    'correct_option' => 'B',
                    'explanation' => 'Một giao dịch thu gom pin hợp lệ được ghi nhận đồng thời vào Green Point cá nhân và Green Class tập thể lớp.',
                ],
                [
                    'topic' => 'thu_gom', 'question_type' => 'true_false', 'difficulty' => 'easy',
                    'question_text' => 'Đúng hay Sai: Pin đã qua sử dụng nên được gom riêng với rác hữu cơ và rác tái chế thông thường.',
                    'options' => ['A' => 'Đúng', 'B' => 'Sai'],
                    'correct_option' => 'A',
                    'explanation' => 'Pin là rác thải nguy hại cần được phân loại và thu gom riêng để chuyển giao cho đơn vị xử lý chuyên dụng.',
                ],
                // Chủ đề: Môi trường
                [
                    'topic' => 'moi_truong', 'question_type' => 'mcq', 'difficulty' => 'medium',
                    'question_text' => 'Nếu pin cũ bị chôn lấp chung với rác sinh hoạt, hậu quả lớn nhất đối với môi trường là gì?',
                    'options' => ['A' => 'Giúp đất tơi xốp hơn', 'B' => 'Kim loại nặng ngấm vào đất và nguồn nước ngầm gây ô nhiễm lâu dài', 'C' => 'Tự phân hủy hoàn toàn sau 1 tuần', 'D' => 'Không gây ảnh hưởng gì'],
                    'correct_option' => 'B',
                    'explanation' => 'Khi vỏ pin bị ăn mòn trong đất, hóa chất và kim loại nặng sẽ rò rỉ vào đất và mạch nước ngầm, ảnh hưởng cây trồng và con người.',
                ],
                [
                    'topic' => 'moi_truong', 'question_type' => 'behavior', 'difficulty' => 'easy',
                    'question_text' => 'Hành động nào giúp giảm lượng pin thải ra môi trường mỗi năm?',
                    'options' => ['A' => 'Ưu tiên sử dụng pin sạc lại cho thiết bị dùng thường xuyên', 'B' => 'Vứt pin còn một nửa năng lượng', 'C' => 'Mua pin kém chất lượng để nhanh phải thay', 'D' => 'Tháo pin vứt bỏ ngay khi không dùng'],
                    'correct_option' => 'A',
                    'explanation' => 'Sử dụng pin sạc lại giúp giảm đáng kể số lượng pin dùng một lần bị thải bỏ.',
                ],
                [
                    'topic' => 'moi_truong', 'question_type' => 'mcq', 'difficulty' => 'hard',
                    'question_text' => 'Việc đốt pin cũ cùng rác thải sinh hoạt gây ra nguy cơ nào?',
                    'options' => ['A' => 'Tạo ra không khí trong lành', 'B' => 'Phát tán khí độc và nguy cơ cháy nổ rất cao', 'C' => 'Thu hồi được vàng ngay lập tức', 'D' => 'Giảm hiệu ứng nhà kính'],
                    'correct_option' => 'B',
                    'explanation' => 'Đốt pin giải phóng khói độc chứa kim loại nặng vào không khí và dễ gây phát nổ.',
                ],
                [
                    'topic' => 'moi_truong', 'question_type' => 'true_false', 'difficulty' => 'easy',
                    'question_text' => 'Đúng hay Sai: Ô nhiễm đất do kim loại nặng từ pin có thể đi vào chuỗi thức ăn của con người.',
                    'options' => ['A' => 'Đúng', 'B' => 'Sai'],
                    'correct_option' => 'A',
                    'explanation' => 'Cây trồng và sinh vật nước hấp thụ kim loại nặng từ đất/nước ô nhiễm, sau đó tích tụ dần trong chuỗi thức ăn.',
                ],
                // Chủ đề: Tái chế
                [
                    'topic' => 'tai_che', 'question_type' => 'mcq', 'difficulty' => 'medium',
                    'question_text' => 'Ý nghĩa chính của mô hình "kinh tế tuần hoàn" đối với pin cũ là gì?',
                    'options' => ['A' => 'Sử dụng một lần rồi chôn lấp thật sâu', 'B' => 'Thu hồi vật liệu có giá trị như kẽm, niken, lithium để tái sản xuất', 'C' => 'Xuất khẩu rác ra biển', 'D' => 'Không sử dụng bất kỳ thiết bị điện tử nào'],
                    'correct_option' => 'B',
                    'explanation' => 'Tái chế pin đúng quy trình giúp thu hồi kim loại quý, giảm khai thác tài nguyên mới và bảo vệ môi trường.',
                ],
                [
                    'topic' => 'tai_che', 'question_type' => 'mcq', 'difficulty' => 'easy',
                    'question_text' => 'Đơn vị nào sẽ xử lý số lượng pin cũ mà nhà trường đã thu gom?',
                    'options' => ['A' => 'Đốt tại sân trường', 'B' => 'Đơn vị có chức năng thu gom và xử lý chất thải nguy hại', 'C' => 'Đổ xuống sông gần trường', 'D' => 'Phát lại cho học sinh tự xử lý'],
                    'correct_option' => 'B',
                    'explanation' => 'Pin cũ được bàn giao cho đơn vị xử lý chuyên nghiệp có giấy phép để tái chế hoặc xử lý an toàn.',
                ],
                [
                    'topic' => 'tai_che', 'question_type' => 'situation', 'difficulty' => 'medium',
                    'question_text' => 'Một bạn trong lớp hỏi: "Pin cũ thu gom rồi có thể đổi thành tiền mặt không?". Theo quy chế GREEN POINT, câu trả lời đúng là gì?',
                    'options' => ['A' => 'Có, 1 điểm = 1.000 đồng tiền mặt', 'B' => 'Không quy đổi thành tiền mặt, chỉ đổi thành đặc quyền thực tế trong trường học', 'C' => 'Chỉ đổi tiền mặt vào cuối năm', 'D' => 'Bán điểm lớp để lấy tiền mặt'],
                    'correct_option' => 'B',
                    'explanation' => 'Nguyên tắc thiết kế của GREEN POINT là KHÔNG quy đổi điểm thành tiền mặt; điểm được dùng đổi các đặc quyền thực tế trong trường.',
                ],
                [
                    'topic' => 'tai_che', 'question_type' => 'behavior', 'difficulty' => 'easy',
                    'question_text' => 'Sau khi hết pin ở nhà, cách làm nào thể hiện tinh thần "Chiến binh xanh"?',
                    'options' => ['A' => 'Vứt lẫn vào thùng rác nhà bếp', 'B' => 'Gom vào hộp riêng, vận động gia đình cùng thu gom và mang đến điểm GREEN POINT', 'C' => 'Ném ra bãi đất trống', 'D' => 'Cất giấu trong ngăn bàn ẩm ướt'],
                    'correct_option' => 'B',
                    'explanation' => 'Thói quen phân loại tại nhà và lan tỏa đến gia đình là hành động thiết thực nhất để bảo vệ môi trường.',
                ],
            ];

            foreach ($questions as $q) {
                QuizQuestion::create($q);
            }
        }

        // 6. Tạo bộ câu hỏi tuần hiện tại (10 câu, 6 phút, +2đ/câu)
        $questionIds = QuizQuestion::where('is_active', true)->pluck('id')->take(10)->toArray();
        QuizWeek::firstOrCreate(
            ['week_key' => $weekKey],
            [
                'title' => 'Thử thách xanh tuần ' . now()->format('W/o'),
                'description' => '10 câu hỏi trắc nghiệm kiến thức về pin, an toàn sử dụng, thu gom đúng cách và bảo vệ môi trường. Mỗi câu đúng +2 GP, tối đa 20 GP/tuần.',
                'question_count' => 10,
                'duration_minutes' => 6,
                'points_per_question' => 2,
                'question_ids' => $questionIds,
                'opens_at' => now()->startOfWeek(),
                'closes_at' => now()->endOfWeek(),
                'status' => 'open',
            ]
        );

        // 7. Hoạt động môi trường mẫu
        if (GreenActivity::count() === 0) {
            GreenActivity::create([
                'title' => 'Tham gia ngày hội thu gom pin',
                'scope' => 'individual',
                'points' => 10,
                'class_points' => 20,
                'activity_date' => now()->addDays(3)->toDateString(),
                'description' => 'Mang pin cũ đã phân loại đến sân trường trong Ngày hội Xanh. Cá nhân +10 GP, tập thể lớp +20 điểm Green Class.',
                'status' => 'active',
                'created_by' => $admin->id,
            ]);
            GreenActivity::create([
                'title' => 'Tham gia buổi tuyên truyền môi trường',
                'scope' => 'individual',
                'points' => 5,
                'class_points' => 10,
                'activity_date' => now()->addDays(5)->toDateString(),
                'description' => 'Sinh hoạt dưới cờ chuyên đề phân loại pin cũ và an toàn hóa chất.',
                'status' => 'active',
                'created_by' => $admin->id,
            ]);
            GreenActivity::create([
                'title' => 'Thử thách môi trường tuần: Góc thu gom pin xanh tại lớp',
                'scope' => 'class',
                'points' => 0,
                'class_points' => 10,
                'activity_date' => now()->endOfWeek()->toDateString(),
                'description' => 'Lớp trang bị hộp thu gom pin an toàn có nắp đậy và bảng hướng dẫn phân loại rõ ràng.',
                'status' => 'active',
                'created_by' => $admin->id,
            ]);
        }

        // 8. Dữ liệu giao dịch mẫu & điểm thi đua tuần
        if (ClassPointTransaction::count() === 0) {
            $classSeed = [
                '10/1' => 125,
                '11/1' => 108,
                '10/2' => 76,
                '12/1' => 64,
                '11/2' => 42,
                '10/3' => 28,
            ];
            foreach ($classSeed as $cName => $pts) {
                $cls = $classes[$cName];
                $cls->update(['current_week_points' => $pts]);
                ClassPointTransaction::create([
                    'code' => GreenPointService::generateCode('CLS'),
                    'school_class_id' => $cls->id,
                    'class_name' => $cName,
                    'source_type' => 'battery',
                    'points' => $pts,
                    'week_key' => $weekKey,
                    'description' => "Tổng hợp đóng góp pin hợp lệ của lớp {$cName} trong tuần",
                    'status' => 'confirmed',
                    'confirmed_by' => $staff->id,
                    'confirmed_at' => now(),
                ]);
            }

            // Lịch sử tuần trước đã khóa sổ
            $prevSeed = [
                '10/1' => 210,
                '11/1' => 145,
                '10/2' => 88,
                '12/1' => 54,
                '11/2' => 46,
                '10/3' => 30,
            ];
            foreach ($prevSeed as $cName => $pts) {
                WeeklyClassSummary::create([
                    'school_class_id' => $classes[$cName]->id,
                    'class_name' => $cName,
                    'week_key' => $prevWeekKey,
                    'total_points' => $pts,
                    'emulation_score' => SchoolClass::emulationScoreFor($pts),
                    'status' => 'approved',
                    'approved_by' => $admin->id,
                    'approved_at' => now()->subDays(1),
                ]);
            }
        }

        if (PointTransaction::count() === 0 && !empty($students[0])) {
            $sample = $students[0];
            PointTransaction::create([
                'code' => 'PIN-DEMO-001',
                'user_id' => $sample->id,
                'class_name' => $sample->class_name,
                'source_type' => 'battery',
                'points' => 40,
                'battery_type' => 'Pin tiểu AA',
                'quantity' => 20,
                'class_points_awarded' => 40,
                'week_key' => $weekKey,
                'description' => 'Thu gom 20 Pin tiểu AA tại điểm trường',
                'status' => 'confirmed',
                'confirmed_by' => $staff->id,
                'confirmed_at' => now()->subDays(2),
            ]);
            PointTransaction::create([
                'code' => 'QIZ-DEMO-001',
                'user_id' => $sample->id,
                'class_name' => $sample->class_name,
                'source_type' => 'quiz',
                'points' => 18,
                'class_points_awarded' => 0,
                'week_key' => $prevWeekKey,
                'description' => 'GREEN QUIZ tuần trước (9/10 câu đúng)',
                'status' => 'confirmed',
                'confirmed_at' => now()->subDays(4),
            ]);
            PointTransaction::create([
                'code' => 'ACT-DEMO-001',
                'user_id' => $sample->id,
                'class_name' => $sample->class_name,
                'source_type' => 'activity',
                'points' => 10,
                'class_points_awarded' => 0,
                'week_key' => $weekKey,
                'description' => 'Tham gia ngày hội thu gom pin',
                'status' => 'confirmed',
                'confirmed_by' => $admin->id,
                'confirmed_at' => now()->subDay(),
            ]);
        }
    }
}

