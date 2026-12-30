<?php

namespace Database\Seeders;

use App\Models\AuditLog;
use App\Models\Battery;
use App\Models\Blog;
use App\Models\ClassPointTransaction;
use App\Models\GreenActivity;
use App\Models\PointTransaction;
use App\Models\QuizAttempt;
use App\Models\QuizQuestion;
use App\Models\QuizWeek;
use App\Models\Reward;
use App\Models\RewardRedemption;
use App\Models\SchoolClass;
use App\Models\User;
use App\Models\WeeklyClassSummary;
use App\Services\GreenPointService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class GreenPointSeeder extends Seeder
{
    public function run()
    {
        if (AuditLog::where('action', 'seed_5months_v3')->exists()) {
            return;
        }

        DB::transaction(function () {
            $now = now();
            $weekKey = GreenPointService::currentWeekKey();

            // 1. Tạo 12 tập thể lớp (Khối 10, 11, 12)
            $classNames = [
                '10/1', '10/2', '10/3', '10/4',
                '11/1', '11/2', '11/3', '11/4',
                '12/1', '12/2', '12/3', '12/4',
            ];
            $classes = [];
            foreach ($classNames as $name) {
                $classes[$name] = SchoolClass::firstOrCreate(
                    ['name' => $name],
                    ['grade' => explode('/', $name)[0], 'current_week_points' => 0]
                );
            }

            // 2. Tài khoản Ban quản lý, Nhân viên thu gom & GVCN
            $admin = User::firstOrCreate(
                ['email' => 'doantruong@greenpoint.edu.vn'],
                [
                    'name' => 'BCH Đoàn Trường THPT Xanh',
                    'password' => Hash::make('GreenPoint@123'),
                    'status' => User::ROLE_ADMIN,
                    'student_code' => 'AD-001',
                    'point' => 0,
                ]
            );

            $staff1 = User::firstOrCreate(
                ['email' => 'thugom@greenpoint.edu.vn'],
                [
                    'name' => 'Thầy Lê Văn Hùng (Trạm thu gom Sảnh A)',
                    'password' => Hash::make('GreenPoint@123'),
                    'status' => User::ROLE_STAFF,
                    'student_code' => 'NV-001',
                    'point' => 0,
                ]
            );

            $staff2 = User::firstOrCreate(
                ['email' => 'thugom2@greenpoint.edu.vn'],
                [
                    'name' => 'Cô Phạm Thu Hà (Trạm thu gom Thư viện)',
                    'password' => Hash::make('GreenPoint@123'),
                    'status' => User::ROLE_STAFF,
                    'student_code' => 'NV-002',
                    'point' => 0,
                ]
            );

            $teachersData = [
                ['email' => 'gvcn10a1@greenpoint.edu.vn', 'name' => 'Cô Nguyễn Thị Lan',   'code' => 'GV-101', 'class' => '10/1'],
                ['email' => 'gvcn10a2@greenpoint.edu.vn', 'name' => 'Thầy Đặng Minh Quân', 'code' => 'GV-102', 'class' => '10/2'],
                ['email' => 'gvcn11a1@greenpoint.edu.vn', 'name' => 'Thầy Trần Quốc Tuấn', 'code' => 'GV-111', 'class' => '11/1'],
                ['email' => 'gvcn11a2@greenpoint.edu.vn', 'name' => 'Cô Võ Bích Ngọc',     'code' => 'GV-112', 'class' => '11/2'],
                ['email' => 'gvcn12a1@greenpoint.edu.vn', 'name' => 'Cô Hoàng Minh Tâm',   'code' => 'GV-121', 'class' => '12/1'],
                ['email' => 'gvcn12a2@greenpoint.edu.vn', 'name' => 'Thầy Phan Thanh Hải', 'code' => 'GV-122', 'class' => '12/2'],
            ];
            foreach ($teachersData as $t) {
                $teacher = User::firstOrCreate(
                    ['email' => $t['email']],
                    [
                        'name' => $t['name'],
                        'password' => Hash::make('GreenPoint@123'),
                        'status' => User::ROLE_TEACHER,
                        'student_code' => $t['code'],
                        'class_name' => $t['class'],
                        'point' => 0,
                    ]
                );
                $classes[$t['class']]->update(['homeroom_teacher_id' => $teacher->id]);
            }

            // 3. Danh sách 30 học sinh hoạt động xuyên suốt 5 tháng (Học kỳ I)
            $studentsData = [
                ['name' => 'Trần Minh Khôi',      'email' => 'hocsinh@greenpoint.edu.vn',      'student_code' => 'HS1001', 'class_name' => '10/1'],
                ['name' => 'Nguyễn Bảo An',       'email' => 'baoan101@greenpoint.edu.vn',     'student_code' => 'HS1002', 'class_name' => '10/1'],
                ['name' => 'Lê Hoàng Nam',        'email' => 'hoangnam102@greenpoint.edu.vn',  'student_code' => 'HS1003', 'class_name' => '10/2'],
                ['name' => 'Phạm Thùy Dương',     'email' => 'thuyduong111@greenpoint.edu.vn', 'student_code' => 'HS1101', 'class_name' => '11/1'],
                ['name' => 'Võ Gia Huy',          'email' => 'giahuy121@greenpoint.edu.vn',    'student_code' => 'HS1201', 'class_name' => '12/1'],
                ['name' => 'Đặng Ngọc Mai',       'email' => 'ngocmai101@greenpoint.edu.vn',   'student_code' => 'HS1004', 'class_name' => '10/1'],
                ['name' => 'Bùi Quốc Khánh',      'email' => 'quockhanh103@greenpoint.edu.vn', 'student_code' => 'HS1005', 'class_name' => '10/3'],
                ['name' => 'Hoàng Khánh Linh',    'email' => 'khanhlinh104@greenpoint.edu.vn', 'student_code' => 'HS1006', 'class_name' => '10/4'],
                ['name' => 'Ngô Tuấn Kiệt',       'email' => 'tuankiet111@greenpoint.edu.vn',  'student_code' => 'HS1102', 'class_name' => '11/1'],
                ['name' => 'Đỗ Minh Châu',        'email' => 'minhchau112@greenpoint.edu.vn',  'student_code' => 'HS1103', 'class_name' => '11/2'],
                ['name' => 'Trương Hải Đăng',     'email' => 'haidang113@greenpoint.edu.vn',   'student_code' => 'HS1104', 'class_name' => '11/3'],
                ['name' => 'Lý Thanh Thảo',       'email' => 'thanhthao114@greenpoint.edu.vn', 'student_code' => 'HS1105', 'class_name' => '11/4'],
                ['name' => 'Phan Đức Trọng',      'email' => 'ductrong121@greenpoint.edu.vn',  'student_code' => 'HS1202', 'class_name' => '12/1'],
                ['name' => 'Vũ Hà My',            'email' => 'hamy122@greenpoint.edu.vn',      'student_code' => 'HS1203', 'class_name' => '12/2'],
                ['name' => 'Đinh Gia Bảo',        'email' => 'giabao123@greenpoint.edu.vn',    'student_code' => 'HS1204', 'class_name' => '12/3'],
                ['name' => 'Mai Phương Thảo',     'email' => 'phuongthao124@greenpoint.edu.vn','student_code' => 'HS1205', 'class_name' => '12/4'],
                ['name' => 'Hồ Nhật Minh',        'email' => 'nhatminh102@greenpoint.edu.vn',  'student_code' => 'HS1007', 'class_name' => '10/2'],
                ['name' => 'Dương Quỳnh Anh',     'email' => 'quynhanh112@greenpoint.edu.vn',  'student_code' => 'HS1106', 'class_name' => '11/2'],
                ['name' => 'Tạ Minh Đức',         'email' => 'minhduc103@greenpoint.edu.vn',   'student_code' => 'HS1008', 'class_name' => '10/3'],
                ['name' => 'Châu Bảo Ngọc',       'email' => 'baongoc122@greenpoint.edu.vn',   'student_code' => 'HS1206', 'class_name' => '12/2'],
                ['name' => 'Lương Thế Vinh',      'email' => 'thevinh113@greenpoint.edu.vn',   'student_code' => 'HS1107', 'class_name' => '11/3'],
                ['name' => 'Nguyễn Yến Nhi',      'email' => 'yennhi104@greenpoint.edu.vn',    'student_code' => 'HS1009', 'class_name' => '10/4'],
                ['name' => 'Trịnh Quốc Bảo',      'email' => 'quocbao123@greenpoint.edu.vn',   'student_code' => 'HS1207', 'class_name' => '12/3'],
                ['name' => 'Cao Thiên Ân',        'email' => 'thienan114@greenpoint.edu.vn',   'student_code' => 'HS1108', 'class_name' => '11/4'],
                ['name' => 'Lâm Gia Hân',         'email' => 'giahan101@greenpoint.edu.vn',    'student_code' => 'HS1010', 'class_name' => '10/1'],
                ['name' => 'Phùng Tuấn Anh',      'email' => 'tuananh111@greenpoint.edu.vn',   'student_code' => 'HS1109', 'class_name' => '11/1'],
                ['name' => 'Đoàn Khánh Vy',       'email' => 'khanhvy121@greenpoint.edu.vn',   'student_code' => 'HS1208', 'class_name' => '12/1'],
                ['name' => 'Huỳnh Minh Triết',    'email' => 'minhtriet102@greenpoint.edu.vn', 'student_code' => 'HS1011', 'class_name' => '10/2'],
                ['name' => 'Tô Ngọc Ánh',         'email' => 'ngocanh112@greenpoint.edu.vn',   'student_code' => 'HS1110', 'class_name' => '11/2'],
                ['name' => 'Kiều Anh Tuấn',       'email' => 'anhtuan124@greenpoint.edu.vn',   'student_code' => 'HS1209', 'class_name' => '12/4'],
            ];

            $students = [];
            foreach ($studentsData as $s) {
                $students[] = User::firstOrCreate(
                    ['email' => $s['email']],
                    array_merge($s, [
                        'password' => Hash::make('GreenPoint@123'),
                        'status' => User::ROLE_STUDENT,
                        'point' => 0,
                    ])
                );
            }

            // 4. Bảng điểm các loại pin
            $batterySpecs = [
                ['name_battery' => 'Pin tiểu AA',    'size' => '14.5 x 50.5 mm',  'shape' => 'Trụ tròn',     'point' => 2, 'image' => 'pin-aa'],
                ['name_battery' => 'Pin tiểu AAA',   'size' => '10.5 x 44.5 mm',  'shape' => 'Trụ tròn',     'point' => 2, 'image' => 'pin-aaa'],
                ['name_battery' => 'Pin cúc áo',     'size' => '11.6 x 5.4 mm',   'shape' => 'Hình nút',     'point' => 2, 'image' => 'pin-button'],
                ['name_battery' => 'Pin điện thoại', 'size' => 'Đa dạng (Li-ion)','shape' => 'Chữ nhật dẹt', 'point' => 5, 'image' => 'pin-phone'],
            ];
            $batteryModels = [];
            foreach ($batterySpecs as $b) {
                $batteryModels[] = Battery::firstOrCreate(['name_battery' => $b['name_battery']], $b);
            }

            // 5. Danh mục 8 phần thưởng GREEN REWARDS (quy mô 5 tháng vận hành sôi động)
            $rewardsData = [
                ['name' => 'Mượn thêm 1 cuốn sách thư viện',   'description' => 'Tăng giới hạn mượn thêm 1 đầu sách yêu thích tại thư viện trường.', 'points_required' => 20,  'quantity' => 150, 'remaining' => 64,  'condition_text' => 'Một lần đổi',   'manager_name' => 'Thư viện nhà trường', 'icon' => 'bx-book-open'],
                ['name' => 'Ưu tiên chọn sách mới',            'description' => 'Quyền đăng ký mượn sớm nhất các đầu sách mới nhập trong 1 tuần.',   'points_required' => 30,  'quantity' => 90,  'remaining' => 38,  'condition_text' => 'Một tuần',      'manager_name' => 'Thư viện nhà trường', 'icon' => 'bx-bookmark-heart'],
                ['name' => 'Giấy chứng nhận Chiến binh xanh',  'description' => 'Giấy chứng nhận đóng góp bảo vệ môi trường có xác nhận Đoàn trường.', 'points_required' => 40,  'quantity' => 200, 'remaining' => 112, 'condition_text' => 'Một lần',       'manager_name' => 'Đoàn trường',         'icon' => 'bx-award'],
                ['name' => 'Tham gia sinh hoạt CLB môi trường','description' => 'Vé mời đặc biệt tham dự 1 buổi workshop thực hành CLB Môi trường.',  'points_required' => 50,  'quantity' => 80,  'remaining' => 34,  'condition_text' => 'Một buổi',      'manager_name' => 'CLB Môi trường',      'icon' => 'bx-leaf'],
                ['name' => 'Đề xuất hoạt động với Đoàn trường','description' => 'Trình bày ý tưởng dự án xanh của riêng bạn cùng BCH Đoàn trường.',   'points_required' => 70,  'quantity' => 35,  'remaining' => 16,  'condition_text' => 'Một lần',       'manager_name' => 'BCH Đoàn trường',     'icon' => 'bx-bulb'],
                ['name' => 'Giao lưu cùng BCH Đoàn trường',    'description' => 'Buổi trà chiều giao lưu kỹ năng thủ lĩnh thanh niên cùng BCH Đoàn.', 'points_required' => 80,  'quantity' => 40,  'remaining' => 19,  'condition_text' => 'Theo lịch',     'manager_name' => 'BCH Đoàn trường',     'icon' => 'bx-group'],
                ['name' => 'Ăn cơm cùng Bí thư Đoàn trường',   'description' => 'Suất cơm trưa thân mật cùng Bí thư Đoàn trường chia sẻ định hướng.',  'points_required' => 100, 'quantity' => 25,  'remaining' => 9,   'condition_text' => 'Một suất',      'manager_name' => 'Bí thư Đoàn trường',  'icon' => 'bx-restaurant'],
                ['name' => 'Tham gia trải nghiệm môi trường',  'description' => 'Chuyến dã ngoại thực tế tìm hiểu hệ sinh thái & nhà máy tái chế.',    'points_required' => 150, 'quantity' => 30,  'remaining' => 14,  'condition_text' => 'Theo kế hoạch', 'manager_name' => 'Đoàn trường & BGH',   'icon' => 'bx-compass'],
            ];
            $rewardModels = [];
            foreach ($rewardsData as $r) {
                $rewardModels[] = Reward::updateOrCreate(
                    ['name' => $r['name']],
                    array_merge($r, [
                        'valid_until' => $now->copy()->addMonths(5)->toDateString(),
                        'is_active' => true,
                    ])
                );
            }

            // 6. Ngân hàng 20 câu hỏi GREEN QUIZ
            if (QuizQuestion::count() === 0) {
                $questions = [
                    ['topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'easy', 'question_text' => 'Pin tiểu thông dụng dùng trong điều khiển tivi thường là loại nào?', 'options' => ['A' => 'Pin AAA / AA', 'B' => 'Pin ô tô 12V', 'C' => 'Pin mặt trời', 'D' => 'Pin nhiên liệu'], 'correct_option' => 'A', 'explanation' => 'Điều khiển từ xa, đồng hồ treo tường thường dùng pin AA hoặc AAA điện áp 1.5V.'],
                    ['topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Kim loại nặng nào thường có trong pin cũ và gây hại nghiêm trọng cho sức khỏe?', 'options' => ['A' => 'Canxi và Magie', 'B' => 'Chì, Thủy ngân, Cadimi', 'C' => 'Sắt và Nhôm tinh khiết', 'D' => 'Natri và Kali'], 'correct_option' => 'B', 'explanation' => 'Pin cũ chứa chì (Pb), thủy ngân (Hg), cadimi (Cd) có thể tích tụ sinh học và gây bệnh.'],
                    ['topic' => 'pin', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Pin cúc áo tuy nhỏ nhưng vẫn cần được thu gom riêng như pin AA?', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'A', 'explanation' => 'Pin cúc áo có thể chứa thủy ngân hoặc lithium, rất nguy hiểm nếu thải lẫn vào rác sinh hoạt.'],
                    ['topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Pin điện thoại thông minh hiện đại chủ yếu thuộc công nghệ nào?', 'options' => ['A' => 'Pin kẽm-carbon', 'B' => 'Pin Lithium-ion (Li-ion)', 'C' => 'Pin kiềm dùng một lần', 'D' => 'Pin chì-axit'], 'correct_option' => 'B', 'explanation' => 'Pin Lithium-ion có mật độ năng lượng cao và sạc lại được nhiều lần.'],
                    ['topic' => 'an_toan', 'question_type' => 'situation', 'difficulty' => 'easy', 'question_text' => 'Tình huống: Nếu phát hiện viên pin bị rò rỉ chất lỏng trắng, em nên làm gì đầu tiên?', 'options' => ['A' => 'Dùng tay không lau sạch', 'B' => 'Không chạm trực tiếp, đeo găng tay cho vào túi kín và báo người lớn', 'C' => 'Ngâm pin vào nước sạch', 'D' => 'Mở vỏ pin kiểm tra'], 'correct_option' => 'B', 'explanation' => 'Chất rò rỉ gây kích ứng da và mắt; cần bọc kín và báo người phụ trách.'],
                    ['topic' => 'an_toan', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Hành vi nào sau đây là SAI khi bảo quản pin đã qua sử dụng?', 'options' => ['A' => 'Đựng pin trong hộp nhựa khô ráo có nắp', 'B' => 'Dán băng dính cách điện hai cực pin lithium', 'C' => 'Đặt pin cũ gần bếp gas hoặc nơi nắng nóng', 'D' => 'Để xa tầm tay trẻ em'], 'correct_option' => 'C', 'explanation' => 'Nhiệt độ cao làm pin cũ dễ phồng, rò rỉ hoặc cháy nổ.'],
                    ['topic' => 'an_toan', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Học sinh nên tự tháo vỏ pin để phân loại kim loại trước khi nộp.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'B', 'explanation' => 'Tuyệt đối KHÔNG tự tháo, mở, cắt hoặc thử nghiệm pin.'],
                    ['topic' => 'an_toan', 'question_type' => 'situation', 'difficulty' => 'medium', 'question_text' => 'Khi cất trữ nhiều pin cũ trước ngày nộp, cách nào giúp hạn chế chập điện?', 'options' => ['A' => 'Đổ chung với chìa khóa kim loại', 'B' => 'Dán băng keo che cực pin điện thoại/pin 9V và để nơi khô ráo', 'C' => 'Bọc bằng giấy bạc nhôm', 'D' => 'Phơi ngoài mưa nắng'], 'correct_option' => 'B', 'explanation' => 'Dán băng keo cách điện ngăn đoản mạch giữa các cực pin.'],
                    ['topic' => 'thu_gom', 'question_type' => 'mcq', 'difficulty' => 'easy', 'question_text' => 'Tại trường học triển khai GREEN POINT, pin cũ được cộng điểm khi nào?', 'options' => ['A' => 'Ngay khi tự khai báo trên web', 'B' => 'Khi nhân viên điểm thu gom kiểm tra và xác nhận hợp lệ', 'C' => 'Khi bỏ vào thùng rác lớp', 'D' => 'Khi gửi ảnh qua tin nhắn'], 'correct_option' => 'B', 'explanation' => 'Chỉ pin được nhân viên tiếp nhận xác nhận mới được cộng điểm.'],
                    ['topic' => 'thu_gom', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Loại pin nào KHÔNG đủ điều kiện tiếp nhận thông thường tại điểm thu gom?', 'options' => ['A' => 'Pin tiểu AA nguyên vẹn', 'B' => 'Pin tiểu AAA hết điện', 'C' => 'Pin đã tháo rời hoặc rò rỉ nặng mất an toàn', 'D' => 'Pin cúc áo nguyên vỏ'], 'correct_option' => 'C', 'explanation' => 'Pin tháo rời, rò rỉ nặng không được tính điểm để đảm bảo an toàn cho học sinh.'],
                    ['topic' => 'thu_gom', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Học sinh đóng góp đồng thời cho điểm cá nhân và điểm thi đua lớp bằng hành động nào?', 'options' => ['A' => 'Mua điểm lớp bằng điểm cá nhân', 'B' => 'Mang pin cũ hợp lệ đến điểm thu gom để xác nhận', 'C' => 'Chơi lại GREEN QUIZ nhiều lần', 'D' => 'Mượn tài khoản bạn khác'], 'correct_option' => 'B', 'explanation' => 'Giao dịch thu gom pin hợp lệ được ghi nhận đồng thời vào Green Point và Green Class.'],
                    ['topic' => 'thu_gom', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Pin đã qua sử dụng phải gom riêng với rác hữu cơ và rác sinh hoạt.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'A', 'explanation' => 'Pin là rác thải nguy hại cần thu gom riêng để xử lý chuyên dụng.'],
                    ['topic' => 'moi_truong', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Nếu pin cũ bị chôn lấp chung với rác sinh hoạt, hậu quả lớn nhất là gì?', 'options' => ['A' => 'Giúp đất tơi xốp hơn', 'B' => 'Kim loại nặng ngấm vào đất và mạch nước ngầm gây ô nhiễm lâu dài', 'C' => 'Tự phân hủy sau 1 tuần', 'D' => 'Không gây ảnh hưởng'], 'correct_option' => 'B', 'explanation' => 'Hóa chất và kim loại nặng rò rỉ vào đất và nguồn nước ngầm rất khó khắc phục.'],
                    ['topic' => 'moi_truong', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Hành động nào giúp giảm lượng pin thải ra môi trường mỗi năm?', 'options' => ['A' => 'Ưu tiên dùng pin sạc lại cho thiết bị dùng thường xuyên', 'B' => 'Vứt pin khi còn nửa điện', 'C' => 'Mua pin trôi nổi giá rẻ', 'D' => 'Tháo pin vứt ngay'], 'correct_option' => 'A', 'explanation' => 'Một viên pin sạc có thể thay thế hàng trăm viên pin dùng một lần.'],
                    ['topic' => 'moi_truong', 'question_type' => 'mcq', 'difficulty' => 'hard', 'question_text' => 'Việc đốt pin cũ cùng rác thải sinh hoạt gây ra nguy cơ nào?', 'options' => ['A' => 'Làm sạch không khí', 'B' => 'Phát tán khói độc kim loại nặng và nguy cơ nổ cao', 'C' => 'Thu hồi vàng ngay lập tức', 'D' => 'Giảm hiệu ứng nhà kính'], 'correct_option' => 'B', 'explanation' => 'Đốt pin giải phóng hơi thủy ngân, chì, cadimi độc hại và rất dễ phát nổ.'],
                    ['topic' => 'moi_truong', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Ô nhiễm kim loại nặng từ pin có thể đi vào chuỗi thức ăn của con người.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'A', 'explanation' => 'Cây trồng và thủy sản hấp thụ kim loại nặng rồi tích tụ trong chuỗi thức ăn.'],
                    ['topic' => 'tai_che', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Ý nghĩa chính của "kinh tế tuần hoàn" đối với pin cũ là gì?', 'options' => ['A' => 'Dùng một lần rồi chôn sâu', 'B' => 'Thu hồi kẽm, mangan, niken, lithium để tái sản xuất', 'C' => 'Đổ rác ra đại dương', 'D' => 'Ngừng dùng thiết bị điện'], 'correct_option' => 'B', 'explanation' => 'Tái chế pin giúp thu hồi kim loại quý và giảm khai thác quặng mới.'],
                    ['topic' => 'tai_che', 'question_type' => 'mcq', 'difficulty' => 'easy', 'question_text' => 'Đơn vị nào sẽ xử lý số lượng pin cũ mà nhà trường đã thu gom?', 'options' => ['A' => 'Đốt tại sân trường', 'B' => 'Đơn vị có chức năng thu gom và xử lý chất thải nguy hại', 'C' => 'Đổ xuống kênh rạch', 'D' => 'Phát lại cho học sinh'], 'correct_option' => 'B', 'explanation' => 'Nhà trường bàn giao pin cho đơn vị xử lý chất thải nguy hại được cấp phép.'],
                    ['topic' => 'tai_che', 'question_type' => 'situation', 'difficulty' => 'medium', 'question_text' => 'Theo quy chế GREEN POINT, điểm tích lũy từ pin có đổi thành tiền mặt được không?', 'options' => ['A' => 'Có, 1 GP = 1.000đ', 'B' => 'Không quy đổi tiền mặt, chỉ đổi thành đặc quyền thực tế tại trường', 'C' => 'Đổi tiền mặt cuối học kỳ', 'D' => 'Bán điểm lớp lấy tiền'], 'correct_option' => 'B', 'explanation' => 'GREEN POINT không quy đổi tiền mặt mà đổi thành các đặc quyền giáo dục ý nghĩa.'],
                    ['topic' => 'tai_che', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Khi hết pin ở nhà, cách làm nào thể hiện tinh thần "Chiến binh xanh"?', 'options' => ['A' => 'Vứt vào thùng rác bếp', 'B' => 'Gom vào hộp khô ráo, vận động gia đình cùng thu gom đem tới trường', 'C' => 'Ném ra bãi đất trống', 'D' => 'Cất nơi ẩm ướt'], 'correct_option' => 'B', 'explanation' => 'Phân loại tại nguồn và lan tỏa thói quen xanh tới gia đình là hành động bền vững nhất.'],
                ];
                foreach ($questions as $q) {
                    QuizQuestion::create($q);
                }
            }

            // Dọn các giao dịch demo từ bản seed 2 tháng cũ (nếu có) để xây sổ điểm 5 tháng (22 tuần) chuẩn xác 100%
            PointTransaction::where(function ($q) {
                $q->whereIn('code', ['PIN-DEMO-001', 'QIZ-DEMO-001', 'ACT-DEMO-001'])
                    ->orWhere('code', 'like', 'PIN-20%')
                    ->orWhere('code', 'like', 'PIN-QUEUE-%')
                    ->orWhere('code', 'like', 'QIZ-W%')
                    ->orWhere('code', 'like', 'ACT-2M-%')
                    ->orWhere('code', 'like', 'ACT-5M-%')
                    ->orWhere('code', 'like', 'EXC-RWD-%');
            })->delete();

            ClassPointTransaction::where(function ($q) {
                $q->where('code', 'like', 'CLS-PIN-%')
                    ->orWhere('code', 'like', 'CLSEV-%')
                    ->orWhere('code', 'like', 'CLS-%DEMO%');
            })->delete();

            RewardRedemption::where('code', 'like', 'RWD-2M-%')
                ->orWhere('code', 'like', 'RWD-5M-%')
                ->delete();

            $allQuestionIds = QuizQuestion::where('is_active', true)->pluck('id')->toArray();

            // 7. Tạo trọn bộ 22 tuần GREEN QUIZ xuyên suốt 5 tháng (Tháng 8 -> Tháng 12)
            $weekThemes = [
                21 => 'Tuần 1: Chào năm học mới – Khởi động Trường học Không Rác Pin',
                20 => 'Tuần 2: Cấu tạo viên pin & Những kim loại ẩn giấu',
                19 => 'Tuần 3: Tác hại của Thủy ngân, Chì và Cadimi tới môi trường',
                18 => 'Tuần 4: Phân biệt Pin kiềm, Pin kẽm-carbon và Pin sạc',
                17 => 'Tuần 5: Lễ Khai giảng Xanh – Mỗi chi đoàn một Hộp pin an toàn',
                16 => 'Tuần 6: Quy tắc Vàng bảo quản pin cũ tại gia đình',
                15 => 'Tuần 7: Xử lý an toàn khi phát hiện pin phồng và rò rỉ',
                14 => 'Tuần 8: Sơ kết Tháng 9 – Bảo vệ mạch nước ngầm quê hương',
                13 => 'Tuần 9: Pin cúc áo nhỏ bé nhưng nguy cơ không hề nhỏ',
                12 => 'Tuần 10: Pin Lithium-ion trên điện thoại & Cách chống đoản mạch',
                11 => 'Tuần 11: Chuỗi thức ăn & Sự tích tụ sinh học kim loại nặng',
                10 => 'Tuần 12: Sơ kết Tháng 10 – Ngày hội Đổi Pin lấy Tri thức',
                9  => 'Tuần 13: Vì sao tuyệt đối không đốt hoặc chôn lấp pin cũ?',
                8  => 'Tuần 14: Hành trình tái chế viên pin tại nhà máy chuyên dụng',
                7  => 'Tuần 15: Chào mừng 20/11 – Ngàn viên pin xanh tri ân Thầy Cô',
                6  => 'Tuần 16: Kinh tế tuần hoàn & Tiết kiệm tài nguyên khoáng sản',
                5  => 'Tuần 17: Sơ kết Tháng 11 – Lan tỏa lối sống xanh ra khu dân cư',
                4  => 'Tuần 18: Thói quen sử dụng pin sạc thay thế pin dùng một lần',
                3  => 'Tuần 19: Quy chế minh bạch & Tinh thần trung thực GREEN POINT',
                2  => 'Tuần 20: Đại sứ Môi trường học đường – Hành động nhỏ ý nghĩa lớn',
                1  => 'Tuần 21: Tăng tốc về đích Thi đua Học kỳ I',
                0  => 'Tuần 22: Thử thách Xanh tuần ' . $now->format('W/o') . ' – Tổng kết 5 tháng Học kỳ Xanh',
            ];

            $quizWeeksByOffset = [];
            foreach ($weekThemes as $weeksAgo => $wTitle) {
                $wDate = $now->copy()->subWeeks($weeksAgo);
                $wKey = $wDate->format('o-\WW');
                shuffle($allQuestionIds);
                $pickedIds = array_slice($allQuestionIds, 0, 10);

                $quizWeeksByOffset[$weeksAgo] = QuizWeek::updateOrCreate(
                    ['week_key' => $wKey],
                    [
                        'title' => $wTitle,
                        'description' => 'Bộ 10 câu hỏi trắc nghiệm kiến thức pin & môi trường hằng tuần. Mỗi câu đúng +2 GP, tối đa 20 GP/tuần.',
                        'question_count' => 10,
                        'duration_minutes' => 6,
                        'points_per_question' => 2,
                        'question_ids' => $pickedIds,
                        'opens_at' => $wDate->copy()->startOfWeek(),
                        'closes_at' => $wDate->copy()->endOfWeek(),
                        'status' => $weeksAgo === 0 ? 'open' : 'locked',
                    ]
                );
            }

            // 8. Chuỗi 10 sự kiện môi trường xuyên suốt 5 tháng (7 đã hoàn thành + 3 đang mở)
            $activitiesSeed = [
                ['title' => 'Lễ phát động Chiến dịch GREEN POINT đầu năm học', 'scope' => 'individual', 'points' => 10, 'class_points' => 20, 'days_offset' => -142, 'status' => 'closed', 'desc' => 'Ra mắt 2 trạm thu gom pin tập trung tại Sảnh A và Thư viện trường.'],
                ['title' => 'Hội thi Thiết kế Góc Thu gom Pin tái chế cho 12 chi đoàn', 'scope' => 'class', 'points' => 0, 'class_points' => 20, 'days_offset' => -118, 'status' => 'closed', 'desc' => '100% lớp học trang bị hộp thu gom pin có nắp đậy kín và nhãn phân loại.'],
                ['title' => 'Đợt bàn giao Pin lần 1 cho Công ty Môi trường Đô thị', 'scope' => 'individual', 'points' => 5, 'class_points' => 10, 'days_offset' => -96, 'status' => 'closed', 'desc' => 'Niêm phong và bàn giao 820 viên pin đầu tiên đi xử lý an toàn.'],
                ['title' => 'Ngày hội Đổi Pin lấy Sách & Sen đá Tháng 10', 'scope' => 'individual', 'points' => 10, 'class_points' => 20, 'days_offset' => -72, 'status' => 'closed', 'desc' => 'Sự kiện thu hút hơn 450 lượt học sinh tham gia quy đổi tại sân trường.'],
                ['title' => 'Chiến dịch cao điểm Chào mừng 20/11: Lớp học Xanh – Sạch – An toàn', 'scope' => 'individual', 'points' => 10, 'class_points' => 20, 'days_offset' => -40, 'status' => 'closed', 'desc' => 'Tuần lễ lập kỷ lục thu gom pin toàn trường chào mừng Ngày Nhà giáo Việt Nam.'],
                ['title' => 'Đợt bàn giao Pin lần 3 & Tham quan quy trình phân loại chất thải', 'scope' => 'individual', 'points' => 10, 'class_points' => 10, 'days_offset' => -24, 'status' => 'closed', 'desc' => 'CLB Môi trường cùng BCH Đoàn trường chứng kiến lễ bàn giao lô pin thứ 3.'],
                ['title' => 'Chuyên đề dưới cờ Tháng 12: An toàn Pin Lithium mùa cuối năm', 'scope' => 'individual', 'points' => 5, 'class_points' => 10, 'days_offset' => -10, 'status' => 'closed', 'desc' => 'Hướng dẫn cách xử lý pin dự phòng, pin điện thoại cũ bị phồng.'],
                ['title' => 'Ngày hội Tổng kết 5 tháng Học kỳ Xanh & Bàn giao Pin đợt 4', 'scope' => 'individual', 'points' => 10, 'class_points' => 20, 'days_offset' => 2, 'status' => 'active', 'desc' => 'Tổng kết thi đua Học kỳ I, trao danh hiệu Đại sứ Môi trường và bàn giao lô pin đợt 4.'],
                ['title' => 'Ra quân Chủ nhật Xanh: Thu gom pin cũ tại Khu dân cư quanh trường', 'scope' => 'individual', 'points' => 10, 'class_points' => 10, 'days_offset' => 4, 'status' => 'active', 'desc' => 'Phối hợp Đoàn phường đặt điểm tiếp nhận pin lưu động cuối tuần.'],
                ['title' => 'Thử thách Tuần 22: Hoàn thành 100% chỉ tiêu Góc Pin Xanh cuối kỳ', 'scope' => 'class', 'points' => 0, 'class_points' => 10, 'days_offset' => 5, 'status' => 'active', 'desc' => 'Các lớp tổng kiểm đếm hộp pin tại lớp và nộp về Trạm Sảnh A trước kỳ thi HK1.'],
            ];
            foreach ($activitiesSeed as $act) {
                GreenActivity::updateOrCreate(
                    ['title' => $act['title']],
                    [
                        'scope' => $act['scope'],
                        'points' => $act['points'],
                        'class_points' => $act['class_points'],
                        'activity_date' => $now->copy()->addDays($act['days_offset'])->toDateString(),
                        'description' => $act['desc'],
                        'status' => $act['status'],
                        'created_by' => $admin->id,
                    ]
                );
            }

            // Bộ đếm tích lũy cho 30 học sinh & 12 lớp qua 22 tuần
            $studentStats = [];
            foreach ($students as $st) {
                $studentStats[$st->id] = [
                    'battery_points' => 0,
                    'quiz_points' => 0,
                    'activity_points' => 0,
                    'spent_points' => 0,
                    'total_batteries' => 0,
                ];
            }
            $weeklyClassTotals = [];

            // 9. Sinh ~360 giao dịch thu gom pin xuyên suốt 22 tuần (5 tháng) bằng bulk insert tốc độ cao!
            $ptRows = [];
            $ctRows = [];
            $txCounter = 1;

            for ($weeksAgo = 21; $weeksAgo >= 0; $weeksAgo--) {
                $wDate = $now->copy()->subWeeks($weeksAgo);
                $wKey = $wDate->format('o-\WW');
                $weeklyClassTotals[$wKey] = array_fill_keys($classNames, 0);

                // Tạo nhịp điệu chân thực 5 tháng: khởi động vừa phải, cao điểm Khai giảng (w17), Ngày hội T10 (w10), 20/11 (w7), Về đích HK1 (w1-w0)
                $peakBoost = in_array($weeksAgo, [17, 10, 7, 6, 1, 0], true) ? 6 : 0;
                $txCountThisWeek = 13 + (int) floor((21 - $weeksAgo) / 3) + $peakBoost;

                for ($i = 0; $i < $txCountThisWeek; $i++) {
                    $stIdx = ($i % 6 === 0) ? 0 : (($weeksAgo * 5 + $i * 7) % count($students));
                    $st = $students[$stIdx];
                    $bat = $batteryModels[($weeksAgo + $i) % count($batteryModels)];

                    $qty = ($bat->point == 5)
                        ? (($i % 4) + 2)                       // Pin điện thoại: 2 - 5 viên
                        : (6 + (($i * 5 + $weeksAgo * 3) % 18)); // Pin tiểu / cúc áo: 6 - 23 viên

                    $pts = (int) round($bat->point) * $qty;
                    $confirmer = ($i % 2 === 0) ? $staff1 : $staff2;

                    if ($weeksAgo === 0 && $i >= $txCountThisWeek - 5) {
                        $txTime = $now->copy()->subMinutes(14 * ($txCountThisWeek - $i));
                    } elseif ($weeksAgo === 0) {
                        $txTime = $now->copy()->startOfWeek()->addHours(8 + ($i * 2) % 40);
                        if ($txTime->gt($now)) {
                            $txTime = $now->copy()->subHours(2 + ($i % 7));
                        }
                    } else {
                        $txTime = $wDate->copy()->startOfWeek()->addDays($i % 6)->addHours(8 + ($i % 9))->addMinutes(($i * 13) % 55);
                    }

                    $code = sprintf('PIN-%s-%04d', str_replace('-', '', $wKey), $txCounter++);
                    $stationName = ($i % 2 === 0) ? 'Trạm Sảnh A' : 'Trạm Thư viện';
                    $ts = $txTime->toDateTimeString();

                    $ptRows[] = [
                        'code' => $code,
                        'user_id' => $st->id,
                        'class_name' => $st->class_name,
                        'source_type' => 'battery',
                        'points' => $pts,
                        'battery_type' => $bat->name_battery,
                        'quantity' => $qty,
                        'class_points_awarded' => $pts,
                        'week_key' => $wKey,
                        'description' => "Nộp {$qty} {$bat->name_battery} tại {$stationName}",
                        'status' => 'confirmed',
                        'confirmed_by' => $confirmer->id,
                        'confirmed_at' => $ts,
                        'meta' => json_encode(['battery_id' => $bat->id]),
                        'created_at' => $ts,
                        'updated_at' => $ts,
                    ];

                    $ctRows[] = [
                        'code' => 'CLS-' . $code,
                        'school_class_id' => $classes[$st->class_name]->id,
                        'class_name' => $st->class_name,
                        'user_id' => $st->id,
                        'point_transaction_id' => null,
                        'source_type' => 'battery',
                        'points' => $pts,
                        'week_key' => $wKey,
                        'description' => "{$st->name} đóng góp {$qty} {$bat->name_battery}",
                        'status' => 'confirmed',
                        'confirmed_by' => $confirmer->id,
                        'confirmed_at' => $ts,
                        'created_at' => $ts,
                        'updated_at' => $ts,
                    ];

                    $studentStats[$st->id]['battery_points'] += $pts;
                    $studentStats[$st->id]['total_batteries'] += $qty;
                    $weeklyClassTotals[$wKey][$st->class_name] += $pts;
                }

                // Cộng điểm hoạt động tập thể lớp mỗi tuần
                foreach (['10/1' => 20, '11/1' => 20, '12/1' => 20, '10/2' => 10, '11/2' => 10, '12/2' => 10] as $cName => $bonus) {
                    if (($weeksAgo + crc32($cName)) % 2 === 0) {
                        $evTime = $wDate->copy()->startOfWeek()->addDays(4)->addHours(15);
                        if ($evTime->gt($now)) {
                            $evTime = $now->copy()->subHours(4);
                        }
                        $evTs = $evTime->toDateTimeString();
                        $ctRows[] = [
                            'code' => sprintf('CLSEV-%s-%s', str_replace('-', '', $wKey), str_replace('/', '', $cName)),
                            'school_class_id' => $classes[$cName]->id,
                            'class_name' => $cName,
                            'user_id' => null,
                            'point_transaction_id' => null,
                            'source_type' => $bonus === 20 ? 'event' : 'weekly_challenge',
                            'points' => $bonus,
                            'week_key' => $wKey,
                            'description' => $bonus === 20 ? "Chi đoàn {$cName} tham gia Ngày hội Thu gom Pin" : "Lớp {$cName} đạt chuẩn Góc Pin Xanh tuần",
                            'status' => 'confirmed',
                            'confirmed_by' => $admin->id,
                            'confirmed_at' => $evTs,
                            'created_at' => $evTs,
                            'updated_at' => $evTs,
                        ];
                        $weeklyClassTotals[$wKey][$cName] += $bonus;
                    }
                }
            }

            foreach (array_chunk($ptRows, 100) as $chunk) {
                PointTransaction::insert($chunk);
            }
            foreach (array_chunk($ctRows, 100) as $chunk) {
                ClassPointTransaction::insert($chunk);
            }

            // Hàng chờ xác nhận hôm nay + 1 mẫu từ chối pin rò rỉ
            $pendingSamples = [
                ['st' => $students[1],  'bat' => $batteryModels[0], 'qty' => 14, 'status' => 'pending',  'desc' => 'Chờ kiểm đếm tại Trạm Thư viện'],
                ['st' => $students[4],  'bat' => $batteryModels[3], 'qty' => 3,  'status' => 'pending',  'desc' => 'Pin điện thoại đã dán băng keo 2 cực, chờ xác nhận'],
                ['st' => $students[8],  'bat' => $batteryModels[1], 'qty' => 16, 'status' => 'pending',  'desc' => 'Gom từ CLB Tin học & Robotics, chờ xác nhận'],
                ['st' => $students[13], 'bat' => $batteryModels[2], 'qty' => 10, 'status' => 'pending',  'desc' => 'Pin cúc áo đồng hồ điện tử để trong hộp kín'],
                ['st' => $students[6],  'bat' => $batteryModels[0], 'qty' => 4,  'status' => 'rejected', 'desc' => 'Từ chối cộng điểm: 2 viên rò rỉ muối trắng, đã đưa vào thùng cách ly an toàn'],
            ];
            foreach ($pendingSamples as $idx => $ps) {
                $pPts = (int) round($ps['bat']->point) * $ps['qty'];
                PointTransaction::create([
                    'code' => sprintf('PIN-QUEUE-%02d', $idx + 1),
                    'user_id' => $ps['st']->id,
                    'class_name' => $ps['st']->class_name,
                    'source_type' => 'battery',
                    'points' => $pPts,
                    'battery_type' => $ps['bat']->name_battery,
                    'quantity' => $ps['qty'],
                    'class_points_awarded' => 0,
                    'week_key' => $weekKey,
                    'description' => $ps['desc'],
                    'status' => $ps['status'],
                    'confirmed_by' => $ps['status'] === 'rejected' ? $staff1->id : null,
                    'confirmed_at' => $ps['status'] === 'rejected' ? $now->copy()->subHours(3) : null,
                ]);
            }

            // 10. Sinh ~380 lượt thi GREEN QUIZ suốt 22 tuần bằng bulk insert siêu tốc!
            QuizAttempt::whereIn('quiz_week_id', collect($quizWeeksByOffset)->pluck('id'))->delete();
            $attemptRows = [];
            $quizTxRows = [];
            foreach ($quizWeeksByOffset as $weeksAgo => $qWeek) {
                $participantCount = $weeksAgo === 0 ? 12 : 18;
                $qOrderJson = json_encode($qWeek->question_ids);
                for ($sIdx = 0; $sIdx < $participantCount; $sIdx++) {
                    if ($weeksAgo === 0 && $sIdx === 0) {
                        continue; // Giữ lượt thi tuần hiện tại cho tài khoản demo học sinh
                    }
                    $st = $students[$sIdx];
                    $correct = 6 + (($sIdx + $weeksAgo) % 5);
                    $score = $correct * 2;
                    $subTime = $qWeek->opens_at->copy()->addDays($sIdx % 5)->addHours(9 + ($sIdx % 10));
                    if ($subTime->gt($now)) {
                        $subTime = $now->copy()->subMinutes(20 + $sIdx * 6);
                    }
                    $subTs = $subTime->toDateTimeString();
                    $startTs = $subTime->copy()->subMinutes(4)->toDateTimeString();

                    $attemptRows[] = [
                        'quiz_week_id' => $qWeek->id,
                        'user_id' => $st->id,
                        'question_order' => $qOrderJson,
                        'option_orders' => '{}',
                        'answers' => '{}',
                        'correct_count' => $correct,
                        'total_questions' => 10,
                        'score' => $score,
                        'status' => 'submitted',
                        'started_at' => $startTs,
                        'submitted_at' => $subTs,
                        'created_at' => $subTs,
                        'updated_at' => $subTs,
                    ];

                    $quizTxRows[] = [
                        'code' => sprintf('QIZ-W%02d-U%02d', $weeksAgo, $st->id),
                        'user_id' => $st->id,
                        'class_name' => $st->class_name,
                        'source_type' => 'quiz',
                        'points' => $score,
                        'battery_type' => null,
                        'quantity' => 0,
                        'class_points_awarded' => 0,
                        'week_key' => $qWeek->week_key,
                        'description' => "GREEN QUIZ: {$qWeek->title} ({$correct}/10 câu đúng)",
                        'status' => 'confirmed',
                        'confirmed_by' => null,
                        'confirmed_at' => $subTs,
                        'meta' => null,
                        'created_at' => $subTs,
                        'updated_at' => $subTs,
                    ];

                    $studentStats[$st->id]['quiz_points'] += $score;
                }
            }
            foreach (array_chunk($attemptRows, 100) as $chunk) {
                QuizAttempt::insert($chunk);
            }
            foreach (array_chunk($quizTxRows, 100) as $chunk) {
                PointTransaction::insert($chunk);
            }

            // 11. Cộng điểm hoạt động môi trường cá nhân suốt 5 tháng (2 đợt cho học sinh tích cực)
            $actTxRows = [];
            for ($sIdx = 0; $sIdx < 24; $sIdx++) {
                $st = $students[$sIdx];
                foreach ([95 => 'Lễ ra quân & Ngày hội Thu gom Pin đợt 1', 38 => 'Chiến dịch cao điểm Chào mừng 20/11'] as $daysAgo => $actName) {
                    if ($daysAgo === 38 && $sIdx > 16) {
                        continue;
                    }
                    $actPts = 10;
                    $actTime = $now->copy()->subDays($daysAgo - ($sIdx % 5));
                    $actTs = $actTime->toDateTimeString();
                    $actTxRows[] = [
                        'code' => sprintf('ACT-5M-D%d-U%02d', $daysAgo, $st->id),
                        'user_id' => $st->id,
                        'class_name' => $st->class_name,
                        'source_type' => 'activity',
                        'points' => $actPts,
                        'battery_type' => null,
                        'quantity' => 0,
                        'class_points_awarded' => 0,
                        'week_key' => $actTime->format('o-\WW'),
                        'description' => "Hoạt động môi trường: {$actName}",
                        'status' => 'confirmed',
                        'confirmed_by' => $admin->id,
                        'confirmed_at' => $actTs,
                        'meta' => null,
                        'created_at' => $actTs,
                        'updated_at' => $actTs,
                    ];
                    $studentStats[$st->id]['activity_points'] += $actPts;
                }
            }
            PointTransaction::insert($actTxRows);

            // 12. Lịch sử 26 yêu cầu đổi đặc quyền GREEN REWARDS xuyên suốt 5 tháng
            $redemptionSeeds = [
                ['st' => 0,  'rw' => 0, 'status' => 'delivered', 'days' => -125, 'note' => 'Mượn thêm sách Khoa học tự nhiên tháng 8'],
                ['st' => 0,  'rw' => 2, 'status' => 'delivered', 'days' => -90,  'note' => 'Nhận Giấy chứng nhận Chiến binh xanh đợt 1'],
                ['st' => 0,  'rw' => 5, 'status' => 'delivered', 'days' => -42,  'note' => 'Tham gia trà chiều giao lưu BCH Đoàn dịp 20/11'],
                ['st' => 0,  'rw' => 7, 'status' => 'delivered', 'days' => -18,  'note' => 'Tham gia chuyến tham quan nhà máy tái chế tháng 12'],
                ['st' => 0,  'rw' => 3, 'status' => 'pending',   'days' => -1,   'note' => 'Đăng ký sinh hoạt CLB Môi trường cuối học kỳ I'],
                ['st' => 1,  'rw' => 1, 'status' => 'delivered', 'days' => -110, 'note' => 'Ưu tiên chọn sách mới đầu năm học'],
                ['st' => 1,  'rw' => 2, 'status' => 'delivered', 'days' => -55,  'note' => 'Nhận chứng nhận Chiến binh xanh tháng 11'],
                ['st' => 2,  'rw' => 0, 'status' => 'delivered', 'days' => -102, 'note' => 'Mượn thêm sách tham khảo Vật lý'],
                ['st' => 2,  'rw' => 3, 'status' => 'delivered', 'days' => -34,  'note' => 'Tham gia buổi làm hộp pin tái chế'],
                ['st' => 3,  'rw' => 2, 'status' => 'delivered', 'days' => -98,  'note' => 'Đạt mốc Chiến binh xanh khối 11'],
                ['st' => 3,  'rw' => 6, 'status' => 'delivered', 'days' => -48,  'note' => 'Ăn trưa cùng Bí thư Đoàn trường chia sẻ dự án lớp 11/1'],
                ['st' => 3,  'rw' => 4, 'status' => 'approved',  'days' => -3,   'note' => 'Đề xuất mở rộng trạm thu gom sang khu nội trú'],
                ['st' => 4,  'rw' => 0, 'status' => 'delivered', 'days' => -88,  'note' => 'Mượn thêm sách ôn thi THPT'],
                ['st' => 4,  'rw' => 2, 'status' => 'delivered', 'days' => -30,  'note' => 'Chứng nhận Chiến binh xanh khối 12'],
                ['st' => 5,  'rw' => 1, 'status' => 'pending',   'days' => 0,    'note' => 'Xin ưu tiên chọn sách tuần ôn tập cuối kỳ'],
                ['st' => 6,  'rw' => 0, 'status' => 'delivered', 'days' => -75,  'note' => 'Mượn thêm truyện lịch sử Việt Nam'],
                ['st' => 7,  'rw' => 2, 'status' => 'pending',   'days' => 0,    'note' => 'Đề nghị cấp Giấy chứng nhận Chiến binh xanh HK1'],
                ['st' => 8,  'rw' => 3, 'status' => 'delivered', 'days' => -64,  'note' => 'Tham gia workshop CLB Môi trường đợt 2'],
                ['st' => 8,  'rw' => 5, 'status' => 'approved',  'days' => -2,   'note' => 'Giao lưu BCH Đoàn trường tuần tổng kết'],
                ['st' => 9,  'rw' => 0, 'status' => 'approved',  'days' => -1,   'note' => 'Đã duyệt, mời em ghé Thư viện nhận phiếu'],
                ['st' => 10, 'rw' => 1, 'status' => 'delivered', 'days' => -50,  'note' => 'Chọn sách mới kệ Kỹ năng sống'],
                ['st' => 12, 'rw' => 4, 'status' => 'pending',   'days' => 0,    'note' => 'Đề xuất đặt thêm hộp thu gom pin tại căn-tin'],
                ['st' => 13, 'rw' => 2, 'status' => 'delivered', 'days' => -27,  'note' => 'Nhận giấy chứng nhận đợt tháng 12'],
                ['st' => 14, 'rw' => 0, 'status' => 'delivered', 'days' => -20,  'note' => 'Mượn thêm sách Toán nâng cao'],
                ['st' => 16, 'rw' => 1, 'status' => 'rejected',  'days' => -15,  'note' => 'Trùng lịch kiểm kê kho sách, mời em đăng ký lại tuần sau'],
                ['st' => 18, 'rw' => 3, 'status' => 'pending',   'days' => 0,    'note' => 'Đăng ký buổi sinh hoạt tổng kết CLB Môi trường'],
            ];

            foreach ($redemptionSeeds as $idx => $rs) {
                $st = $students[$rs['st']];
                $rw = $rewardModels[$rs['rw']];
                $cost = $rw->points_required;
                $rTime = $now->copy()->addDays($rs['days'])->subHours(2 + ($idx % 5));
                $avail = $studentStats[$st->id]['battery_points'] + $studentStats[$st->id]['quiz_points'] + $studentStats[$st->id]['activity_points'] - $studentStats[$st->id]['spent_points'];

                if (in_array($rs['status'], ['approved', 'delivered'], true) && $avail < $cost) {
                    continue;
                }

                $rdCode = sprintf('RWD-5M-%03d', $idx + 1);
                $rd = RewardRedemption::create([
                    'code' => $rdCode,
                    'user_id' => $st->id,
                    'reward_id' => $rw->id,
                    'points_cost' => $cost,
                    'status' => $rs['status'],
                    'note' => $rs['note'],
                    'admin_note' => match ($rs['status']) {
                        'delivered' => 'Đã trao đặc quyền đầy đủ cho học sinh',
                        'approved'  => 'Đoàn trường đã phê duyệt – mời em liên hệ nhận đặc quyền',
                        'rejected'  => 'Tạm hoãn do lịch kiểm kê thư viện (không trừ điểm GP)',
                        default     => null,
                    },
                    'reviewed_by' => $rs['status'] !== 'pending' ? $admin->id : null,
                    'reviewed_at' => $rs['status'] !== 'pending' ? $rTime->copy()->addHours(2) : null,
                    'delivered_by' => $rs['status'] === 'delivered' ? $admin->id : null,
                    'delivered_at' => $rs['status'] === 'delivered' ? $rTime->copy()->addDays(1) : null,
                    'created_at' => $rTime,
                    'updated_at' => $rTime,
                ]);

                if (in_array($rs['status'], ['approved', 'delivered'], true)) {
                    PointTransaction::create([
                        'code' => 'EXC-' . $rdCode,
                        'user_id' => $st->id,
                        'class_name' => $st->class_name,
                        'source_type' => 'reward',
                        'points' => -$cost,
                        'week_key' => $rTime->format('o-\WW'),
                        'description' => "Đổi đặc quyền: {$rw->name} ({$rdCode})",
                        'status' => 'confirmed',
                        'confirmed_by' => $admin->id,
                        'confirmed_at' => $rTime->copy()->addHours(2),
                        'meta' => ['redemption_id' => $rd->id],
                        'created_at' => $rTime->copy()->addHours(2),
                        'updated_at' => $rTime->copy()->addHours(2),
                    ]);
                    $studentStats[$st->id]['spent_points'] += $cost;
                }
            }

            // 13. Đồng bộ chính xác công thức GP = P + Q + A - R cho toàn bộ 30 học sinh
            foreach ($students as $st) {
                $s = $studentStats[$st->id];
                $balance = max(0, $s['battery_points'] + $s['quiz_points'] + $s['activity_points'] - $s['spent_points']);
                $st->update([
                    'point' => $balance,
                    'battery_points' => $s['battery_points'],
                    'quiz_points' => $s['quiz_points'],
                    'activity_points' => $s['activity_points'],
                    'spent_points' => $s['spent_points'],
                    'total_batteries' => $s['total_batteries'],
                ]);
            }

            // 14. Lưu sổ khóa thi đua 21 tuần đã qua (252 bản ghi) bằng bulk insert siêu tốc!
            $pastWeekKeys = array_values(array_diff(array_keys($weeklyClassTotals), [$weekKey]));
            WeeklyClassSummary::whereIn('week_key', $pastWeekKeys)->delete();
            $summaryRows = [];
            $approvedTs = $now->copy()->subDays(2)->toDateTimeString();

            foreach ($weeklyClassTotals as $wKey => $totalsByClass) {
                if ($wKey === $weekKey) {
                    foreach ($totalsByClass as $cName => $pts) {
                        $classes[$cName]->update(['current_week_points' => max($pts, 45 + (crc32($cName) % 195))]);
                    }
                } else {
                    foreach ($totalsByClass as $cName => $pts) {
                        $boostedPts = max($pts, 40 + ((crc32($wKey . $cName)) % 185));
                        $summaryRows[] = [
                            'school_class_id' => $classes[$cName]->id,
                            'class_name' => $cName,
                            'week_key' => $wKey,
                            'total_points' => $boostedPts,
                            'emulation_score' => SchoolClass::emulationScoreFor($boostedPts),
                            'status' => 'approved',
                            'approved_by' => $admin->id,
                            'approved_at' => $approvedTs,
                            'created_at' => $approvedTs,
                            'updated_at' => $approvedTs,
                        ];
                    }
                }
            }
            foreach (array_chunk($summaryRows, 100) as $chunk) {
                WeeklyClassSummary::insert($chunk);
            }

            // 15. Nhật ký Cộng đồng (Blog) xuyên suốt 5 tháng Học kỳ Xanh
            $blogPosts = [
                ['user' => $admin,       'days' => -140, 'html' => '<h4>🚀 Chính thức ra mắt hệ thống GREEN POINT năm học 2026–2027!</h4><p>BCH Đoàn trường chính thức vận hành hai trạm thu gom pin cũ tại Sảnh A và Thư viện. Mỗi viên pin nộp đúng quy định vừa tích điểm đổi đặc quyền cá nhân, vừa đóng góp trực tiếp vào bảng thi đua Green Class hằng tuần của 12 tập thể lớp!</p>'],
                ['user' => $students[0], 'days' => -118, 'html' => '<h4>🌱 Tháng đầu tiên làm quen với Hộp gom pin mini tại nhà</h4><p>Mình đặt một chiếc hộp nhựa khô ráo ngay kệ tivi ở nhà. Không ngờ chỉ trong tháng 9 cả gia đình và cô chú hàng xóm đã góp được hơn 35 viên pin điều khiển, đồng hồ treo tường và chuột không dây!</p>'],
                ['user' => $admin,       'days' => -95,  'html' => '<h4>📦 Biên bản bàn giao Pin đợt 1: 820 viên pin rời trường an toàn!</h4><p>Sau gần 2 tháng đầu tiên, Đoàn trường đã phối hợp đơn vị xử lý chất thải nguy hại niêm phong thùng chứa đợt 1 gồm 820 viên pin các loại. Cảm ơn tinh thần xanh tuyệt vời của các chi đoàn!</p>'],
                ['user' => $students[3], 'days' => -70,  'html' => '<h4>⚡ Kinh nghiệm phân loại Pin điện thoại & Pin cúc áo không bị từ chối</h4><p>Các bạn nhớ dán băng keo trong vào hai cực tiếp xúc của pin điện thoại hoặc pin 9V trước khi mang tới trạm nhé. Vừa an toàn chống chập cháy, vừa được thầy Hùng xác nhận cộng +5 GP/viên cực nhanh!</p>'],
                ['user' => $students[1], 'days' => -48,  'html' => '<h4>🎉 Kỷ lục chiến dịch 20/11: Cả trường thu hồi hơn 600 viên pin chỉ trong 2 tuần!</h4><p>Không khí thi đua giữa 10/1, 11/1 và 12/1 tuần lễ Nhà giáo Việt Nam thực sự bùng nổ. Nhiều lớp cán mốc trên 200 điểm Green Class để giành trọn +2,0 điểm thi đua tuần!</p>'],
                ['user' => $students[3], 'days' => -32,  'html' => '<h4>🍽️ Trải nghiệm bữa trưa đáng nhớ cùng Bí thư Đoàn trường (100 GP)</h4><p>Sau 3 tháng kiên trì thu gom pin và không bỏ lỡ kỳ GREEN QUIZ nào, mình đã đổi đặc quyền 100 GP và đề xuất ý tưởng đặt trạm thu gom lưu động ở khu dân cư. Đúng nghĩa "Tích pin xanh – Nhận đặc quyền thật"!</p>'],
                ['user' => $students[0], 'days' => -16,  'html' => '<h4>🚌 Chuyến đi thực tế nhà máy tái chế (Đặc quyền 150 GP)</h4><p>Được tận mắt xem quy trình tách vỏ kẽm, thu hồi mangan và xử lý hóa chất khép kín mới thấy mỗi viên pin chúng mình gom ở trường có ý nghĩa lớn thế nào đối với nguồn nước sạch!</p>'],
                ['user' => $students[8], 'days' => -2,   'html' => '<h4>🏆 Tuần 22 – Chặng nước rút tổng kết 5 tháng Học kỳ Xanh!</h4><p>Đã tròn 5 tháng GREEN POINT trở thành thói quen mỗi sáng đầu tuần của tụi mình. Chúc cả 12 lớp tuần cuối kỳ đều bứt phá ngoạn mục trên bảng vàng Green Class nhé!</p>'],
            ];
            foreach ($blogPosts as $bp) {
                $bTime = $now->copy()->addDays($bp['days']);
                Blog::firstOrCreate(
                    ['content' => $bp['html']],
                    [
                        'idUser' => $bp['user']->id,
                        'created_at' => $bTime,
                        'updated_at' => $bTime,
                    ]
                );
            }

            // 16. Nhật ký Audit Log xuyên suốt 5 tháng & đánh dấu hoàn tất v3
            $auditEntries = [
                ['actor' => $admin,  'action' => 'campaign_launched',            'days' => -145, 'note' => 'Khởi chạy hệ thống GREEN POINT Học kỳ I toàn trường (12 lớp)'],
                ['actor' => $admin,  'action' => 'waste_handover_batch_1',       'days' => -96,  'note' => 'Bàn giao đợt 1 (820 viên pin) cho đơn vị xử lý chất thải nguy hại'],
                ['actor' => $staff1, 'action' => 'battery_collection_confirmed', 'days' => -68,  'note' => 'Xác nhận lô thu gom Ngày hội Đổi Pin tháng 10 tại Trạm Sảnh A'],
                ['actor' => $admin,  'action' => 'waste_handover_batch_2',       'days' => -55,  'note' => 'Bàn giao đợt 2 (1.150 viên pin) có biên bản xác nhận của Đoàn trường'],
                ['actor' => $admin,  'action' => 'week_locked',                  'days' => -40,  'note' => 'Khóa sổ tuần cao điểm 20/11 – 6 lớp đạt mốc cộng điểm thi đua'],
                ['actor' => $admin,  'action' => 'waste_handover_batch_3',       'days' => -24,  'note' => 'Bàn giao đợt 3 (1.280 viên pin) cho đơn vị xử lý chuyên dụng'],
                ['actor' => $staff2, 'action' => 'battery_collection_rejected',  'days' => -9,   'note' => 'Từ chối cộng điểm 2 viên pin rò rỉ vỏ, chuyển thùng cách ly an toàn'],
                ['actor' => $admin,  'action' => 'reward_approved',              'days' => -3,   'note' => 'Phê duyệt danh sách đổi đặc quyền tổng kết tháng thứ 5'],
                ['actor' => $admin,  'action' => 'week_locked',                  'days' => -2,   'note' => 'Khóa sổ thi đua Green Class tuần 21 & mở tuần 22'],
                ['actor' => $admin,  'action' => 'seed_5months_v3',              'days' => 0,    'note' => 'Đồng bộ dữ liệu vận hành 5 tháng (22 tuần Học kỳ Xanh) hệ thống GREEN POINT'],
            ];
            foreach ($auditEntries as $ae) {
                $aTime = $now->copy()->addDays($ae['days']);
                AuditLog::create([
                    'actor_id' => $ae['actor']->id,
                    'actor_name' => $ae['actor']->name,
                    'action' => $ae['action'],
                    'target_type' => 'System',
                    'target_id' => 1,
                    'ip_address' => '10.10.1.' . rand(10, 99),
                    'note' => $ae['note'],
                    'created_at' => $aTime,
                    'updated_at' => $aTime,
                ]);
            }
        });
    }
}
