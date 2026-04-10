<?php
require __DIR__ . '/bootstrap.php';
ExportHelper::downloadExcel(
    'pegawai-export-20260328.xlsx',
    'Laporan Data Pegawai',
    ['No', 'Nama', 'Divisi'],
    [
        [1, 'Samuel Pangaribuan', 'HR'],
        [2, 'Budi', 'IT'],
    ],
    [
        'meta' => ['Total Data' => '2'],
        'sheet_name' => 'Pegawai'
    ]
);
