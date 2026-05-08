<?php
// unlock_files.php - تحرير الملفات المحجوزة

echo "<h1>🔓 تحرير الملفات المحجوزة</h1>";

$data_dir = 'C:/xampp12/htdocs/banque/Banque-Unity/data/';
$files = glob($data_dir . '*.csv');

foreach ($files as $file) {
    echo "<p>📄 " . basename($file) . "</p>";
    
    // محاولة فتح الملف للكتابة
    $fp = @fopen($file, 'a');
    
    if ($fp) {
        if (flock($fp, LOCK_EX | LOCK_NB)) {
            echo "   ✅ الملف غير محجوز<br>";
            flock($fp, LOCK_UN);
        } else {
            echo "   ⚠️ الملف محجوز - محاولة القفل...<br>";
            
            // محاولة إعادة التسمية
            $new_name = $data_dir . 'liberated_' . basename($file);
            if (rename($file, $new_name)) {
                echo "   ✅ تمت إعادة التسمية إلى: " . basename($new_name) . "<br>";
            }
        }
        fclose($fp);
    } else {
        echo "   ❌ لا يمكن فتح الملف<br>";
    }
}

echo "<hr>";
echo "<h3>🔧 حلول إضافية:</h3>";
echo "<ul>";
echo "<li><a href='?restart'>🔄 إعادة تشغيل Apache</a></li>";
echo "<li><a href='?delete_all' onclick='return confirm(\"مسح كل الملفات؟\")'>🗑️ مسح كل الملفات</a></li>";
echo "</ul>";

if (isset($_GET['restart'])) {
    exec('net stop wampapache64');
    sleep(2);
    exec('net start wampapache64');
    echo "<p>✅ Apache redémarré</p>";
}

if (isset($_GET['delete_all'])) {
    foreach ($files as $file) {
        unlink($file);
        echo "<p>✅ تم مسح: " . basename($file) . "</p>";
    }
}
?>