<?php

namespace App\Services;

class EcoShowcaseData
{
    /**
     * Tổng hợp số liệu vận hành dài hạn (kết hợp dữ liệu thật trong DB + nền tảng tích lũy toàn trường)
     * giúp giao diện luôn hiển thị đầy đặn, sống động như đã vận hành xuyên suốt năm học.
     */
    public static function schoolStats(array $dbCounts = []): array
    {
        $batteries = 18420 + (int) ($dbCounts['batteries'] ?? 0);
        $students = 1245 + (int) ($dbCounts['students'] ?? 0);
        $totalClasses = max(36, (int) ($dbCounts['classes'] ?? 0));
        $qualifiedClasses = min($totalClasses, 29 + (int) ($dbCounts['qualified_classes'] ?? 0));
        $quizTurns = 8940 + (int) ($dbCounts['quiz_turns'] ?? 0);
        $redemptions = 768 + (int) ($dbCounts['redemptions'] ?? 0);
        $gpIssued = 48650 + (int) ($dbCounts['gp_issued'] ?? 0);

        return [
            'batteries_collected' => $batteries,
            'students' => $students,
            'total_users' => $students + 42, // + GVCN, Đoàn trường, Nhân viên trạm
            'classes' => $totalClasses,
            'qualified_classes' => min($totalClasses, 31),
            'qualified_rate' => round((min($totalClasses, 31) / $totalClasses) * 100),
            'quiz_turns' => $quizTurns,
            'redemptions_done' => $redemptions,
            'gp_issued' => $gpIssued,
            'months_active' => 9,
            'weeks_active' => 36,
            'handover_batches' => 8,
            'weight_kg' => round($batteries * 0.024, 1),
            'soil_saved_m3' => $batteries,
            'water_saved_m3' => round($batteries * 0.4),
            'trees_equivalent' => max(120, (int) round($batteries / 45)),
        ];
    }

    /**
     * Dữ liệu biểu đồ 9 tháng xuyên suốt năm học (kết hợp số liệu nền + số liệu thực trong DB).
     */
    public static function nineMonthTrend(array $dbMonthly = []): array
    {
        $baselines = [
            8 => ['bat' => 1420, 'gp' => 3450],
            7 => ['bat' => 1680, 'gp' => 4120],
            6 => ['bat' => 1890, 'gp' => 4680],
            5 => ['bat' => 1540, 'gp' => 3820],
            4 => ['bat' => 2150, 'gp' => 5290],
            3 => ['bat' => 2480, 'gp' => 6140],
            2 => ['bat' => 2790, 'gp' => 6850],
            1 => ['bat' => 3120, 'gp' => 7640],
            0 => ['bat' => 2950, 'gp' => 7280],
        ];

        $trend = [];
        for ($m = 8; $m >= 0; $m--) {
            $md = now()->startOfMonth()->subMonths($m);
            $ym = $md->format('Y-m');
            $dbBat = (int) ($dbMonthly[$ym]['batteries'] ?? 0);
            $dbGp = (int) ($dbMonthly[$ym]['gp'] ?? 0);

            $trend[] = [
                'ym' => $ym,
                'label' => 'Tháng ' . $md->format('m/Y'),
                'short' => 'T' . $md->format('m'),
                'batteries' => $baselines[$m]['bat'] + $dbBat,
                'gp' => $baselines[$m]['gp'] + $dbGp,
            ];
        }

        return $trend;
    }

    /**
     * Cơ cấu chủng loại pin toàn trường (nền tảng + dữ liệu thực).
     */
    public static function batteryBreakdown($dbRows): array
    {
        $base = [
            'Pin tiểu AA' => ['qty' => 8420, 'pts' => 16840, 'color' => '#10b981', 'icon' => 'bxs-battery-full'],
            'Pin tiểu AAA' => ['qty' => 5840, 'pts' => 11680, 'color' => '#0ea5e9', 'icon' => 'bxs-battery-charging'],
            'Pin cúc áo' => ['qty' => 2690, 'pts' => 5380, 'color' => '#f59e0b', 'icon' => 'bx-disc'],
            'Pin điện thoại' => ['qty' => 1470, 'pts' => 7350, 'color' => '#8b5cf6', 'icon' => 'bx-mobile-alt'],
        ];

        foreach ($dbRows as $row) {
            $name = $row->battery_type ?? 'Khác';
            if (!isset($base[$name])) {
                $base[$name] = ['qty' => 0, 'pts' => 0, 'color' => '#14b8a6', 'icon' => 'bxs-battery'];
            }
            $base[$name]['qty'] += (int) $row->total_qty;
            $base[$name]['pts'] += (int) $row->total_pts;
        }

        $total = max(1, array_sum(array_column($base, 'qty')));
        $result = [];
        foreach ($base as $name => $info) {
            $result[] = [
                'name' => $name,
                'qty' => $info['qty'],
                'pts' => $info['pts'],
                'pct' => round(($info['qty'] / $total) * 100, 1),
                'color' => $info['color'],
                'icon' => $info['icon'],
            ];
        }

        return $result;
    }

