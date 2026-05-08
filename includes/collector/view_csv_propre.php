<?php
// view_data_propre.php - Affiche les données CSV de façon organisée

$data_dir = 'C:/xampp12/htdocs/banque/Banque-Unity/data/';
$today_file = $data_dir . 'collector_' . date('Y-m-d') . '.csv';

if (!file_exists($today_file)) {
    die("❌ Aucune donnée pour aujourd'hui");
}

// Lire le fichier
$lines = file($today_file);
$headers = str_getcsv(array_shift($lines), ';');

// Statistiques
$total_lines = count($lines);
$anomalies = 0;
$attack_stats = [];

foreach ($lines as $line) {
    $data = str_getcsv($line, ';');
    if (isset($data[27]) && $data[27] === 'HIGH') {
        $anomalies++;
    }
    if (isset($data[0])) {
        $attack_stats[$data[0]] = ($attack_stats[$data[0]] ?? 0) + 1;
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>📊 Données CyberShield</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', Arial; background: #f5f7fa; padding: 20px; }
        h1 { color: #2c3e50; margin-bottom: 20px; }
        
        .stats-container {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 15px;
            margin-bottom: 25px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 10px;
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
            border-left: 4px solid #3498db;
        }
        
        .stat-value {
            font-size: 28px;
            font-weight: bold;
            color: #2c3e50;
        }
        
        .stat-label {
            color: #7f8c8d;
            font-size: 12px;
            text-transform: uppercase;
        }
        
        .table-container {
            background: white;
            border-radius: 10px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow-x: auto;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 12px;
        }
        
        th {
            background: #34495e;
            color: white;
            padding: 12px 5px;
            font-weight: 500;
            white-space: nowrap;
        }
        
        td {
            padding: 8px 5px;
            border-bottom: 1px solid #ecf0f1;
            white-space: nowrap;
        }
        
        tr:hover td {
            background: #f8f9fa;
        }
        
        .severity-HIGH { background-color: #ffebee; color: #c0392b; font-weight: bold; }
        .severity-MEDIUM { background-color: #fff3e0; color: #e67e22; }
        .severity-LOW { background-color: #e8f5e9; color: #27ae60; }
        
        .refresh-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 5px;
            cursor: pointer;
            margin-bottom: 20px;
        }
        
        .refresh-btn:hover {
            background: #2980b9;
        }
    </style>
</head>
<body>
    <h1>📊 Tableau de bord des données</h1>
    
    <div class="stats-container">
        <div class="stat-card">
            <div class="stat-value"><?= $total_lines ?></div>
            <div class="stat-label">Total transactions</div>
        </div>
        <div class="stat-card">
            <div class="stat-value" style="color: #c0392b;"><?= $anomalies ?></div>
            <div class="stat-label">Anomalies détectées</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= round(($anomalies/max($total_lines,1))*100, 1) ?>%</div>
            <div class="stat-label">Taux d'anomalies</div>
        </div>
        <div class="stat-card">
            <div class="stat-value"><?= count($attack_stats) ?></div>
            <div class="stat-label">Types d'attaques</div>
        </div>
    </div>
    
    <?php if (!empty($attack_stats)): ?>
    <div style="background: white; padding: 15px; border-radius: 10px; margin-bottom: 20px;">
        <h3>🔫 Types d'attaques</h3>
        <div style="display: flex; gap: 10px; flex-wrap: wrap; margin-top: 10px;">
            <?php foreach ($attack_stats as $attack => $count): ?>
            <span style="background: #ecf0f1; padding: 5px 10px; border-radius: 15px;">
                <?= htmlspecialchars($attack) ?>: <strong><?= $count ?></strong>
            </span>
            <?php endforeach; ?>
        </div>
    </div>
    <?php endif; ?>
    
    <button class="refresh-btn" onclick="location.reload()">
        🔄 Actualiser les données
    </button>
    
    <div class="table-container">
        <table>
            <thead>
                <tr>
                    <?php foreach ($headers as $h): ?>
                    <th><?= htmlspecialchars($h) ?></th>
                    <?php endforeach; ?>
                </tr>
            </thead>
            <tbody>
                <?php 
                $last_lines = array_slice($lines, -50);
                foreach ($last_lines as $line): 
                    $data = str_getcsv($line, ';');
                    $severity = $data[27] ?? 'LOW';
                ?>
                <tr class="severity-<?= $severity ?>">
                    <?php foreach ($data as $cell): ?>
                    <td><?= htmlspecialchars($cell) ?></td>
                    <?php endforeach; ?>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
    
    <p style="margin-top: 20px; color: #7f8c8d;">
         Fichier: <?= basename($today_file) ?> | 
         Dernière mise à jour: <?= date('H:i:s', filemtime($today_file)) ?>
    </p>
</body>
</html>