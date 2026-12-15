<?php
require_once "Koleksi.php";

// Class child
class Buku extends Koleksi
{
    public static $jumlahDibuat = 0;
    private $penulis;

    public function __construct($judul, $penulis)
    {
        parent::__construct($judul);
        $this->penulis = $penulis;
        self::$jumlahDibuat++;
    }

    public static function getJumlahDibuat()
    {
        return self::$jumlahDibuat;
    }

    public function info()
    {
        return parent::info() . ", Penulis: " . $this->penulis;
    }
}
