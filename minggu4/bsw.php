<?php
require_once 'mhs.php';

class beasiswa extends Mahasiswa {
    private $ipk;
    private $jenisBeasiswa;

    public function __construct($id = null, $nama = null, $nim = null, $jurusan = null, $email = null, $foto = null, $ipk = null, $jenisBeasiswa = null) {
        parent::__construct($id, $nama, $nim, $jurusan, $email, $foto);
        $this->ipk = $ipk;
        $this->jenisBeasiswa = $jenisBeasiswa;
    }

    public function setIpk($ipk) {
        $this->ipk = $ipk;
        if (!empty($ipk) && (!is_numeric($ipk) || $ipk < 0 || $ipk > 4)) {
            throw new Exception("IPK harus berupa angka antara 0 dan 4.");
        }
    }

    public function setJenisBeasiswa($jenisBeasiswa) {
        $this->jenisBeasiswa = $jenisBeasiswa;
        if (!empty($jenisBeasiswa) && !is_string($jenisBeasiswa)) {
            throw new Exception("Jenis Beasiswa harus berupa string.");
        }
    }

    public function getIpk() {
        return $this->ipk;
    }

    public function getJenisBeasiswa() {
        return $this->jenisBeasiswa;
    }

    public function tampilkanBeasiswa() {
        $this->tampilkanMahasiswa();
        echo "IPK          : " . $this->ipk . "<br>";
        echo "Jenis Beasiswa: " . $this->jenisBeasiswa . "<br><hr>";
    }
}
?>