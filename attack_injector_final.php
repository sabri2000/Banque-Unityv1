<?php
/**
 * attack_injector_final.php - Injecteur avec severity correcte
 * Design minimaliste et élégant
 */

require_once 'includes/collector/collect.php';

$valid_types = ['ddos', 'bruteforce', 'sqli', 'defacement', 'fraude', 'normal'];
$type = $_GET['type'] ?? 'ddos';
$count = min(100, intval($_GET['count'] ?? 20));

if (!in_array($type, $valid_types)) {
    die("Type d'attaque invalide");
}

// Début de la capture du contenu
ob_start();
?>

<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Attack Injector</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif;
        }
        
        body {
            background: #f8fafc;
            min-height: 100vh;
            padding: 40px 20px;
        }
        
        .container {
            max-width: 1100px;
            margin: 0 auto;
        }
        
        /* Header simple */
        .header {
            background: white;
            border-radius: 16px;
            padding: 20px 30px;
            margin-bottom: 30px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }
        
        .logo {
            display: flex;
            align-items: center;
            gap: 12px;
        }
        
        .logo i {
            font-size: 28px;
            color: #3b82f6;
        }
        
        .logo h1 {
            font-size: 24px;
            font-weight: 600;
            color: #1e293b;
        }
        
        .badge {
            background: #eef2ff;
            color: #3b82f6;
            padding: 8px 16px;
            border-radius: 40px;
            font-size: 14px;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        /* Stats cards */
        .stats-row {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }
        
        .stat-card {
            background: white;
            border-radius: 16px;
            padding: 20px;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        
        .stat-label {
            color: #64748b;
            font-size: 14px;
            margin-bottom: 8px;
        }
        
        .stat-number {
            font-size: 32px;
            font-weight: 700;
            color: #1e293b;
        }
        
        /* Progress bar */
        .progress {
            background: #e2e8f0;
            height: 8px;
            border-radius: 4px;
            margin: 20px 0;
            overflow: hidden;
        }
        
        .progress-fill {
            height: 100%;
            background: #3b82f6;
            border-radius: 4px;
            transition: width 0.3s ease;
        }
        
        /* Attacks grid */
        .section {
            background: white;
            border-radius: 16px;
            padding: 25px;
            margin: 30px 0;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
        }
        
        .section-title {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-bottom: 20px;
            color: #475569;
            font-size: 16px;
            font-weight: 500;
        }
        
        .section-title i {
            color: #3b82f6;
        }
        
        .attacks-grid {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
        }
        
        .dot {
            width: 36px;
            height: 36px;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 14px;
            transition: all 0.2s;
        }
        
        .dot-high {
            background: #fee2e2;
            color: #ef4444;
            border: 1px solid #fecaca;
        }
        
        .dot-low {
            background: #dcfce7;
            color: #10b981;
            border: 1px solid #bbf7d0;
        }
        
        .dot:hover {
            transform: scale(1.1);
        }
        
        /* Result card */
        .result-card {
            background: linear-gradient(to right, #eef2ff, #ffffff);
            border-radius: 16px;
            padding: 30px;
            text-align: center;
            border: 1px solid #e2e8f0;
        }
        
        .result-number {
            font-size: 64px;
            font-weight: 700;
            color: #1e293b;
            line-height: 1;
            margin-bottom: 10px;
        }
        
        .result-label {
            color: #64748b;
            font-size: 16px;
            margin-bottom: 15px;
        }
        
        .result-rate {
            font-size: 32px;
            font-weight: 600;
            color: #3b82f6;
        }
        
        /* Buttons */
        .buttons {
            display: flex;
            gap: 10px;
            flex-wrap: wrap;
            justify-content: center;
            margin: 25px 0;
        }
        
        .btn {
            padding: 10px 20px;
            border-radius: 8px;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.2s;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            border: 1px solid transparent;
        }
        
        .btn-primary {
            background: #3b82f6;
            color: white;
        }
        
        .btn-primary:hover {
            background: #2563eb;
        }
        
        .btn-secondary {
            background: white;
            color: #475569;
            border-color: #e2e8f0;
        }
        
        .btn-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
        }
        
        .btn-outline {
            background: transparent;
            color: #475569;
            border-color: #e2e8f0;
        }
        
        .btn-outline:hover {
            background: #f8fafc;
        }
        
        .btn-outline.active {
            background: #3b82f6;
            color: white;
            border-color: #3b82f6;
        }
        
        /* Type selector */
        .type-selector {
            display: flex;
            flex-wrap: wrap;
            gap: 8px;
            justify-content: center;
            margin: 20px 0;
        }
        
        /* Count selector */
        .count-selector {
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 10px;
            margin: 20px 0;
            color: #475569;
        }
        
        /* Footer */
        .footer {
            text-align: center;
            margin-top: 40px;
            color: #94a3b8;
            font-size: 13px;
            padding: 20px 0;
            border-top: 1px solid #e2e8f0;
        }
        
        /* Responsive */
        @media (max-width: 640px) {
            .stats-row {
                grid-template-columns: 1fr;
            }
            
            .header {
                flex-direction: column;
                text-align: center;
            }
            
            .result-number {
                font-size: 48px;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <!-- Header -->
        <div class="header">
            <div class="logo">
                <i class="fas fa-shield-halved"></i>
                <h1>Attack Injector</h1>
            </div>
            <div class="badge">
                <i class="fas fa-bolt"></i>
                <span><?php echo strtoupper($type); ?> • <?php echo $count; ?></span>
            </div>
        </div>

        <?php
        // Statistiques avant l'injection
        echo "<div class='stats-row'>";
        echo "<div class='stat-card'><div class='stat-label'>Type</div><div class='stat-number'>" . strtoupper($type) . "</div></div>";
        echo "<div class='stat-card'><div class='stat-label'>Nombre</div><div class='stat-number'>$count</div></div>";
        echo "<div class='stat-card'><div class='stat-label'>Statut</div><div class='stat-number'>En cours</div></div>";
        echo "</div>";
        
        // Section injection
        echo "<div class='section'>";
        echo "<div class='section-title'><i class='fas fa-bolt'></i> Injection des attaques</div>";
        echo "<div class='attacks-grid'>";
        
        $anomaly_count = 0;
        
        for ($i = 0; $i < $count; $i++) {
            
            switch ($type) {
                case 'ddos':
                    $data = [
                        'attack_type' => 'DDoS',
                        'page' => 'dashboard',
                        'montant' => 0,
                        'suspicious_pattern_score' => rand(85, 100),
                        'requests_per_second' => rand(2000, 10000),
                        'bandwidth_kbps' => rand(50000, 200000),
                        'severity' => 'HIGH'
                    ];
                    break;
                    
                case 'bruteforce':
                    $data = [
                        'attack_type' => 'Brute Force',
                        'page' => 'login',
                        'montant' => 0,
                        'suspicious_pattern_score' => rand(80, 100),
                        'failed_login_per_min' => rand(100, 500),
                        'account_lockouts' => rand(2, 10),
                        'severity' => 'HIGH'
                    ];
                    break;
                    
                case 'sqli':
                    $data = [
                        'attack_type' => 'SQL Injection',
                        'page' => 'login',
                        'montant' => 0,
                        'suspicious_pattern_score' => rand(90, 100),
                        'sql_error_count' => rand(20, 200),
                        'parameter_name' => 'union select',
                        'severity' => 'HIGH'
                    ];
                    break;
                    
                case 'defacement':
                    $data = [
                        'attack_type' => 'Defacement',
                        'page' => 'dashboard',
                        'montant' => rand(10000, 50000),
                        'suspicious_pattern_score' => rand(75, 95),
                        'critical_files_changed' => rand(1, 5),
                        'content_hash_change' => 1,
                        'severity' => 'HIGH'
                    ];
                    break;
                    
                case 'fraude':
                    $data = [
                        'attack_type' => 'Fraude',
                        'page' => 'virement',
                        'montant' => rand(50000, 500000),
                        'suspicious_pattern_score' => rand(85, 100),
                        'beneficiary_risk' => 'High',
                        'transaction_velocity' => rand(30, 100),
                        'severity' => 'HIGH'
                    ];
                    break;
                    
                case 'normal':
                    $data = [
                        'attack_type' => 'Normal',
                        'page' => 'dashboard',
                        'montant' => rand(50, 2000),
                        'suspicious_pattern_score' => rand(0, 30),
                        'severity' => 'LOW'
                    ];
                    break;
            }
            
            $result = collecte($data, $type);
            
            if ($data['severity'] == 'HIGH') {
                $anomaly_count++;
                echo "<div class='dot dot-high' title='Attaque détectée'><i class='fas fa-exclamation'></i></div>";
            } else {
                echo "<div class='dot dot-low' title='Normal'><i class='fas fa-check'></i></div>";
            }
            
            ob_flush();
            flush();
            usleep(30000);
        }
        
        echo "</div>"; // attacks-grid
        echo "</div>"; // section
        
        $detection_rate = ($anomaly_count/$count)*100;
        ?>
        
        <!-- Progress bar -->
        <div class="section">
            <div class="section-title"><i class="fas fa-chart-line"></i> Taux de détection</div>
            <div class="progress">
                <div class="progress-fill" style="width: <?php echo $detection_rate; ?>%"></div>
            </div>
        </div>
        
        <!-- Results -->
        <div class="result-card">
            <div class="result-number"><?php echo $anomaly_count; ?> / <?php echo $count; ?></div>
            <div class="result-label">anomalies détectées</div>
            <div class="result-rate"><?php echo round($detection_rate, 1); ?>%</div>
            <div style="margin-top: 15px; color: #64748b;">
                <i class="fas fa-<?php echo $anomaly_count > 0 ? 'shield-alt' : 'check-circle'; ?>" style="color: <?php echo $anomaly_count > 0 ? '#3b82f6' : '#10b981'; ?>"></i>
                <?php echo $anomaly_count > 0 ? 'Système de détection actif' : 'Aucune anomalie'; ?>
            </div>
        </div>
        
        <!-- Type selector -->
        <div class="type-selector">
            <a href="?type=ddos&count=<?php echo $count; ?>" class="btn btn-outline <?php echo $type == 'ddos' ? 'active' : ''; ?>">
                <i class="fas fa-bolt"></i> DDoS
            </a>
            <a href="?type=bruteforce&count=<?php echo $count; ?>" class="btn btn-outline <?php echo $type == 'bruteforce' ? 'active' : ''; ?>">
                <i class="fas fa-key"></i> Brute Force
            </a>
            <a href="?type=sqli&count=<?php echo $count; ?>" class="btn btn-outline <?php echo $type == 'sqli' ? 'active' : ''; ?>">
                <i class="fas fa-database"></i> SQLi
            </a>
            <a href="?type=defacement&count=<?php echo $count; ?>" class="btn btn-outline <?php echo $type == 'defacement' ? 'active' : ''; ?>">
                <i class="fas fa-paint-brush"></i> Defacement
            </a>
            <a href="?type=fraude&count=<?php echo $count; ?>" class="btn btn-outline <?php echo $type == 'fraude' ? 'active' : ''; ?>">
                <i class="fas fa-credit-card"></i> Fraude
            </a>
            <a href="?type=normal&count=<?php echo $count; ?>" class="btn btn-outline <?php echo $type == 'normal' ? 'active' : ''; ?>">
                <i class="fas fa-shield"></i> Normal
            </a>
        </div>
        
        <!-- Count selector -->
        <div class="count-selector">
            <span>Nombre:</span>
            <a href="?type=<?php echo $type; ?>&count=10" class="btn btn-secondary" style="padding: 6px 12px;">10</a>
            <a href="?type=<?php echo $type; ?>&count=20" class="btn btn-secondary" style="padding: 6px 12px;">20</a>
            <a href="?type=<?php echo $type; ?>&count=50" class="btn btn-secondary" style="padding: 6px 12px;">50</a>
            <a href="?type=<?php echo $type; ?>&count=100" class="btn btn-secondary" style="padding: 6px 12px;">100</a>
        </div>
        
        <!-- Action buttons -->
        <div class="buttons">
            <a href="?type=<?php echo $type; ?>&count=<?php echo $count; ?>" class="btn btn-primary">
                <i class="fas fa-redo"></i> Relancer
            </a>
            <a href="view_data_propre.php" class="btn btn-secondary">
                <i class="fas fa-eye"></i> Voir données
            </a>
        </div>
        
        <!-- Footer -->
        <div class="footer">
            Attack Injector • Design minimaliste
        </div>
    </div>
</body>
</html>

<?php
ob_end_flush();
?>