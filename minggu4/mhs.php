<?php
class Mahasiswa {
    protected $id, $nama, $nim, $jurusan, $email, $foto;

    public function __construct($id = null, $nama = null, $nim = null, $jurusan = null, $email = null, $foto = null) {
        $this->id = $id;
        $this->nama = $nama;
        $this->nim = $nim;
        $this->jurusan = $jurusan;
        $this->email = $email;
        $this->foto = $foto;
    }

    public function setId($id) {
        $this->id = $id;
    }

    public function getId() {
        return $this->id;
    }

    public function setNama($nama) {
        $this->nama = $nama;
        if (!empty($nama) && !is_string($nama)) {
            throw new Exception("Nama harus berupa string.");
        }
    }

    public function getNama() {
        return $this->nama;
    }

    public function setNim($nim) {
        $this->nim = $nim;
        if (!empty($nim) && !is_string($nim)) {
            throw new Exception("NIM harus berupa string.");
        }
    }

    public function getNim() {
        return $this->nim;
    }

    public function setJurusan($jurusan) {
        $this->jurusan = $jurusan;
        if (!empty($jurusan) && !is_string($jurusan)) {
            throw new Exception("Jurusan harus berupa string.");
        }
    }

    public function getJurusan() {
        return $this->jurusan;
    }

    public function setEmail($email) {
        $this->email = $email;
        if (!empty($email) && !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception("Email tidak valid.");
        }
    }

    public function getEmail() {
        return $this->email;
    }

    public function setFoto($foto) {
        $this->foto = $foto;
    }

    public function getFoto() {
        return $this->foto;
    }

    public function tampilkanMahasiswa() {
        echo "ID     : " . $this->id . "<br>";
        echo "Nama   : " . $this->nama . "<br>";
        echo "NIM    : " . $this->nim . "<br>";
        echo "Jurusan: " . $this->jurusan . "<br>";
        echo "Email  : " . $this->email . "<br>";
        echo "Foto   : " . "<br> <img src='img/" . $this->foto . "' width='150'><br><hr>";
    }
}
?>