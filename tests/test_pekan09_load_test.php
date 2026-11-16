<?php
/**
 * PEKAN 9: Non-Functional Testing: Performance, Latency & Load Testing
 * Mengukur Throughput (req/detik), Waktu Respon Rata-rata (ms), dan Error Rate (%).
 */

echo "===================================================================\n";
echo " [PEKAN 09] UJI PERFORMA, LATENSI & LOAD TESTING (BENCHMARK KINERJA)\n";
echo "===================================================================\n";

$baseUrl = 'http://127.0.0.1:8000';
$endpoints = [
    'Portal SIG (Home)'       => '/',
    'Katalog Wisata'          => '/daftar-wisata.php',
    'Detail Spot Jumiang'     => '/detail-wisata.php?id=1',
    'REST API Data Wisata'    => '/api/wisata.php',
    'REST API Master Kategori'=> '/api/kategori.php'
];

$totalRequestsPerEndpoint = 10; // 5 endpoint x 10 = 50 total request sampling
$allPassed = true;

foreach ($endpoints as $label => $path) {
    $url = $baseUrl . $path;
    $latencies = [];
    $errors = 0;

    $startTime = microtime(true);
    for ($i = 0; $i < $totalRequestsPerEndpoint; $i++) {
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_TIMEOUT, 3);
        curl_setopt($ch, CURLOPT_FORBID_REUSE, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Connection: close']);
        $reqStart = microtime(true);
        $res = curl_exec($ch);
        $reqTime = (microtime(true) - $reqStart) * 1000;
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);

        if ($httpCode === 200) {
            $latencies[] = $reqTime;
        } else {
            $errors++;
        }
    }
    $totalDuration = microtime(true) - $startTime;

    $avgLatency = count($latencies) > 0 ? array_sum($latencies) / count($latencies) : 0;
    $minLatency = count($latencies) > 0 ? min($latencies) : 0;
    $maxLatency = count($latencies) > 0 ? max($latencies) : 0;
    $throughput = $totalRequestsPerEndpoint / ($totalDuration > 0 ? $totalDuration : 1);
    $errorRate = ($errors / $totalRequestsPerEndpoint) * 100;

    echo "\nEndpoint: $label ($path)\n";
    echo "  - Total Requests : $totalRequestsPerEndpoint req\n";
    echo "  - Throughput     : " . round($throughput, 2) . " req/detik\n";
    echo "  - Latensi Rata2  : " . round($avgLatency, 2) . " ms (Min: " . round($minLatency, 2) . " ms, Max: " . round($maxLatency, 2) . " ms)\n";
    echo "  - Error Rate     : " . round($errorRate, 2) . "%\n";

    if ($errorRate === 0.0 && $avgLatency < 500) {
        echo "  [PASS] Performa optimal (< 500ms SLA, 0% error)\n";
    } else {
        echo "  [WARN] Performa membutuhkan optimasi caching atau database index\n";
        $allPassed = false;
    }
}

// Uji Penggunaan Memori (Memory Peak Usage)
$memPeak = memory_get_peak_usage(true) / 1024 / 1024;
echo "\nKonsumsi Memori Skrip Pengujian:\n";
echo "  - Peak Memory Usage: " . round($memPeak, 2) . " MB\n";

echo "\n-------------------------------------------------------------------\n";
echo " Ringkasan Pekan 09: Pengujian performa selesai.\n";
echo " STATUS: " . ($allPassed ? "[SEMPURNA / MEMENUHI SUB-CPMK 8]" : "[PERLU OPTIMASI]") . "\n";
echo "===================================================================\n";
