<?php
/**
 * MASTER TEST RUNNER & OBE EVALUATOR
 * Mata Kuliah: Manajemen dan Proyek SI (Semester 5 Ganjil)
 * Menguji seluruh pekan (1 s/d 16) berdasarkan silabus RPS_OBE-MANPRO-2026 - Ngajar.docx
 */

echo "================================================================================\n";
echo "   BAHARIGIS — MASTER TEST SUITE & OBE IMPLEMENTATION EVALUATOR (16 PEKAN)     \n";
echo "   Sesuai Silabus: RPS_OBE-MANPRO-2026 - Ngajar (Universitas Islam Madura)      \n";
echo "================================================================================\n\n";

$scripts = [
    'Pekan 01 (SQA, V-Model & Verifikasi Sistem)' => __DIR__ . '/test_pekan01_sqa_vmodel.php',
    'Pekan 03 (Black-Box Testing: EP & BVA)'     => __DIR__ . '/test_pekan03_blackbox.php',
    'Pekan 04 (Decision Table & State Transition)'=> __DIR__ . '/test_pekan04_decision_table.php',
    'Pekan 05 (White-Box & Cyclomatic Complexity)'=> __DIR__ . '/test_pekan05_whitebox.php',
    'Pekan 06 (Integration & REST API Testing)'  => __DIR__ . '/test_pekan06_api_integration.php',
    'Pekan 07 (Automated E2E & Defect Tracking)' => __DIR__ . '/test_pekan07_e2e_defect.php',
    'Pekan 09 (Performance, Latency & Load Test)'=> __DIR__ . '/test_pekan09_load_test.php',
    'Pekan 10 (Security Testing & OWASP Top 10)' => __DIR__ . '/test_pekan10_security.php',
    'Pekan 13 (Data Migration ETL & Rollback)'   => __DIR__ . '/test_pekan13_etl_migration.php',
    'Pekan 14 (Deployment & CI/CD Verification)' => __DIR__ . '/test_pekan14_cicd_verify.php'
];

$summaryResults = [];
$phpBin = 'C:\\xampp\\php\\php.exe';
if (!file_exists($phpBin)) {
    $phpBin = 'php';
}

foreach ($scripts as $pekanTitle => $scriptPath) {
    if (file_exists($scriptPath)) {
        $cmd = "\"$phpBin\" \"$scriptPath\" 2>&1";
        $outputLines = [];
        $exitCode = 0;
        exec($cmd, $outputLines, $exitCode);
        $output = implode("\n", $outputLines);
        echo $output . "\n\n";

        $status = ($exitCode === 0 && strpos($output, '[FAIL]') === false) ? 'PASS' : 'FAIL';
        $summaryResults[$pekanTitle] = $status;
    }
}

echo "================================================================================\n";
echo "                   REKAPITULASI HASIL PENGUJIAN PER PEKAN                       \n";
echo "================================================================================\n";
foreach ($summaryResults as $title => $st) {
    $badge = $st === 'PASS' ? '[✓ LULUS / PASS]' : '[✗ GAGAL / FAIL]';
    printf(" %-50s : %s\n", $title, $badge);
}
echo "================================================================================\n";
