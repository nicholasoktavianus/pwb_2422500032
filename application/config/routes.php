<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/*
| -------------------------------------------------------------------------
| URI ROUTING
| -------------------------------------------------------------------------
| This file lets you re-map URI requests to specific controller functions.
|
| Typically there is a one-to-one relationship between a URL string
| and its corresponding controller class/method. The segments in a
| URL normally follow this pattern:
|
|	example.com/class/method/id/
|
| In some instances, however, you may want to remap this relationship
| so that a different class/function is called than the one
| corresponding to the URL.
|
| Please see the user guide for complete details:
|
|	https://codeigniter.com/userguide3/general/routing.html
|
| -------------------------------------------------------------------------
| RESERVED ROUTES
| -------------------------------------------------------------------------
|
| There are three reserved routes:
|
|	$route['default_controller'] = 'welcome';
|
| This route indicates which controller class should be loaded if the
| URI contains no data. In the above example, the "welcome" class
| would be loaded.
|
|	$route['404_override'] = 'errors/page_missing';
|
| This route will tell the Router which controller/method to use if those
| provided in the URL cannot be matched to a valid route.
|
|	$route['translate_uri_dashes'] = FALSE;
|
| This is not exactly a route, but allows you to automatically route
| controller and method names that contain dashes. '-' isn't a valid
| class or method name character, so it requires translation.
| When you set this option to TRUE, it will replace ALL dashes in the
| controller and method URI segments.
|
| Examples:	my-controller/index	-> my_controller/index
|		my-controller/my-method	-> my_controller/my_method
*/
$route['default_controller'] = 'dashboard';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

$route['admin'] = 'administrator/Admin_dashboard_controller/index';

$route['admin/login']  = 'administrator/admin_auth_controller/index';
$route['admin/logout'] = 'administrator/admin_auth_controller/logout';

# admin kategori
$route['admin/kategori']                = 'administrator/Kategori_controller/index';
$route['admin/kategori/tambah']         = 'administrator/Kategori_controller/tambah_kategori';
$route['admin/kategori/ubah/(:num)']    = 'administrator/Kategori_controller/ubah_kategori/$1';
$route['admin/kategori/hapus/(:num)']   = 'administrator/Kategori_controller/hapus_kategori/$1';

$route['admin/ekspedisi2422500032']                = 'administrator/ekspedisi2422500032_controller/index';
$route['admin/ekspedisi2422500032/tambah']         = 'administrator/ekspedisi2422500032_controller/tambah';
$route['admin/ekspedisi2422500032/simpan']         = 'administrator/ekspedisi2422500032_controller/simpan';
$route['admin/ekspedisi2422500032/ubah/(:num)']    = 'administrator/ekspedisi2422500032_controller/ubah/$1';
$route['admin/ekspedisi2422500032/update/(:num)']  = 'administrator/ekspedisi2422500032_controller/update/$1';
$route['admin/ekspedisi2422500032/hapus/(:num)']   = 'administrator/ekspedisi2422500032_controller/hapus/$1';

$route['admin/produk']                 = 'administrator/Produk_controller/index';
$route['admin/produk/tambah']          = 'administrator/Produk_controller/tambah_produk';
$route['admin/produk/ubah/(:num)']     = 'administrator/Produk_controller/ubah_produk/$1';
$route['admin/produk/hapus/(:num)']    = 'administrator/Produk_controller/hapus_produk/$1';
$route['admin/produk/hapus_gambar/(:num)'] = 'administrator/Produk_controller/hapus_gambar/$1';
$route['admin/produk/ganti_gambar'] = 'administrator/Produk_controller/ganti_gambar';


$route['login'] = 'pelanggan_controller/login';
$route['register'] = 'pelanggan_controller/register';
$route['logout'] = 'pelanggan_controller/logout';

$route['produk'] = 'produk_controller/detail';
$route['produk/(:num)'] = 'produk_controller/detail/$1';


$route['keranjang'] = 'keranjang_controller/index';
$route['keranjang/tambah'] = 'keranjang_controller/tambah';
$route['keranjang/ubah'] = 'keranjang_controller/ubah_keranjang';
$route['keranjang/hapus'] = 'keranjang_controller/hapus_produk_keranjang';


$route['pesanan'] = 'pesanan_controller/index';
$route['pesanan/tambah'] = 'pesanan_controller/tambah_pesanan';
