<?php
// monitor.php - مراقبة البيانات في الوقت الحقيقي

header('Refresh: 3'); // تحديث كل 3 ثواني

$data_dir = 'C:/xampp12/htdocs/banque/Banque-Unity/data/';
$today_file = $data_dir . 'collector_' . date('Y-m-d') . '.csv';

// إحصائيات
$total_lines = file_exists($today_file) ? count(file($today_file)) - 1 : 0;
$file_size = file_exists($today_file) ? filesize($today_file) : 0;

// آخر 5 أسطر
$last_lines = [];
if (file_exists($today_file)) {
    $lines = file($today_file);
    $last_lines = array_slice($lines, -5);
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>📊 مراقبة البيانات</title>
    <meta http-equiv="refresh" content="3">
    <style>
        body { font-family: Arial; background: #1a2635; color: white; padding: 20px; }
        .stats { display: grid; grid-template-columns: repeat(4,1fr); gap: 10px; margin-bottom: 20px; }
        .card { background: #0f1a2f; padding: 20px; border-radius: 10px; border: 1px solid #2a3f60; }
        .value { font-size: 32px; font-weight: bold; color: #ff6b00; }
        .label { color: #94a3b8; font-size: 12px; }
        table { width: 100%; border-collapse: collapse; background: #0f1a2f; }
        th { background: #2a3f60; color: white; padding: 8px; }
        td { padding: 8px; border-bottom: 1px solid #2a3f60; color: #94a3b8; }
        .high { color: #ef4444; font-weight: bold; }
        .medium { color: #f59e0b; }
        .low { color: #10b981; }
        .btn { background: #ff6b00; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px; }
    </style>
</head>
<body>
    <h1>📊 مراقبة البيانات - CyberShield</h1>
    
    <div class="stats">
        <div class="card">
            <div class="value"><?php echo $total_lines; ?></div>
            <div class="label">إجمالي الإجراءات</div>
        </div>
        <div class="card">
            <div class="value"><?php echo round($file_size/1024, 2); ?> KB</div>
            <div class="label">حجم الملف</div>
        </div>
        <div class="card">
            <div class="value"><?php echo date('H:i:s'); ?></div>
            <div class="label">آخر تحديث</div>
        </div>
        <div class="card">
            <div class="value">
                <a href="generate_test_data.php" class="btn">➕ إضافة</a>
            </div>
            <div class="label">توليد بيانات</div>
        </div>
    </div>
    
    <div class="card">
        <h3>📋 آخر الإجراءات</h3>
        <table>
            <tr>
                <th>التوقيت</th>
                <th>IP</th>
                <th>نوع الهجوم</th>
                <th>المبلغ</th>
                <th>الدرجة</th>
                <th>الخطورة</th>
            </tr>
            <?php foreach (array_reverse($last_lines) as $line): 
                $data = str_getcsv($line, ';');
                if (count($data) >= 28):
                    $severity = $data[27] ?? 'LOW';
                    $class = strtolower($severity);
            ?>
            <tr>
                <td><?php echo substr($data[1] ?? '', 11, 8); ?></td>
                <td><?php echo $data[2] ?? ''; ?></td>
                <td><?php echo $data[0] ?? ''; ?></td>
                <td><?php echo $data[24] ?? '0'; ?> €</td>
                <td><?php echo $data[14] ?? '0'; ?></td>
                <td class="<?php echo $class; ?>"><?php echo $severity; ?></td>
            </tr>
            <?php endif; endforeach; ?>
        </table>
    </div>
    
    <p style="margin-top: 20px;">
        <a href="clean_start.php" style="color: #ef4444;" onclick="return confirm('مسح كل البيانات؟')">🧹 بداية جديدة</a>
    </p>
</body>
</html>