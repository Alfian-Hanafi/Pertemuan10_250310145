<?php
// Class parent
class Koleksi
{
    protected $judul;
    protected $dipinjam = false;

    public function __construct($judul)
    {
        $this->judul = $judul;
    }

    public static function judulValid($judul)
    {
        return trim($judul) !== "";
    }

    public function pinjam()
    {
        $this->dipinjam = true;
    }

    public function getStatus()
    {
        return $this->dipinjam ? "Dipinjam" : "Tersedia";
    }

    public function info()
    {
        return "Judul: " . $this->judul . ", Status: " . $this->getStatus();
    }
}
