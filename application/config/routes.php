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
$route['default_controller'] = 'App';
$route['404_override'] = '';
$route['translate_uri_dashes'] = FALSE;

// Mappings for backward compatibility of old 'app/' paths to the newly separated controllers
$route['app/index'] = 'App/index';
$route['app/data_dosen'] = 'Dosen/index';
$route['app/tambah_dosen'] = 'Dosen/tambah';
$route['app/ubah_dosen'] = 'Dosen/ubah';
$route['app/hapus_dosen'] = 'Dosen/hapus';

$route['app/data_mata_kuliah'] = 'MataKuliah/index';
$route['app/tambah_mata_kuliah'] = 'MataKuliah/tambah';
$route['app/ubah_mata_kuliah'] = 'MataKuliah/ubah';
$route['app/hapus_mata_kuliah'] = 'MataKuliah/hapus';

$route['app/data_dosen_pengampu'] = 'DosenPengampu/index';
$route['app/tambah_dosen_pengampu'] = 'DosenPengampu/tambah';
$route['app/ubah_dosen_pengampu'] = 'DosenPengampu/ubah';
$route['app/hapus_dosen_pengampu'] = 'DosenPengampu/hapus';

$route['app/data_ruang'] = 'Ruang/index';
$route['app/tambah_ruang'] = 'Ruang/tambah';
$route['app/ubah_ruang'] = 'Ruang/ubah';
$route['app/hapus_ruang'] = 'Ruang/hapus';

$route['app/data_kelas'] = 'Kelas/index';
$route['app/tambah_kelas'] = 'Kelas/tambah';
$route['app/ubah_kelas'] = 'Kelas/ubah';
$route['app/hapus_kelas'] = 'Kelas/hapus';

$route['app/jadwal_kuliah'] = 'Jadwal/index';
$route['app/generate_jadwal'] = 'Jadwal/generate';
$route['app/simpan_jadwal'] = 'Jadwal/simpan';
$route['app/riwayat_jadwal'] = 'Jadwal/riwayat';
$route['app/detail_riwayat/(:any)'] = 'Jadwal/detail/$1';
$route['app/hapus_riwayat/(:any)'] = 'Jadwal/hapus_riwayat/$1';
$route['app/tambah_jadwal_detail'] = 'Jadwal/tambah_detail';
$route['app/ubah_jadwal_detail'] = 'Jadwal/ubah_detail';
$route['app/hapus_jadwal_detail'] = 'Jadwal/hapus_detail';
$route['app/ajax_check_beban_dosen'] = 'Jadwal/ajax_check_beban_dosen';
$route['app/ajax_check_bentrokan/(:any)'] = 'Jadwal/ajax_check_bentrokan/$1';

