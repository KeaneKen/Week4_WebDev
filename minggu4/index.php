<?php
require_once 'mhs.php';
require_once 'bsw.php';
require_once 'kls.php';

$mhs1 = new beasiswa(1, "Ken", "123456", "Teknik Informatika", "ken@email.com", "ken.jpg", 3.5, "Gold");

$mhs2 = new beasiswa();
$mhs2->setId(2);
$mhs2->setNama("Edi");
$mhs2->setNim("654321");
$mhs2->setJurusan("Sistem Informasi");
$mhs2->setEmail("edi@email.com");
$mhs2->setFoto("edi.jpg");
$mhs2->setIpk(3.8);
$mhs2->setJenisBeasiswa("Ruby");

$kelas1 = new Kelas("605", $mhs1);
$kelas2 = new Kelas("606", $mhs2);

$kelas1->tampilkanKelas();
$kelas2->tampilkanKelas();
?>