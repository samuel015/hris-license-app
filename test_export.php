<?php
require __DIR__ . '/app/Core/ExportHelper.php';
class TestEH extends ExportHelper {
    public static function build($path){
        ob_start();
        self::downloadExcel('test.xlsx','Laporan Pegawai',['No','Nama','Role'],[[1,'Samuel','HR'],[2,'Indi','Admin']],['meta'=>['Filter'=>'Semua']]);
    }
}
