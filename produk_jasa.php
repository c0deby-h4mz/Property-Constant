<?php

require_once('./jasa.php');
require_once('./VirtualAccount.php');
require_once('./qris.php');

use Pbo\Marketplace\jasa;
use Pbo\Marketplace\VirtualAccount;
use Pbo\Marketplace\Qris;

//object
$produk = new jasa();

$produk->setKode('P0001')->setNama('Laptop')->setHarga(10000000)->setStok(5);

//hasil
echo "Produk: " . $produk->getNama();
echo "<br>";

echo "Harga: Rp." . $produk->getHarga();
echo "<br>";

echo "Stok: " . $produk->getStok();
echo "<br>";

echo "Pajak: " . $produk->pajak() ."%";
echo "<br>";
echo "<br>";
echo "Total harga setelah pajak : Rp.". $produk->total();
echo "<br>";
echo "Metode Pembayaran :". $produk->payment(new VirtualAccount());

