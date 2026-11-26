<?php
/**
 * Seeder Data Dummy Komprehensif untuk SIKASA (sikasa_ppsi)
 * Jalankan file ini melalui terminal: php seed_dummy_data.php
 */
require_once __DIR__ . '/backend/config/database.php';

try {
    $db = getDB();
    echo "=== MEMULAI GENERASI DATA DUMMY SIKASA ===\n";
    $db->beginTransaction();

    // 1. DATA SISWA BARU (40 Siswa Baru)
    $namaSiswaList = [
        // Siswa Kelas 7 (Kelas id 1 - 7)
        ['Aditya Pratama Putra', 'L', '2013-03-15', '081234567801', 'Surabaya', 'Jl. Ketintang Baru No. 12', 'Bambang Supriyanto', 'PNS Guru', 'Sri Wahyuni', 'Ibu Rumah Tangga', 1],
        ['Anindya Putri Kirana', 'P', '2013-05-20', '081234567802', 'Malang', 'Jl. Ijen Boulevard No. 45', 'Dwi Cahyono', 'Wiraswasta', 'Endang Lestari', 'Karyawan Swasta', 1],
        ['Bagas Arya Maulana', 'L', '2013-07-11', '081234567803', 'Surabaya', 'Jl. Rungkut Asri No. 8', 'Agus Prasetyo', 'Karyawan BUMN', 'Rini Astuti', 'Guru', 2],
        ['Clarissa Bella Aurelia', 'P', '2013-02-28', '081234567804', 'Sidoarjo', 'Jl. Pahlawan No. 23', 'Hendra Wijaya', 'Dokter', 'dr. Natalia Kusuma', 'Dokter', 2],
        ['Dimas Danuarta', 'L', '2013-09-09', '081234567805', 'Surabaya', 'Jl. Gubeng Kertajaya No. 17', 'Suprapto', 'Wiraswasta', 'Siti Maryam', 'Ibu Rumah Tangga', 3],
        ['Elvira Rosa Devina', 'P', '2013-01-14', '081234567806', 'Surabaya', 'Jl. Manyar Kertoarjo No. 5', 'Rudi Hartono', 'Arsitek', 'Dewi Sartika', 'PNS', 3],
        ['Farrel Alvaro Ramadhan', 'L', '2013-08-22', '081234567807', 'Gresik', 'Jl. Veteran No. 90', 'Ahmad Fauzi', 'Karyawan Swasta', 'Nurul Hidayah', 'Perawat', 4],
        ['Gisella Cindy Renata', 'P', '2013-11-03', '081234567808', 'Surabaya', 'Jl. Dharmahusada No. 34', 'Santoso', 'Pedagang', 'Lina Marlina', 'Ibu Rumah Tangga', 4],
        ['Hafizh Ilham Pratama', 'L', '2013-04-18', '081234567809', 'Surabaya', 'Jl. Wonokromo No. 67', 'Irwan Syahputra', 'PNS', 'Fatmawati', 'Guru', 5],
        ['Indah Permata Sari', 'P', '2013-06-30', '081234567810', 'Malang', 'Jl. Soekarno Hatta No. 88', 'Surya Saputra', 'Dosen', 'Ratna Juwita', 'Dosen', 5],
        ['Jonathan Bryan Lee', 'L', '2013-10-12', '081234567811', 'Surabaya', 'Jl. Mayjend Sungkono No. 102', 'David Lee', 'Wiraswasta', 'Susanti Tan', 'Wiraswasta', 6],
        ['Kezia Amelia Santoso', 'P', '2013-12-05', '081234567812', 'Surabaya', 'Jl. Raya Darmo No. 55', 'Budi Santoso', 'Manajer Operasional', 'Maria Ulfa', 'Ibu Rumah Tangga', 7],
        ['Lukman Hakim Azzam', 'L', '2013-03-25', '081234567813', 'Surabaya', 'Jl. Barata Jaya No. 41', 'Mukhlis Hakim', 'PNS', 'Aisyah Putri', 'Bidan', 7],

        // Siswa Kelas 8 (Kelas id 8 - 14)
        ['Maulana Yusuf Habibie', 'L', '2012-04-10', '081234567814', 'Surabaya', 'Jl. Kenjeran No. 110', 'Habibie Rahman', 'Wiraswasta', 'Khadijah', 'Pedagang', 8],
        ['Nabila Syahrani Azzahra', 'P', '2012-08-16', '081234567815', 'Sidoarjo', 'Jl. Gajah Mada No. 14', 'Syahrul Gunawan', 'PNS', 'Zahra Amelia', 'Guru', 8],
        ['Oliver Tristan Nugroho', 'L', '2012-06-21', '081234567816', 'Surabaya', 'Jl. Jemursari No. 76', 'Eko Nugroho', 'Insinyur', 'Dian Kusumawati', 'Karyawan Swasta', 9],
        ['Putri Ayu Wandira', 'P', '2012-01-08', '081234567817', 'Malang', 'Jl. Kawi No. 19', 'Wawan Darmawan', 'Wiraswasta', 'Sri Rejeki', 'Ibu Rumah Tangga', 9],
        ['Qori Rahmawati', 'P', '2012-09-19', '081234567818', 'Surabaya', 'Jl. Ngagel Jaya Selatan No. 3', 'Abdul Qodir', 'Karyawan Swasta', 'Rohmah', 'Ibu Rumah Tangga', 10],
        ['Rafi Ahmad Fauzan', 'L', '2012-05-14', '081234567819', 'Surabaya', 'Jl. Dukuh Kupang No. 88', 'Fauzi Ridwan', 'PNS', 'Halimah', 'PNS', 10],
        ['Safira Nurul Izzah', 'P', '2012-10-27', '081234567820', 'Surabaya', 'Jl. Manukan Kulon No. 42', 'Nurul Huda', 'Pedagang', 'Maimunah', 'Ibu Rumah Tangga', 11],
        ['Taufik Hidayatullah', 'L', '2012-11-15', '081234567821', 'Gresik', 'Jl. RA Kartini No. 50', 'Hidayat', 'Wiraswasta', 'Siti Aminah', 'Guru', 11],
        ['Umar Faruq Al-Banjari', 'L', '2012-02-02', '081234567822', 'Surabaya', 'Jl. Kaliondo No. 29', 'Farid Al-Banjari', 'Ustadz / Guru', 'Salma', 'Ibu Rumah Tangga', 12],
        ['Vania Cheryl Angelica', 'P', '2012-07-07', '081234567823', 'Surabaya', 'Jl. Citraland Taman Gapura No. 15', 'Anthony Gunawan', 'Pengusaha', 'Christina Melati', 'Notaris', 12],
        ['Wahyu Hidayat Kusumo', 'L', '2012-03-18', '081234567824', 'Surabaya', 'Jl. Semolowaru Elok No. 10', 'Kusumo Hadi', 'TNI / Polri', 'Retno Wulandari', 'Karyawan BUMN', 13],
        ['Xena Aurelia Maharani', 'P', '2012-12-24', '081234567825', 'Malang', 'Jl. Borobudur No. 60', 'Bambang Maharani', 'PNS', 'Yuliana', 'Apoteker', 14],
        ['Yoga Bagaskara', 'L', '2012-09-05', '081234567826', 'Sidoarjo', 'Jl. Jenggolo No. 33', 'Bagus Prasetya', 'Karyawan Swasta', 'Dewi Anggraeni', 'Ibu Rumah Tangga', 14],

        // Siswa Kelas 9 (Kelas id 15 - 21)
        ['Zahra Callista Putri', 'P', '2011-03-12', '081234567827', 'Surabaya', 'Jl. Mulyosari Prima No. 9', 'Dedy Cahyadi', 'Arsitek', 'Poppy Novita', 'Desainer Interior', 15],
        ['Aldi Firmansyah', 'L', '2011-06-25', '081234567828', 'Surabaya', 'Jl. Siwalankerto No. 120', 'Firman Utina', 'Wiraswasta', 'Neneng Hasanah', 'Pedagang', 15],
        ['Bella Saphira Maharani', 'P', '2011-08-14', '081234567829', 'Surabaya', 'Jl. Kutai No. 21', 'Maharani Suroso', 'PNS', 'Kusuma Wardhani', 'Guru', 16],
        ['Cakra Buana Sakti', 'L', '2011-01-30', '081234567830', 'Surabaya', 'Jl. Tanjungsari No. 77', 'Kuntoro Sakti', 'Karyawan Swasta', 'Kartika Sari', 'Ibu Rumah Tangga', 16],
        ['Daffa Ibnu Sina', 'L', '2011-10-08', '081234567831', 'Gresik', 'Jl. Panglima Sudirman No. 8', 'Sina Iskandar', 'Dokter Spesialis', 'drg. Maya Rosita', 'Dokter Gigi', 17],
        ['Eunike Gracia Christie', 'P', '2011-05-17', '081234567832', 'Surabaya', 'Jl. Kertajaya Indah No. 40', 'Christian Yohanes', 'Advokat', 'Grace Natalia', 'Dosen', 17],
        ['Fajar Siddiq Pratama', 'L', '2011-11-20', '081234567833', 'Surabaya', 'Jl. Perak Barat No. 62', 'Pratama Siddiq', 'Pelaut / BUMN', 'Rahmawati', 'Ibu Rumah Tangga', 18],
        ['Ghaitsa Zahira Shofa', 'P', '2011-04-04', '081234567834', 'Surabaya', 'Jl. Jagir Wonokromo No. 99', 'Hendra Shofa', 'Wiraswasta', 'Zulaikha', 'PNS', 18],
        ['Haikal Malik Ibrahim', 'L', '2011-07-29', '081234567835', 'Malang', 'Jl. MT Haryono No. 51', 'Malik Ibrahim', 'Dosen', 'dr. Fitriani', 'Dokter', 19],
        ['Intan Nur Aini', 'P', '2011-09-15', '081234567836', 'Surabaya', 'Jl. Karang Menjangan No. 16', 'Nur Hidayat', 'Karyawan BUMN', 'Aini Maskuroh', 'Guru', 19],
        ['Justin Samuel Siregar', 'L', '2011-02-11', '081234567837', 'Surabaya', 'Jl. Kusuma Bangsa No. 27', 'Samuel Siregar', 'Advokat / Pengacara', 'Marlina Simanjuntak', 'PNS', 20],
        ['Kirana Larasati Devi', 'P', '2011-12-01', '081234567838', 'Sidoarjo', 'Jl. Ahmad Yani No. 104', 'Bambang Irawan', 'Manajer Bank', 'Larasati Ayu', 'Ibu Rumah Tangga', 20],
        ['Leo Chandra Kusuma', 'L', '2011-05-09', '081234567839', 'Surabaya', 'Jl. Diponegoro No. 145', 'Chandra Wijaya', 'Wiraswasta', 'Linda Kusuma', 'Wiraswasta', 21],
        ['Meisya Amanda Putri', 'P', '2011-08-03', '081234567840', 'Surabaya', 'Jl. Kapas Krampung No. 70', 'Supardi Amanda', 'Karyawan Swasta', 'Sri Rejeki', 'Pedagang', 21]
    ];

    $stmtSiswa = $db->prepare("
        INSERT INTO siswa (no_induk, nama_siswa, tanggal_lahir, no_hp, kota, alamat, nama_ayah, pekerjaan_ayah, nama_ibu, pekerjaan_ibu, kelas_id, status, academic_status)
        VALUES (:no_induk, :nama_siswa, :tanggal_lahir, :no_hp, :kota, :alamat, :nama_ayah, :pekerjaan_ayah, :nama_ibu, :pekerjaan_ibu, :kelas_id, 'aktif', 'AKTIF')
    ");

    $stmtUser = $db->prepare("
        INSERT INTO users (nama, username, password, role, ref_id)
        VALUES (:nama, :username, :password, :role, :ref_id)
    ");

    $stmtRiwayat = $db->prepare("
        INSERT IGNORE INTO riwayat_kelas (siswa_id, kelas_id, tahun_ajaran)
        VALUES (:siswa_id, :kelas_id, :tahun_ajaran)
    ");

    $stmtOrtuSiswa = $db->prepare("
        INSERT IGNORE INTO orang_tua_siswa (parent_user_id, siswa_id)
        VALUES (:parent_user_id, :siswa_id)
    ");

    $defaultPasswordSiswa = password_hash('siswa123', PASSWORD_DEFAULT);
    $defaultPasswordOrtu = password_hash('ortu123', PASSWORD_DEFAULT);

    $nisBase = 2455667701;
    $newStudentCount = 0;

    foreach ($namaSiswaList as $idx => $s) {
        $nis = (string)($nisBase + $idx);
        $checkExist = $db->query("SELECT id FROM siswa WHERE no_induk = '$nis'")->fetchColumn();
        if ($checkExist) continue; // hindari duplikasi jika script dijalankan ulang

        $stmtSiswa->execute([
            ':no_induk' => $nis,
            ':nama_siswa' => $s[0],
            ':tanggal_lahir' => $s[2],
            ':no_hp' => $s[3],
            ':kota' => $s[4],
            ':alamat' => $s[5],
            ':nama_ayah' => $s[6],
            ':pekerjaan_ayah' => $s[7],
            ':nama_ibu' => $s[8],
            ':pekerjaan_ibu' => $s[9],
            ':kelas_id' => $s[10]
        ]);
        $studentId = $db->lastInsertId();
        $newStudentCount++;

        $parts = explode(' ', strtolower(preg_replace('/[^a-zA-Z ]/', '', $s[0])));
        $baseUser = $parts[0] . (isset($parts[1]) ? '_' . substr($parts[1], 0, 3) : '');
        $username = $baseUser;
        $counter = 1;
        while ($db->query("SELECT id FROM users WHERE username = " . $db->quote($username))->fetchColumn()) {
            $username = $baseUser . $counter;
            $counter++;
        }

        $stmtUser->execute([
            ':nama' => $s[0],
            ':username' => $username,
            ':password' => $defaultPasswordSiswa,
            ':role' => 'siswa',
            ':ref_id' => $studentId
        ]);

        $stmtRiwayat->execute([
            ':siswa_id' => $studentId,
            ':kelas_id' => $s[10],
            ':tahun_ajaran' => '2025/2026'
        ]);

        if ($s[10] >= 8 && $s[10] <= 14) {
            $stmtRiwayat->execute([
                ':siswa_id' => $studentId,
                ':kelas_id' => $s[10] - 7,
                ':tahun_ajaran' => '2024/2025'
            ]);
        } elseif ($s[10] >= 15 && $s[10] <= 21) {
            $stmtRiwayat->execute([
                ':siswa_id' => $studentId,
                ':kelas_id' => $s[10] - 7,
                ':tahun_ajaran' => '2024/2025'
            ]);
        }

        if ($idx < 15) {
            $parentUsername = 'ortu_' . $username;
            $c = 1;
            while ($db->query("SELECT id FROM users WHERE username = " . $db->quote($parentUsername))->fetchColumn()) {
                $parentUsername = 'ortu_' . $username . $c;
                $c++;
            }

            $stmtUser->execute([
                ':nama' => $s[6] . ' (Ortu ' . $s[0] . ')',
                ':username' => $parentUsername,
                ':password' => $defaultPasswordOrtu,
                ':role' => 'orang_tua',
                ':ref_id' => null
            ]);
            $parentUserId = $db->lastInsertId();

            $stmtOrtuSiswa->execute([
                ':parent_user_id' => $parentUserId,
                ':siswa_id' => $studentId
            ]);
        }
    }
    echo "1. Data Siswa: $newStudentCount siswa baru ditambahkan (total " . $db->query("SELECT COUNT(*) FROM siswa")->fetchColumn() . " siswa).\n";

    $db->commit();
    echo "\n=== PROSES SEEDER SELESAI DENGAN SUKSES! ===\n";

} catch (Exception $e) {
    if (isset($db) && $db->inTransaction()) {
        $db->rollBack();
    }
    echo "[ERROR]: " . $e->getMessage() . "\n";
}
