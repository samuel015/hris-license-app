<?php
require __DIR__ . '/bootstrap.php';
$data = [
  ['No','Nama'],
  [1,'Samuel'],
];
$meta = ['Unit Test' => 'OK'];
$bin = ExportHelper::downloadExcel('unit-test.xlsx','Test Export',$data,$meta,true);
