<?php
/**
 * FILE D'ATTENTE POUR LES DONNÉES NON ENVOYÉES
 */

class CyberShieldQueue {
    private static $queue_file = __DIR__ . '/../../logs/queue.json';
    
    /**
     * Ajoute des données à la file d'attente
     */
    public static function add($data) {
        $queue = self::load();
        $queue[] = [
            'timestamp' => time(),
            'data' => $data,
            'attempts' => 0
        ];
        self::save($queue);
    }
    
    /**
     * Récupère et tente d'envoyer les données en attente
     */
    public static function flush() {
        $queue = self::load();
        if (empty($queue)) {
            return ['sent' => 0, 'failed' => 0];
        }
        
        $new_queue = [];
        $sent = 0;
        $failed = 0;
        
        foreach ($queue as $item) {
            // Max 3 tentatives
            if ($item['attempts'] >= 3) {
                $failed++;
                continue;
            }
            
            $item['attempts']++;
            $result = CyberShieldSender::send($item['data']);
            
            if ($result['success']) {
                $sent++;
            } else {
                $new_queue[] = $item;
            }
        }
        
        self::save($new_queue);
        
        return [
            'sent' => $sent,
            'failed' => $failed,
            'remaining' => count($new_queue)
        ];
    }
    
    private static function load() {
        if (!file_exists(self::$queue_file)) {
            return [];
        }
        $content = file_get_contents(self::$queue_file);
        return json_decode($content, true) ?: [];
    }
    
    private static function save($queue) {
        file_put_contents(self::$queue_file, json_encode($queue, JSON_PRETTY_PRINT));
    }
}