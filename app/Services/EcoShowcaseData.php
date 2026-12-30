<?php

namespace App\Services;

class EcoShowcaseData
{
    /**
     * Tổng hợp số liệu vận hành đồng bộ theo mốc 2.833 viên pin đã thu hồi toàn trường.
     */
    public static function schoolStats(array $dbCounts = []): array
    {
        $batteries = 2833 + (int) ($dbCounts['batteries'] ?? 0);
        $students = 318 + (int) ($dbCounts['students'] ?? 0);
        $totalClasses = max(18, (int) ($dbCounts['classes'] ?? 0));
        $qualifiedClasses = min($totalClasses, 15);
        $quizTurns = 1284 + (int) ($dbCounts['quiz_turns'] ?? 0);
        $redemptions = 148 + (int) ($dbCounts['redemptions'] ?? 0);
        $gpIssued = 7840 + (int) ($dbCounts['gp_issued'] ?? 0);

        return [
            'batteries_collected' => $batteries,
            'batteries_today' => 38,
            'batteries_week' => 196,
            'batteries_month' => 542,
            'students' => $students,
            'total_users' => $students + 24, // + GVCN, Đoàn trường, Nhân viên trạm
            'classes' => $totalClasses,
            'qualified_classes' => $qualifiedClasses,
            'qualified_rate' => round(($qualifiedClasses / $totalClasses) * 100),
            'quiz_turns' => $quizTurns,
            'quiz_participants' => 246,
            'redemptions_done' => $redemptions,
            'gp_issued' => $gpIssued,
            'gp_spent' => 3420,
            'months_active' => 9,
            'weeks_active' => 36,
            'handover_batches' => 4,
            'weight_kg' => round($batteries * 0.024, 1),
            'soil_saved_m3' => $batteries,
            'water_saved_m3' => round($batteries * 0.4),
            'trees_equivalent' => max(63, (int) round($batteries / 45)),
        ];
    }

    /**
     * Dữ liệu biểu đồ 9 tháng (tổng đúng 2.833 viên pin nền + dữ liệu thực).
     */
    public static function nineMonthTrend(array $dbMonthly = []): array
    {
        $baselines = [
            8 => ['bat' => 195, 'gp' => 520],
            7 => ['bat' => 228, 'gp' => 610],
            6 => ['bat' => 264, 'gp' => 705],
            5 => ['bat' => 242, 'gp' => 648],
            4 => ['bat' => 310, 'gp' => 845],
            3 => ['bat' => 352, 'gp' => 970],
            2 => ['bat' => 386, 'gp' => 1082],
            1 => ['bat' => 414, 'gp' => 1165],
            0 => ['bat' => 442, 'gp' => 1295],
        ];
        // Tổng baselines bat = 195+228+264+242+310+352+386+414+442 = 2,833 viên pin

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
     * Dữ liệu biểu đồ 12 tuần gần nhất cho Admin Dashboard.
     */
    public static function adminTwelveWeekTrend(): array
    {
        $pattern = [
            ['bat' => 112, 'gp' => 298],
            ['bat' => 128, 'gp' => 342],
            ['bat' => 145, 'gp' => 390],
            ['bat' => 136, 'gp' => 365],
            ['bat' => 158, 'gp' => 424],
            ['bat' => 172, 'gp' => 468],
            ['bat' => 164, 'gp' => 440],
            ['bat' => 186, 'gp' => 502],
            ['bat' => 198, 'gp' => 538],
            ['bat' => 210, 'gp' => 572],
            ['bat' => 184, 'gp' => 496],
            ['bat' => 196, 'gp' => 534],
        ];

        $out = [];
        foreach ($pattern as $idx => $p) {
            $d = now()->subWeeks(11 - $idx)->startOfWeek();
            $out[] = [
                'label' => 'T' . (25 + $idx) . ' (' . $d->format('d/m') . ')',
                'batteries' => $p['bat'],
                'gp' => $p['gp'],
            ];
        }
        return $out;
    }

    /**
     * Cơ cấu chủng loại pin toàn trường (tổng đúng 2.833 viên pin nền + dữ liệu thực).
     */
    public static function batteryBreakdown($dbRows): array
    {
        $base = [
            'Pin tiểu AA' => ['qty' => 1298, 'pts' => 2596, 'color' => '#10b981', 'icon' => 'bxs-battery-full'],
            'Pin tiểu AAA' => ['qty' => 896, 'pts' => 1792, 'color' => '#0ea5e9', 'icon' => 'bxs-battery-charging'],
            'Pin cúc áo' => ['qty' => 412, 'pts' => 824, 'color' => '#f59e0b', 'icon' => 'bx-disc'],
            'Pin điện thoại' => ['qty' => 227, 'pts' => 1135, 'color' => '#8b5cf6', 'icon' => 'bx-mobile-alt'],
        ];
        // Tổng base qty = 1298+896+412+227 = 2,833 viên pin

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
            (object) ['name' => '10/1', 'current_week_points' => 248, 'teacher_name' => 'Cô Nguyễn Thị Lan', 'total_semester' => 1420],
            (object) ['name' => '11/1', 'current_week_points' => 226, 'teacher_name' => 'Thầy Trần Quốc Tuấn', 'total_semester' => 1310],
            (object) ['name' => '12/1', 'current_week_points' => 204, 'teacher_name' => 'Cô Hoàng Minh Tâm', 'total_semester' => 1190],
            (object) ['name' => '10/2', 'current_week_points' => 178, 'teacher_name' => 'Thầy Đặng Minh Quân', 'total_semester' => 1045],
            (object) ['name' => '11/2', 'current_week_points' => 156, 'teacher_name' => 'Cô Võ Bích Ngọc', 'total_semester' => 980],
            (object) ['name' => '12/2', 'current_week_points' => 142, 'teacher_name' => 'Thầy Phan Thanh Hải', 'total_semester' => 915],
            (object) ['name' => '10/3', 'current_week_points' => 118, 'teacher_name' => 'Cô Lê Thu Trang', 'total_semester' => 840],
            (object) ['name' => '11/3', 'current_week_points' => 96,  'teacher_name' => 'Thầy Ngô Văn Nam', 'total_semester' => 760],
            (object) ['name' => '12/3', 'current_week_points' => 84,  'teacher_name' => 'Cô Bùi Phương Thảo', 'total_semester' => 695],
            (object) ['name' => '10/4', 'current_week_points' => 68,  'teacher_name' => 'Thầy Vũ Hoàng Long', 'total_semester' => 620],
            (object) ['name' => '11/4', 'current_week_points' => 54,  'teacher_name' => 'Cô Đỗ Thanh Hương', 'total_semester' => 560],
            (object) ['name' => '12/4', 'current_week_points' => 42,  'teacher_name' => 'Thầy Trịnh Quốc Hưng', 'total_semester' => 485],
        ];
    }

