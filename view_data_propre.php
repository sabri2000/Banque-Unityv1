<?php
// view_data_propre.php - Version Professionnelle Excel-like
$data_dir = 'C:/xampp12/htdocs/banque/Banque-Unity/data/';
$today_file = $data_dir . 'collector_' . date('Y-m-d') . '.csv';

if (!file_exists($today_file)) {
    die("<h1 style='color: #d32f2f; font-family: Arial;'>Aucune donnée pour aujourd'hui</h1>
          <p style='font-family: Arial;'>Fichier: " . $today_file . "</p>
          <p><a href='attack_injector_final.php?type=normal&count=10' style='background: #1976d2; color: white; padding: 10px; text-decoration: none;'>Générer des données</a></p>");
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
    if (isset($data[27]) && ($data[27] === 'HIGH' || $data[27] === 'MEDIUM')) {
        $anomalies++;
    }
    if (isset($data[0])) {
        $attack_stats[$data[0]] = ($attack_stats[$data[0]] ?? 0) + 1;
    }
}

// Fonction pour tronquer le texte
function truncate($text, $length = 20) {
    if (strlen($text) > $length) {
        return substr($text, 0, $length) . '...';
    }
    return $text;
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>CyberShield Enterprise - Tableau de Bord</title>
    <meta charset="UTF-8">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }
        
        body {
            background: #f0f2f5;
            padding: 30px 20px;
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
        }
        
        /* Header */
        .header {
            background: white;
            padding: 20px 30px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .header h1 {
            color: #1e293b;
            font-size: 24px;
            font-weight: 500;
            letter-spacing: -0.3px;
        }
        
        .header h1 span {
            color: #64748b;
            font-size: 14px;
            font-weight: 400;
            margin-left: 10px;
        }
        
        .refresh-btn {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 8px 16px;
            border-radius: 6px;
            color: #475569;
            cursor: pointer;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .refresh-btn:hover {
            background: #e2e8f0;
        }
        
        /* Stats Cards */
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            border-left: 4px solid;
        }
        
        .stat-card.total { border-left-color: #3b82f6; }
        .stat-card.anomalies { border-left-color: #ef4444; }
        .stat-card.taux { border-left-color: #f59e0b; }
        .stat-card.types { border-left-color: #10b981; }
        
        .stat-label {
            color: #64748b;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 8px;
        }
        
        .stat-value {
            color: #1e293b;
            font-size: 32px;
            font-weight: 600;
            line-height: 1.2;
        }
        
        .stat-sub {
            color: #94a3b8;
            font-size: 13px;
            margin-top: 5px;
        }
        
        /* Attack Tags */
        .attack-section {
            background: white;
            border-radius: 12px;
            padding: 20px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            margin-bottom: 25px;
        }
        
        .attack-section h3 {
            color: #1e293b;
            font-size: 16px;
            font-weight: 500;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }
        
        .attack-tags {
            display: flex;
            flex-wrap: wrap;
            gap: 10px;
        }
        
        .attack-tag {
            background: #f8fafc;
            border: 1px solid #e2e8f0;
            padding: 6px 12px;
            border-radius: 20px;
            font-size: 13px;
            color: #475569;
        }
        
        .attack-tag strong {
            color: #1e293b;
            margin-left: 5px;
            background: white;
            padding: 2px 6px;
            border-radius: 12px;
        }
        
        /* Table */
        .table-container {
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        
        .table-header {
            padding: 15px 20px;
            background: #f8fafc;
            border-bottom: 1px solid #e2e8f0;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .table-header h2 {
            color: #1e293b;
            font-size: 16px;
            font-weight: 500;
        }
        
        .badge {
            background: #e2e8f0;
            color: #475569;
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
        }
        
        table {
            width: 100%;
            border-collapse: collapse;
            font-size: 13px;
        }
        
        th {
            text-align: left;
            padding: 12px 10px;
            background: #f1f5f9;
            color: #475569;
            font-weight: 500;
            font-size: 12px;
            text-transform: uppercase;
            letter-spacing: 0.3px;
            border-bottom: 1px solid #cbd5e1;
            white-space: nowrap;
        }
        
        td {
            padding: 10px;
            border-bottom: 1px solid #e2e8f0;
            color: #334155;
            white-space: nowrap;
        }
        
        tr:hover td {
            background: #f8fafc;
        }
        
        .severity-HIGH {
            background-color: #fef2f2;
        }
        
        .severity-HIGH td:first-child {
            border-left: 3px solid #dc2626;
        }
        
        .severity-MEDIUM {
            background-color: #fffbeb;
        }
        
        .severity-MEDIUM td:first-child {
            border-left: 3px solid #f59e0b;
        }
        
        .file-info {
            margin-top: 20px;
            padding: 15px 20px;
            background: white;
            border-radius: 8px;
            color: #64748b;
            font-size: 13px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }
        
        .file-name {
            background: #f1f5f9;
            padding: 4px 8px;
            border-radius: 4px;
            font-family: monospace;
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <h1>
                CYBERSHIELD ENTERPRISE 
                <span>Security Dashboard</span>
            </h1>
            <button class="refresh-btn" onclick="location.reload()">
                ↻ Actualiser les données
            </button>
        </div>
        
        <!-- Stats Cards -->
        <div class="stats-grid">
            <div class="stat-card total">
                <div class="stat-label">Total Transactions</div>
                <div class="stat-value"><?= number_format($total_lines) ?></div>
                <div class="stat-sub">Dernières 24h</div>
            </div>
            <div class="stat-card anomalies">
                <div class="stat-label">Anomalies Détectées</div>
                <div class="stat-value" style="color: #dc2626;"><?= number_format($anomalies) ?></div>
                <div class="stat-sub">Niveau critique</div>
            </div>
            <div class="stat-card taux">
                <div class="stat-label">Taux d'Anomalies</div>
                <div class="stat-value"><?= round(($anomalies/max($total_lines,1))*100, 1) ?>%</div>
                <div class="stat-sub">Sur total transactions</div>
            </div>
            <div class="stat-card types">
                <div class="stat-label">Types d'Attaques</div>
                <div class="stat-value"><?= count($attack_stats) ?></div>
                <div class="stat-sub">Différentes signatures</div>
            </div>
        </div>
        
        <!-- Attack Types -->
        <?php if (!empty($attack_stats)): ?>
        <div class="attack-section">
            <h3>⚡ Distribution des Attaques</h3>
            <div class="attack-tags">
                <?php foreach ($attack_stats as $attack => $count): ?>
                <span class="attack-tag">
                    <?= htmlspecialchars($attack) ?> 
                    <strong><?= $count ?></strong>
                </span>
                <?php endforeach; ?>
            </div>
        </div>
        <?php endif; ?>
        
        <!-- Data Table -->
        <div class="table-container">
            <div class="table-header">
                <h2>📊 Flux de Données en Temps Réel</h2>
                <span class="badge"><?= min(50, $total_lines) ?> dernières entrées</span>
            </div>
            <div style="overflow-x: auto;">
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
                            <td title="<?= htmlspecialchars($cell) ?>"><?= htmlspecialchars(truncate($cell, 25)) ?></td>
                            <?php endforeach; ?>
                        </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
        
        <!-- File Info -->
        <div class="file-info">
            <div>
                <span style="font-weight: 500;">Source:</span> 
                <span class="file-name"><?= basename($today_file) ?></span>
            </div>
            <div>
                <span style="font-weight: 500;">Dernière mise à jour:</span> 
                <?= date('d/m/Y H:i:s', filemtime($today_file)) ?>
            </div>
        </div>
    </div>
</body>
</html>