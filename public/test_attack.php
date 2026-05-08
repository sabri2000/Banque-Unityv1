<?php
/**
 * test_attack.php - Test rapide complet
 * Exécuter: php public/test_attack.php
 */

require_once __DIR__ . '/../includes/collector/collect.php';

echo "\n";
echo "╔" . str_repeat("═", 68) . "╗\n";
echo "║" . str_repeat(" ", 68) . "║\n";
echo "║" . str_repeat(" ", 15) . "🛡️ CYBERSHIELD ATTACK TEST v6.0 🛡️" . str_repeat(" ", 15) . "║\n";
echo "║" . str_repeat(" ", 68) . "║\n";
echo "╚" . str_repeat("═", 68) . "╝\n";

// Test d'enregistrement
$results = test_attack_recording();

// Résumé
echo "\n" . str_repeat("=", 70) . "\n";
echo "📊 TEST SUMMARY:\n";
echo str_repeat("=", 70) . "\n";

$success_count = count(array_filter($results, fn($r) => $r['success']));
echo "✅ Successful: $success_count/" . count($results) . "\n";

if ($success_count === count($results)) {
    echo "\n🎉 ALL TESTS PASSED! System is working correctly.\n";
} else {
    echo "\n⚠️ Some tests failed. Check logs above.\n";
}

echo "\n✨ Test completed at: " . date('Y-m-d H:i:s') . "\n";
?>