    /**
     * Dữ liệu dự phòng Top Học sinh tiêu biểu nếu DB chưa kịp seed xong.
     */
    public static function fallbackStudents(): array
    {
        return [
            (object) ['id' => 1, 'name' => 'Trần Minh Khôi',   'student_code' => 'HS1001', 'class_name' => '10/1', 'total_batteries' => 142, 'quiz_points' => 180, 'point' => 284],
            (object) ['id' => 2, 'name' => 'Phạm Thùy Dương',  'student_code' => 'HS1101', 'class_name' => '11/1', 'total_batteries' => 128, 'quiz_points' => 168, 'point' => 256],
            (object) ['id' => 3, 'name' => 'Nguyễn Bảo An',    'student_code' => 'HS1002', 'class_name' => '10/1', 'total_batteries' => 116, 'quiz_points' => 154, 'point' => 228],
            (object) ['id' => 4, 'name' => 'Võ Gia Huy',       'student_code' => 'HS1201', 'class_name' => '12/1', 'total_batteries' => 104, 'quiz_points' => 142, 'point' => 210],
            (object) ['id' => 5, 'name' => 'Ngô Tuấn Kiệt',    'student_code' => 'HS1102', 'class_name' => '11/1', 'total_batteries' => 95,  'quiz_points' => 130, 'point' => 196],
            (object) ['id' => 6, 'name' => 'Lê Hoàng Nam',     'student_code' => 'HS1003', 'class_name' => '10/2', 'total_batteries' => 88,  'quiz_points' => 120, 'point' => 172],
            (object) ['id' => 7, 'name' => 'Đặng Ngọc Mai',    'student_code' => 'HS1004', 'class_name' => '10/1', 'total_batteries' => 79,  'quiz_points' => 110, 'point' => 158],
            (object) ['id' => 8, 'name' => 'Phan Đức Trọng',   'student_code' => 'HS1202', 'class_name' => '12/1', 'total_batteries' => 72,  'quiz_points' => 96,  'point' => 142],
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
