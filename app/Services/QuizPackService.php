<?php

namespace App\Services;

use App\Models\QuizQuestion;
use App\Models\QuizWeek;

class QuizPackService
{
    /**
     * Đảm bảo ngân hàng có tối thiểu 35 câu hỏi đa chủ đề và 30 bộ đề tuần (idempotent, cực nhanh).
     */
    public static function ensureThirtyQuizSets(): array
    {
        $questionsCreated = self::ensureQuestions();
        $weeksCreated = self::ensureWeeks();

        return [
            'questions_created' => $questionsCreated,
            'weeks_created' => $weeksCreated,
            'total_questions' => QuizQuestion::count(),
            'total_weeks' => QuizWeek::count(),
        ];
    }

    public static function ensureQuestions(): int
    {
        $bank = [
            // Kiến thức về pin (8 câu)
            ['topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'easy', 'question_text' => 'Pin tiểu thông dụng dùng trong điều khiển tivi thường là loại nào?', 'options' => ['A' => 'Pin AAA / AA', 'B' => 'Pin ô tô 12V', 'C' => 'Pin mặt trời', 'D' => 'Pin nhiên liệu'], 'correct_option' => 'A', 'explanation' => 'Điều khiển từ xa, đồng hồ treo tường thường dùng pin AA hoặc AAA điện áp 1.5V.'],
            ['topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Kim loại nặng nào thường có trong pin cũ và gây hại nghiêm trọng cho sức khỏe?', 'options' => ['A' => 'Canxi và Magie', 'B' => 'Chì, Thủy ngân, Cadimi', 'C' => 'Sắt và Nhôm tinh khiết', 'D' => 'Natri và Kali'], 'correct_option' => 'B', 'explanation' => 'Pin cũ chứa chì (Pb), thủy ngân (Hg), cadimi (Cd) có thể tích tụ sinh học và gây bệnh.'],
            ['topic' => 'pin', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Pin cúc áo tuy nhỏ nhưng vẫn cần được thu gom riêng như pin AA?', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'A', 'explanation' => 'Pin cúc áo có thể chứa thủy ngân hoặc lithium, cực kỳ nguy hiểm nếu thải lẫn vào rác sinh hoạt.'],
            ['topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Pin điện thoại thông minh hiện đại chủ yếu thuộc công nghệ nào?', 'options' => ['A' => 'Pin kẽm-carbon', 'B' => 'Pin Lithium-ion (Li-ion)', 'C' => 'Pin kiềm dùng một lần', 'D' => 'Pin chì-axit'], 'correct_option' => 'B', 'explanation' => 'Pin Lithium-ion có mật độ năng lượng cao, sạc lại được nhiều lần.'],
            ['topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'easy', 'question_text' => 'Trên thân pin ghi ký hiệu "1.5V" cho biết thông số gì?', 'options' => ['A' => 'Khối lượng viên pin', 'B' => 'Hiệu điện thế danh định của pin', 'C' => 'Ngày sản xuất', 'D' => 'Kích thước đường kính'], 'correct_option' => 'B', 'explanation' => 'Ký hiệu 1.5V là hiệu điện thế (điện áp) tiêu chuẩn của pin AA/AAA.'],
            ['topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'hard', 'question_text' => 'Sự khác biệt lớn nhất giữa pin kiềm (Alkaline) và pin sạc (NiMH) là gì?', 'options' => ['A' => 'Pin kiềm sạc lại được 1000 lần', 'B' => 'Pin NiMH có thể sạc lại nhiều lần để tái sử dụng', 'C' => 'Pin sạc không chứa hóa chất', 'D' => 'Pin kiềm chỉ dùng cho ô tô'], 'correct_option' => 'B', 'explanation' => 'Pin sạc NiMH dùng được hàng trăm chu kỳ sạc, giúp giảm mạnh lượng pin thải.'],
            ['topic' => 'pin', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Pin còn gọi là chất thải nguy hại vì chứa hóa chất ăn mòn và kim loại nặng.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'A', 'explanation' => 'Pin đã qua sử dụng thuộc nhóm chất thải nguy hại cần thu gom và xử lý riêng.'],
            ['topic' => 'pin', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Pin 9V hình chữ nhật thường được sử dụng trong thiết bị nào?', 'options' => ['A' => 'Micro không dây, đồ chơi hoặc đầu báo khói', 'B' => 'Bóng đèn sợi đốt gia đình', 'C' => 'Quạt trần', 'D' => 'Tủ lạnh'], 'correct_option' => 'A', 'explanation' => 'Pin 9V có hai cực đặt cạnh nhau ở cùng một đầu, thường dùng cho micro hoặc cảm biến.'],

            // An toàn pin (7 câu)
            ['topic' => 'an_toan', 'question_type' => 'situation', 'difficulty' => 'easy', 'question_text' => 'Tình huống: Nếu phát hiện viên pin bị rò rỉ chất lỏng trắng, em nên làm gì đầu tiên?', 'options' => ['A' => 'Dùng tay không lau sạch', 'B' => 'Không chạm trực tiếp, đeo găng tay cho vào túi kín và báo người lớn', 'C' => 'Ngâm pin vào nước sạch', 'D' => 'Mở vỏ pin kiểm tra'], 'correct_option' => 'B', 'explanation' => 'Chất rò rỉ gây kích ứng da và mắt; cần bọc kín và báo người phụ trách.'],
            ['topic' => 'an_toan', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Hành vi nào sau đây là SAI khi bảo quản pin đã qua sử dụng?', 'options' => ['A' => 'Đựng pin trong hộp nhựa khô ráo có nắp', 'B' => 'Dán băng dính cách điện hai cực pin lithium', 'C' => 'Đặt pin cũ gần bếp gas hoặc nơi nắng nóng', 'D' => 'Để xa tầm tay trẻ em'], 'correct_option' => 'C', 'explanation' => 'Nhiệt độ cao làm pin cũ dễ phồng, rò rỉ hoặc cháy nổ.'],
            ['topic' => 'an_toan', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Học sinh nên tự tháo vỏ pin để phân loại kim loại trước khi nộp.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'B', 'explanation' => 'Tuyệt đối KHÔNG tự tháo, mở, cắt hoặc thử nghiệm pin.'],
            ['topic' => 'an_toan', 'question_type' => 'situation', 'difficulty' => 'medium', 'question_text' => 'Khi cất trữ nhiều pin cũ trước ngày nộp, cách nào giúp hạn chế chập điện?', 'options' => ['A' => 'Đổ chung với chìa khóa kim loại', 'B' => 'Dán băng keo che cực pin điện thoại/pin 9V và để nơi khô ráo', 'C' => 'Bọc bằng giấy bạc nhôm', 'D' => 'Phơi ngoài mưa nắng'], 'correct_option' => 'B', 'explanation' => 'Dán băng keo cách điện ngăn đoản mạch giữa các cực pin.'],
            ['topic' => 'an_toan', 'question_type' => 'situation', 'difficulty' => 'medium', 'question_text' => 'Pin điện thoại cũ bị phồng to như chiếc gối nhỏ, em phải xử lý thế nào?', 'options' => ['A' => 'Dùng kim chọc cho xẹp bớt khí', 'B' => 'Không ép hoặc chọc thủng, để nơi mát tránh cháy và báo người lớn', 'C' => 'Cắm sạc tiếp xem còn dùng được không', 'D' => 'Vứt vào thùng rác giấy'], 'correct_option' => 'B', 'explanation' => 'Pin phồng chứa khí dễ cháy bên trong, chọc thủng có thể gây bốc cháy tức thì.'],
            ['topic' => 'an_toan', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Loại hộp nào phù hợp nhất để làm góc gom pin mini tại lớp học?', 'options' => ['A' => 'Hộp nhựa khô có nắp đậy và nhãn cảnh báo rõ ràng', 'B' => 'Túi nilon rách để dưới sàn ẩm', 'C' => 'Hộp kim loại không cách điện', 'D' => 'Để trần trong hộc bàn'], 'correct_option' => 'A', 'explanation' => 'Hộp nhựa khô ráo có nắp đậy an toàn, không dẫn điện và tránh rơi vãi.'],
            ['topic' => 'an_toan', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Không bao giờ được lắp chung pin mới và pin đã gần hết điện vào cùng một thiết bị.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'A', 'explanation' => 'Trộn pin mới và cũ dễ gây quá tải, làm pin cũ rò rỉ hóa chất nhanh hơn.'],

            // Thu gom pin (7 câu)
            ['topic' => 'thu_gom', 'question_type' => 'mcq', 'difficulty' => 'easy', 'question_text' => 'Tại trường học triển khai GREEN POINT, pin cũ được cộng điểm khi nào?', 'options' => ['A' => 'Ngay khi tự khai báo trên web', 'B' => 'Khi nhân viên điểm thu gom kiểm tra và xác nhận hợp lệ', 'C' => 'Khi bỏ vào thùng rác lớp', 'D' => 'Khi gửi ảnh qua tin nhắn'], 'correct_option' => 'B', 'explanation' => 'Chỉ pin được nhân viên tiếp nhận xác nhận mới được cộng điểm.'],
            ['topic' => 'thu_gom', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Loại pin nào KHÔNG đủ điều kiện tiếp nhận tính điểm tại trạm GREEN POINT?', 'options' => ['A' => 'Pin tiểu AA nguyên vẹn', 'B' => 'Pin tiểu AAA hết điện', 'C' => 'Pin đã tháo rời hoặc rò rỉ nặng mất an toàn', 'D' => 'Pin cúc áo nguyên vỏ'], 'correct_option' => 'C', 'explanation' => 'Pin tháo rời, rò rỉ nặng không được tính điểm để đảm bảo an toàn.'],
            ['topic' => 'thu_gom', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Học sinh đóng góp đồng thời cho điểm cá nhân và điểm thi đua lớp bằng hành động nào?', 'options' => ['A' => 'Mua điểm lớp bằng điểm cá nhân', 'B' => 'Mang pin cũ hợp lệ đến điểm thu gom để xác nhận', 'C' => 'Chơi lại GREEN QUIZ nhiều lần', 'D' => 'Mượn tài khoản bạn khác'], 'correct_option' => 'B', 'explanation' => 'Giao dịch thu gom pin hợp lệ được ghi nhận đồng thời vào Green Point và Green Class.'],
            ['topic' => 'thu_gom', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Pin đã qua sử dụng phải gom riêng với rác hữu cơ và rác sinh hoạt.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'A', 'explanation' => 'Pin là rác thải nguy hại cần thu gom riêng để xử lý chuyên dụng.'],
            ['topic' => 'thu_gom', 'question_type' => 'mcq', 'difficulty' => 'easy', 'question_text' => 'Theo bảng điểm khởi tạo GREEN POINT, 1 viên pin điện thoại được cộng bao nhiêu điểm?', 'options' => ['A' => '1 điểm', 'B' => '2 điểm', 'C' => '5 điểm', 'D' => '10 điểm'], 'correct_option' => 'C', 'explanation' => 'Pin tiểu AA/AAA/cúc áo được 2 điểm/viên, pin điện thoại được 5 điểm/viên.'],
            ['topic' => 'thu_gom', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Vì sao mỗi giao dịch thu gom pin đều có một mã giao dịch duy nhất?', 'options' => ['A' => 'Để trang trí cho đẹp', 'B' => 'Để chống nhập trùng và dễ truy xuất khi kiểm tra gian lận', 'C' => 'Để đổi thành tiền mặt', 'D' => 'Không có tác dụng gì'], 'correct_option' => 'B', 'explanation' => 'Mã giao dịch duy nhất đảm bảo tính minh bạch và chống gian lận.'],
            ['topic' => 'thu_gom', 'question_type' => 'situation', 'difficulty' => 'easy', 'question_text' => 'Nếu phát hiện giao dịch thu gom pin bị nhập sai số lượng, hệ thống sẽ xử lý ra sao?', 'options' => ['A' => 'Bỏ qua luôn', 'B' => 'Quản trị viên kiểm tra nhật ký và thu hồi/điều chỉnh ở cả hai hệ thống điểm', 'C' => 'Chỉ sửa điểm cá nhân', 'D' => 'Xóa tài khoản học sinh'], 'correct_option' => 'B', 'explanation' => 'Giao dịch sai hoặc gian lận bị thu hồi điểm ở cả Green Point và Green Class.'],

            // Môi trường (7 câu)
            ['topic' => 'moi_truong', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Nếu pin cũ bị chôn lấp chung với rác sinh hoạt, hậu quả lớn nhất là gì?', 'options' => ['A' => 'Giúp đất tơi xốp hơn', 'B' => 'Kim loại nặng ngấm vào đất và mạch nước ngầm gây ô nhiễm lâu dài', 'C' => 'Tự phân hủy sau 1 tuần', 'D' => 'Không gây ảnh hưởng'], 'correct_option' => 'B', 'explanation' => 'Hóa chất và kim loại nặng rò rỉ vào đất và nguồn nước ngầm rất khó khắc phục.'],
            ['topic' => 'moi_truong', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Hành động nào giúp giảm lượng pin thải ra môi trường mỗi năm?', 'options' => ['A' => 'Ưu tiên dùng pin sạc lại cho thiết bị dùng thường xuyên', 'B' => 'Vứt pin khi còn nửa điện', 'C' => 'Mua pin trôi nổi giá rẻ', 'D' => 'Tháo pin vứt ngay'], 'correct_option' => 'A', 'explanation' => 'Một viên pin sạc có thể thay thế hàng trăm viên pin dùng một lần.'],
            ['topic' => 'moi_truong', 'question_type' => 'mcq', 'difficulty' => 'hard', 'question_text' => 'Việc đốt pin cũ cùng rác thải sinh hoạt gây ra nguy cơ nào?', 'options' => ['A' => 'Làm sạch không khí', 'B' => 'Phát tán khói độc kim loại nặng và nguy cơ nổ cao', 'C' => 'Thu hồi vàng ngay lập tức', 'D' => 'Giảm hiệu ứng nhà kính'], 'correct_option' => 'B', 'explanation' => 'Đốt pin giải phóng hơi thủy ngân, chì, cadimi độc hại và rất dễ phát nổ.'],
            ['topic' => 'moi_truong', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Ô nhiễm kim loại nặng từ pin có thể đi vào chuỗi thức ăn của con người.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'A', 'explanation' => 'Cây trồng và thủy sản hấp thụ kim loại nặng rồi tích tụ trong chuỗi thức ăn.'],
            ['topic' => 'moi_truong', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Theo tài liệu truyền thông môi trường, 1 viên pin tiểu bỏ sai nơi có thể làm ô nhiễm khoảng bao nhiêu nước?', 'options' => ['A' => 'Khoảng 400 lít (0,4 m³) nước sạch', 'B' => '1 lít nước', 'C' => 'Không ô nhiễm nước', 'D' => 'Nửa cốc nước'], 'correct_option' => 'A', 'explanation' => 'Lượng kim loại nặng rất nhỏ trong pin vẫn đủ làm ô nhiễm nguồn nước ngầm đáng kể.'],
            ['topic' => 'moi_truong', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Khi không dùng thiết bị điện tử (như đồ chơi, điều khiển) trong thời gian dài, ta nên làm gì?', 'options' => ['A' => 'Tháo pin ra cất nơi khô ráo để tránh chảy nước', 'B' => 'Ngâm thiết bị vào nước', 'C' => 'Bỏ nguyên pin ngoài trời nắng', 'D' => 'Đập dập pin trước khi cất'], 'correct_option' => 'A', 'explanation' => 'Tháo pin giúp bảo vệ thiết bị và ngăn hiện tượng rò rỉ hóa chất theo thời gian.'],
            ['topic' => 'moi_truong', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Rác thải pin để ngoài đất mưa sẽ bị ăn mòn vỏ kim loại và rò rỉ hóa chất nhanh hơn.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'A', 'explanation' => 'Nước mưa thúc đẩy quá trình oxy hóa và cuốn kim loại nặng ngấm sâu vào đất.'],

            // Tái chế (6 câu)
            ['topic' => 'tai_che', 'question_type' => 'mcq', 'difficulty' => 'medium', 'question_text' => 'Ý nghĩa chính của "kinh tế tuần hoàn" đối với pin cũ là gì?', 'options' => ['A' => 'Dùng một lần rồi chôn sâu', 'B' => 'Thu hồi kẽm, mangan, niken, lithium để tái sản xuất', 'C' => 'Đổ rác ra đại dương', 'D' => 'Ngừng dùng thiết bị điện'], 'correct_option' => 'B', 'explanation' => 'Tái chế pin giúp thu hồi kim loại quý và giảm khai thác quặng mới.'],
            ['topic' => 'tai_che', 'question_type' => 'mcq', 'difficulty' => 'easy', 'question_text' => 'Đơn vị nào sẽ xử lý số lượng pin cũ mà nhà trường đã thu gom?', 'options' => ['A' => 'Đốt tại sân trường', 'B' => 'Đơn vị có chức năng thu gom và xử lý chất thải nguy hại', 'C' => 'Đổ xuống kênh rạch', 'D' => 'Phát lại cho học sinh'], 'correct_option' => 'B', 'explanation' => 'Nhà trường bàn giao pin cho đơn vị xử lý chất thải nguy hại được cấp phép.'],
            ['topic' => 'tai_che', 'question_type' => 'situation', 'difficulty' => 'medium', 'question_text' => 'Theo quy chế GREEN POINT, điểm tích lũy từ pin có đổi thành tiền mặt được không?', 'options' => ['A' => 'Có, 1 GP = 1.000đ', 'B' => 'Không quy đổi tiền mặt, chỉ đổi thành đặc quyền thực tế tại trường', 'C' => 'Đổi tiền mặt cuối học kỳ', 'D' => 'Bán điểm lớp lấy tiền'], 'correct_option' => 'B', 'explanation' => 'GREEN POINT không quy đổi tiền mặt mà đổi thành các đặc quyền giáo dục ý nghĩa.'],
            ['topic' => 'tai_che', 'question_type' => 'behavior', 'difficulty' => 'easy', 'question_text' => 'Khi hết pin ở nhà, cách làm nào thể hiện tinh thần "Chiến binh xanh"?', 'options' => ['A' => 'Vứt vào thùng rác bếp', 'B' => 'Gom vào hộp khô ráo, vận động gia đình cùng thu gom đem tới trường', 'C' => 'Ném ra bãi đất trống', 'D' => 'Cất nơi ẩm ướt'], 'correct_option' => 'B', 'explanation' => 'Phân loại tại nguồn và lan tỏa thói quen xanh tới gia đình là hành động bền vững nhất.'],
            ['topic' => 'tai_che', 'question_type' => 'mcq', 'difficulty' => 'hard', 'question_text' => 'Thành phần nào sau đây có thể được thu hồi và tái chế từ pin Lithium-ion cũ?', 'options' => ['A' => 'Lithium, Coban, Niken và Đồng', 'B' => 'Nhựa thực phẩm dùng một lần', 'C' => 'Gỗ tự nhiên', 'D' => 'Tinh bột ngô'], 'correct_option' => 'A', 'explanation' => 'Tái chế pin Li-ion giúp thu hồi các kim loại hiếm như Lithium, Coban, Niken.'],
            ['topic' => 'tai_che', 'question_type' => 'true_false', 'difficulty' => 'easy', 'question_text' => 'Đúng hay Sai: Điểm GREEN QUIZ được cộng vào điểm thi đua tập thể lớp Green Class.', 'options' => ['A' => 'Đúng', 'B' => 'Sai'], 'correct_option' => 'B', 'explanation' => 'Theo quy chế, điểm GREEN QUIZ chỉ cộng vào Green Point cá nhân, KHÔNG cộng vào điểm lớp Green Class.'],
        ];

        $existingTexts = QuizQuestion::pluck('question_text')->map(fn ($t) => mb_strtolower(trim($t)))->toArray();
        $created = 0;
        $rows = [];
        $now = now()->toDateTimeString();

        foreach ($bank as $q) {
            if (in_array(mb_strtolower(trim($q['question_text'])), $existingTexts, true)) {
                continue;
            }
            $rows[] = [
                'topic' => $q['topic'],
                'question_type' => $q['question_type'],
                'difficulty' => $q['difficulty'],
                'question_text' => $q['question_text'],
                'image_url' => null,
                'options' => json_encode($q['options']),
                'correct_option' => $q['correct_option'],
                'explanation' => $q['explanation'],
                'is_active' => true,
                'created_at' => $now,
                'updated_at' => $now,
            ];
            $created++;
        }

        if (!empty($rows)) {
            QuizQuestion::insert($rows);
        }

        return $created;
    }

    public static function ensureWeeks(): int
    {
        $allIds = QuizQuestion::where('is_active', true)->pluck('id')->toArray();
        if (empty($allIds)) {
            return 0;
        }

        $titles = [
            'Khởi động Trường học Xanh – Hiểu đúng về Pin',
            'Cấu tạo viên pin & Những kim loại ẩn giấu',
            'Tác hại của Thủy ngân, Chì và Cadimi',
            'Phân biệt Pin kiềm, Pin kẽm-carbon và Pin sạc',
            'Mỗi chi đoàn một Hộp thu gom pin an toàn',
            'Quy tắc Vàng bảo quản pin cũ tại gia đình',
            'Xử lý an toàn khi phát hiện pin phồng và rò rỉ',
            'Bảo vệ mạch nước ngầm & Đất đai quê hương',
            'Pin cúc áo nhỏ bé nhưng nguy cơ không hề nhỏ',
            'Pin Lithium-ion & Cách chống đoản mạch',
            'Chuỗi thức ăn & Sự tích tụ sinh học kim loại nặng',
            'Ngày hội Đổi Pin lấy Tri thức & Cây xanh',
            'Vì sao tuyệt đối không đốt hoặc chôn lấp pin cũ?',
            'Hành trình tái chế viên pin tại nhà máy chuyên dụng',
            'Ngàn viên pin xanh tri ân Thầy Cô 20/11',
            'Kinh tế tuần hoàn & Tiết kiệm tài nguyên khoáng sản',
            'Lan tỏa lối sống xanh ra khu dân cư quanh trường',
            'Thói quen sử dụng pin sạc thay thế pin dùng một lần',
            'Quy chế minh bạch & Trung thực GREEN POINT',
            'Đại sứ Môi trường học đường – Hành động nhỏ ý nghĩa lớn',
            'Phân loại rác thải nguy hại ngay tại nguồn',
            'Năng lượng sạch & Trường học không phát thải',
            'An toàn điện năng khi lưu trữ pin 9V & pin laptop',
            'Giảm thiểu rác thải điện tử trong thế hệ Gen Z',
            'Góc học tập xanh – Kiểm kê pin cũ định kỳ',
            'Bảo vệ đa dạng sinh học từ việc gom pin đúng cách',
            'Quy trình bàn giao pin cho đơn vị xử lý chuyên dụng',
            'Tái sử dụng sáng tạo hộp đựng pin từ chai nhựa cũ',
            'Tăng tốc về đích Thi đua Green Class toàn trường',
            'Thử thách Tổng kết 30 kỳ – Chiến binh Xanh toàn diện',
        ];

        $existingKeys = QuizWeek::pluck('week_key')->toArray();
        $created = 0;
        $rows = [];
        $now = now();

        // Tạo 30 bộ đề: 29 tuần trước (đã khóa) + tuần hiện tại (đang mở)
        foreach ($titles as $idx => $shortTitle) {
            $weeksAgo = 29 - $idx; // 29..0
            $wDate = $now->copy()->subWeeks($weeksAgo);
            $wKey = $wDate->format('o-\WW');
            if (in_array($wKey, $existingKeys, true)) {
                continue;
            }

            $shuffled = $allIds;
            shuffle($shuffled);
            $picked = array_slice($shuffled, 0, min(10, count($shuffled)));
            $weekNo = $idx + 1;

            $rows[] = [
                'week_key' => $wKey,
                'title' => "Bộ đề #{$weekNo}: {$shortTitle}",
                'description' => 'Bộ 10 câu hỏi trắc nghiệm kiến thức về pin, an toàn sử dụng, thu gom đúng cách và bảo vệ môi trường. Mỗi câu đúng +2 GP, tối đa 20 GP/tuần.',
                'question_count' => count($picked),
                'duration_minutes' => 6,
                'points_per_question' => 2,
                'question_ids' => json_encode($picked),
                'opens_at' => $wDate->copy()->startOfWeek()->toDateTimeString(),
                'closes_at' => $wDate->copy()->endOfWeek()->toDateTimeString(),
                'status' => $weeksAgo === 0 ? 'open' : 'locked',
                'created_at' => $wDate->copy()->startOfWeek()->toDateTimeString(),
                'updated_at' => $now->toDateTimeString(),
            ];
            $created++;
        }

        if (!empty($rows)) {
            QuizWeek::insert($rows);
        }

        return $created;
    }
}

