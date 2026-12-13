<?php
class Pesanan {
    private $menu;
    private $jumlah;
    private $jenis;

    public function __construct(Menu $menu, $jumlah, $jenis) {
        $this->menu = $menu;
        $this->jumlah = $jumlah;
        $this->jenis = $jenis;
    }

    public function getSubtotal() {
        return $this->menu->getHarga() * $this->jumlah;
    }

    public function getDiskon() {
        if ($this->getSubtotal() >= 50000) {
            return $this->getSubtotal() * 0.1;
        }
        return 0;
    }

    public function getBiayaTambahan() {
        switch ($this->jenis) {
            case "antar":
                return 10000;
            case "bungkus":
                return 2000;
            default:
                return 0; // makan di tempat
        }
    }

    public function getTotal() {
        return $this->getSubtotal() - $this->getDiskon() + $this->getBiayaTambahan();
    }

    public function getKembalian($bayar) {
        return $bayar - $this->getTotal();
    }
}