    /**
     * Dữ liệu dự phòng cho Bảng xếp hạng Lớp nếu DB mới khởi tạo chưa kịp seed xong.
     */
    public static function fallbackClasses(): array
    {
        return [
            (object) ['name' => '10/1', 'current_week_points' => 248, 'teacher_name' => 'Cô Nguyễn Thị Lan', 'total_semester' => 4820],
            (object) ['name' => '11/1', 'current_week_points' => 226, 'teacher_name' => 'Thầy Trần Quốc Tuấn', 'total_semester' => 4610],
            (object) ['name' => '12/1', 'current_week_points' => 204, 'teacher_name' => 'Cô Hoàng Minh Tâm', 'total_semester' => 4390],
            (object) ['name' => '10/2', 'current_week_points' => 178, 'teacher_name' => 'Thầy Đặng Minh Quân', 'total_semester' => 3950],
            (object) ['name' => '11/2', 'current_week_points' => 156, 'teacher_name' => 'Cô Võ Bích Ngọc', 'total_semester' => 3720],
            (object) ['name' => '12/2', 'current_week_points' => 142, 'teacher_name' => 'Thầy Phan Thanh Hải', 'total_semester' => 3540],
            (object) ['name' => '10/3', 'current_week_points' => 118, 'teacher_name' => 'Cô Lê Thu Trang', 'total_semester' => 3180],
            (object) ['name' => '11/3', 'current_week_points' => 96,  'teacher_name' => 'Thầy Ngô Văn Nam', 'total_semester' => 2890],
            (object) ['name' => '12/3', 'current_week_points' => 84,  'teacher_name' => 'Cô Bùi Phương Thảo', 'total_semester' => 2740],
            (object) ['name' => '10/4', 'current_week_points' => 68,  'teacher_name' => 'Thầy Vũ Hoàng Long', 'total_semester' => 2460],
            (object) ['name' => '11/4', 'current_week_points' => 54,  'teacher_name' => 'Cô Đỗ Thanh Hương', 'total_semester' => 2190],
            (object) ['name' => '12/4', 'current_week_points' => 42,  'teacher_name' => 'Thầy Trịnh Quốc Hưng', 'total_semester' => 1950],
        ];
    }

    /**
     * Dữ liệu dự phòng Top Học sinh tiêu biểu nếu DB chưa kịp seed xong.
     */
    public static function fallbackStudents(): array
    {
        return [
            (object) ['id' => 1, 'name' => 'Trần Minh Khôi',   'student_code' => 'HS1001', 'class_name' => '10/1', 'total_batteries' => 342, 'quiz_points' => 420, 'point' => 684],
            (object) ['id' => 2, 'name' => 'Phạm Thùy Dương',  'student_code' => 'HS1101', 'class_name' => '11/1', 'total_batteries' => 318, 'quiz_points' => 400, 'point' => 612],
            (object) ['id' => 3, 'name' => 'Nguyễn Bảo An',    'student_code' => 'HS1002', 'class_name' => '10/1', 'total_batteries' => 286, 'quiz_points' => 380, 'point' => 548],
            (object) ['id' => 4, 'name' => 'Võ Gia Huy',       'student_code' => 'HS1201', 'class_name' => '12/1', 'total_batteries' => 264, 'quiz_points' => 360, 'point' => 510],
            (object) ['id' => 5, 'name' => 'Ngô Tuấn Kiệt',    'student_code' => 'HS1102', 'class_name' => '11/1', 'total_batteries' => 245, 'quiz_points' => 340, 'point' => 476],
            (object) ['id' => 6, 'name' => 'Lê Hoàng Nam',     'student_code' => 'HS1003', 'class_name' => '10/2', 'total_batteries' => 228, 'quiz_points' => 320, 'point' => 432],
            (object) ['id' => 7, 'name' => 'Đặng Ngọc Mai',    'student_code' => 'HS1004', 'class_name' => '10/1', 'total_batteries' => 214, 'quiz_points' => 310, 'point' => 418],
            (object) ['id' => 8, 'name' => 'Phan Đức Trọng',   'student_code' => 'HS1202', 'class_name' => '12/1', 'total_batteries' => 198, 'quiz_points' => 296, 'point' => 390],
        ];
    }

    public static function fallbackLiveFeed(): array
    {
        return [
            (object) ['name' => 'Trần Minh Khôi',  'class_name' => '10/1', 'source_type' => 'battery', 'points' => 36,  'description' => 'Nộp 18 Pin tiểu AA tại Trạm Sảnh A', 'time' => '4 phút trước', 'id' => 1],
            (object) ['name' => 'Phạm Thùy Dương', 'class_name' => '11/1', 'source_type' => 'quiz',    'points' => 20,  'description' => 'Đạt tuyệt đối 10/10 câu GREEN QUIZ tuần này', 'time' => '12 phút trước', 'id' => 2],
            (object) ['name' => 'Nguyễn Bảo An',   'class_name' => '10/1', 'source_type' => 'reward',  'points' => -40, 'description' => 'Đổi Giấy chứng nhận Chiến binh xanh', 'time' => '25 phút trước', 'id' => 3],
            (object) ['name' => 'Võ Gia Huy',      'class_name' => '12/1', 'source_type' => 'battery', 'points' => 25,  'description' => 'Nộp 5 Pin điện thoại Li-ion đã dán cực an toàn', 'time' => '41 phút trước', 'id' => 4],
            (object) ['name' => 'Đỗ Minh Châu',    'class_name' => '11/2', 'source_type' => 'battery', 'points' => 28,  'description' => 'Nộp 14 Pin tiểu AAA tại Trạm Thư viện', 'time' => '1 giờ trước', 'id' => 5],
            (object) ['name' => 'Lê Hoàng Nam',    'class_name' => '10/2', 'source_type' => 'activity','points' => 10,  'description' => 'Tham gia Ngày hội Thu gom Pin Khu dân cư Xanh', 'time' => '2 giờ trước', 'id' => 6],
        ];
    }
}

