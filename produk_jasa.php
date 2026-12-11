<?php

//panggil file propertyconstant
require_once('./Jasa.php');
require_once('./Virtualaccount.php');
require_once('./qris.php');

use PBO\Marketplace\Jasa;
use PBO\Marketplace\Virtualaccount;
use PBO\Marketplace\qris;
//object
$produk = new Jasa();

$produk->setKode('p0001')
       ->setNama('Laptop')
       ->setHarga(10000000)
       ->setStok(5);

//hasil
echo "produk: ". $produk->getNama();
echo "<br/>";

echo "harga: Rp. ". $produk->getHarga();
echo "<br/>";

echo "stok: ". $produk->getStok();
echo "<br/>";

echo "pajak: ". $produk->pajak() ."%";
echo "<br/>";
echo "<br/>";
echo "Total harga setelah pajak: Rp. ". $produk->total();

echo "<br/>";
echo "Metode Pembayaran: ". $produk->payment(new Virtualaccount());
echo "<br/>";
echo "Metode Pembayaran: ". $produk->payment(new qris());