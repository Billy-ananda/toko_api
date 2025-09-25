<?php

 namespace App\Models;

 use CodeIgniter\Model;

 class MProduk extends Model
 {
 protected $table = 'tabel_produk';
 protected $primaryKey = 'id';
 protected $allowedFields = ['kode_produk', 'nama_produk', 'harga'];
 }