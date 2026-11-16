<?php
/**
 * PEKAN 14: Deployment Automation & CI/CD Pipeline Verification
 * Standar: ISO/IEC/IEEE 29119 & DevOps Maturity Model
 * Memvalidasi konfigurasi pipeline CI/CD GitHub Actions dan kesiapan deployment otomatis.
 */

echo "===================================================================\n";
echo " [PEKAN 14] UJI OTOMATISASI DEPLOYMENT & VERIFIKASI PIPELINE CI/CD\n";
echo "===================================================================\n";

$workflowFile = __DIR__ . '/../.github/workflows/ci-cd.yml';
$passed = 0;
$total = 0;

function cicdAssert($desc, $cond) {
    global $passed, $total;
    $total++;
    if ($cond) {
        $passed++;
        echo "  [PASS] $desc\n";
    } else {
        echo "  [FAIL] $desc\n";
    }
}

// 1. File Workflow GitHub Actions
cicdAssert("CI/CD-1: Berkas konfigurasi workflow .github/workflows/ci-cd.yml tersedia", file_exists($workflowFile));

$content = file_get_contents($workflowFile);

// 2. Trigger Events
cicdAssert("CI/CD-2: Pipeline terpicu otomatis pada event push ke branch main/master", strpos($content, 'push:') !== false && strpos($content, 'main') !== false);
cicdAssert("CI/CD-3: Mendukung eksekusi manual via trigger workflow_dispatch", strpos($content, 'workflow_dispatch:') !== false);

// 3. Pipeline Steps & Jobs
cicdAssert("CI/CD-4: Konfigurasi runner Linux (ubuntu-latest)", strpos($content, 'runs-on: ubuntu-latest') !== false);
cicdAssert("CI/CD-5: Konfigurasi PHP 8.2 Environment dengan ekstensi PDO MySQL & SQLite", strpos($content, "php-version: '8.2'") !== false && strpos($content, 'pdo_sqlite') !== false);
cicdAssert("CI/CD-6: Tahapan Linting Sintaks PHP otomatis (php -l)", strpos($content, 'php -l') !== false);
cicdAssert("CI/CD-7: Tahapan pengujian koneksi basis data otomatis", strpos($content, 'Test Database Connection') !== false);
cicdAssert("CI/CD-8: Tahapan Smoke Test server web lokal dan pengujian REST API otomatis", strpos($content, 'Smoke Test HTTP Endpoints') !== false);
cicdAssert("CI/CD-9: Tahapan verifikasi format respons JSON menggunakan jq", strpos($content, 'jq .') !== false);

// 4. Verifikasi Badge Status CI/CD di README.md
$readmeFile = __DIR__ . '/../README.md';
$readmeContent = file_get_contents($readmeFile);
cicdAssert("CI/CD-10: Badge status build CI/CD terpasang di README.md proyek", strpos($readmeContent, 'actions/workflows/ci-cd.yml/badge.svg') !== false);

echo "\n-------------------------------------------------------------------\n";
echo " Ringkasan Pekan 14: $passed / $total verifikasi CI/CD lolos.\n";
echo " STATUS: " . ($passed === $total ? "[SEMPURNA / MEMENUHI SUB-CPMK 13]" : "[PERLU PENYESUAIAN]") . "\n";
echo "===================================================================\n";
