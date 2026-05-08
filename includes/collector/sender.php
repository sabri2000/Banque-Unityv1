<?php
// includes/collector/sender.php
class CyberShieldSender {
    private static $api_url = 'http://127.0.0.1:5000/predict';
    
    public static function send($data) {
        $ch = curl_init(self::$api_url);
        curl_setopt($ch, CURLOPT_POST, 1);
        curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Content-Type: application/json']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 2);
        
        $response = curl_exec($ch);
        $http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        
        if ($http_code === 200) {
            return ['success' => true, 'data' => json_decode($response, true)];
        }
        return ['success' => false, 'data' => ['risk_level' => 'LOW', 'is_anomaly' => false]];
    }
}
?>