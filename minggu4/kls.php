<?php
require_once 'mhs.php';

class Kelas {
    protected $ruangKelas;
    protected Mahasiswa $mahasiswa;

    public function __construct($ruangKelas = null, Mahasiswa $mahasiswa = null) {
        $this->ruangKelas = $ruangKelas;
        $this->mahasiswa = $mahasiswa;
    }

    public function setRuangKelas($ruangKelas) {
        $this->ruangKelas = $ruangKelas;
        if (!empty($ruangKelas) && !is_string($ruangKelas)) {
            throw new Exception("Ruang Kelas harus berupa string.");
        }
    }

    public function getRuangKelas() {
        return $this->ruangKelas;
    }

    public function setMahasiswa(Mahasiswa $mahasiswa) {
        $this->mahasiswa = $mahasiswa;
    }
    
    public function getMahasiswa() {
        return $this->mahasiswa;
    }

    public function tampilkanKelas() {
        echo "Ruang Kelas: " . $this->ruangKelas . "<br>";
        if ($this->mahasiswa) {
            $this->mahasiswa->tampilkanMahasiswa();
        } else {
            echo "Tidak ada mahasiswa di kelas ini.<br>";
        }
    }
}
?>