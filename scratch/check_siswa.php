<?php
require_once __DIR__ . '/../backend/config/database.php';
$db = getDB();
$rows = $db->query("SELECT id, no_induk, nama_siswa, kelas_id, status, academic_status FROM siswa")->fetchAll();
echo "Total siswa: " . count($rows) . "\n";
foreach ($rows as $r) {
    echo "ID: {$r['id']} | NIS: {$r['no_induk']} | Nama: {$r['nama_siswa']} | Kelas: {$r['kelas_id']} | {$r['status']} | {$r['academic_status']}\n";
}
