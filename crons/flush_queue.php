<?php
/**
 * SCRIPT CRON POUR VIDER LA FILE D'ATTENTE
 * À exécuter toutes les minutes
 */

require_once __DIR__ . '/../includes/collector/init.php';

$result = CyberShieldQueue::flush();

$log = sprintf(
    "[%s] Queue flush: %d sent, %d failed, %d remaining\n",
    date('Y-m-d H:i:s'),
    $result['sent'],
    $result['failed'],
    $result['remaining']
);

file_put_contents(
    __DIR__ . '/../logs/queue_cron.log',
    $log,
    FILE_APPEND | LOCK_EX
);

echo $log;