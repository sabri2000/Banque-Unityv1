<?php
/**
 * test_attack.php - Test rapide des attaques
 */

require_once __DIR__ . '/../includes/collector/init.php';

echo "\n🧪 TEST RAPIDE DES ATTAQUES\n";
echo str_repeat("-", 40) . "\n";

// Test 1
echo "\n1. SQL Injection...\n";
$result = simulate_sql_injection('/api/test');
echo "   Success: " . ($result['success'] ? '✅' : '❌') . "\n";
echo "   Risk: " . ($result['data']['risk_level'] ?? 'N/A') . "\n";

// Test 2
echo "\n2. XSS Attack...\n";
$result = simulate_xss('/search');
echo "   Success: " . ($result['success'] ? '✅' : '❌') . "\n";
echo "   Risk: " . ($result['data']['risk_level'] ?? 'N/A') . "\n";

// Test 3
echo "\n3. Brute Force...\n";
$result = simulate_brute_force('admin');
echo "   Success: " . ($result['success'] ? '✅' : '❌') . "\n";
echo "   Risk: " . ($result['data']['risk_level'] ?? 'N/A') . "\n";

// Vérifier les fichiers
$date = date('Y-m-d');
$attack_file = __DIR__ . "/../data/collector_attack_{$date}.csv";

echo "\n📁 Vérification finale:\n";
if (file_exists($attack_file)) {
    $lines = count(file($attack_file)) - 1;
    echo "   ✅ collector_attack_{$date}.csv: $lines attaques\n";
    
    // Afficher les 5 dernières attaques
    $fp = fopen($attack_file, 'r');
    $all_lines = [];
    while (($line = fgetcsv($fp, 0, ';')) !== false) {
        $all_lines[] = $line;
    }
    fclose($fp);
    
    echo "\n   📋 Dernières attaques:\n";
    $last_attacks = array_slice($all_lines, -5);
    foreach ($last_attacks as $attack) {
        if ($attack[0] !== 'attack_type') {
            echo "      - " . $attack[0] . " | " . $attack[27] . "\n";
        }
    }
} else {
    echo "   ❌ Aucun fichier attack trouvé!\n";
}

echo "\n✅ Test terminé!\n";