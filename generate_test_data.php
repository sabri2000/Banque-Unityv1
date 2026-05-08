<?php
// generate_test_data.php - توليد 50 إجراء جديد

require_once 'includes/collector/collect.php';

echo "<h1>🆕 توليد بيانات جديدة</h1>";

$total = 50;
$attaques = ['SQL Injection', 'XSS', 'Brute Force', 'Path Traversal', 'Normal'];

for ($i = 0; $i < $total; $i++) {
    
    $type = rand(1, 100);
    
    // 60% صفحات عادية
    if ($type <= 60) {
        collecte_page_view('page_' . rand(1,10));
        echo "📄 صفحة عادية $i<br>";
    }
    // 20% محاولات دخول
    elseif ($type <= 80) {
        $success = (rand(0, 10) > 7) ? false : true; // 30% فاشلة
        collecte_login($success, 'user' . rand(1,20));
        echo $success ? "✅ دخول ناجح $i<br>" : "❌ دخول فاشل $i<br>";
    }
    // 20% تحويلات
    else {
        $montant = rand(100, 50000);
        $risk = $montant > 20000 ? 'High' : ($montant > 10000 ? 'Medium' : 'Low');
        $attack = ($montant > 30000) ? $attaques[array_rand(array_slice($attaques,0,4))] : 'Normal';
        
        collecte([
            'montant' => $montant,
            'beneficiary_risk' => $risk,
            'payment_channel' => 'virement',
            'attack_type' => $attack,
            'suspicious_pattern_score' => $montant > 20000 ? rand(70,100) : rand(0,30)
        ], 'transaction');
        
        echo "💰 تحويل $montant € - $attack $i<br>";
    }
    
    if ($i % 10 == 0) flush();
    usleep(50000); // 0.05 ثانية
}

echo "<hr>";
echo "<h2>✅ تم توليد $total إجراء جديد</h2>";
echo "<p><a href='view_data.php'>📊 عرض البيانات</a></p>";
?>