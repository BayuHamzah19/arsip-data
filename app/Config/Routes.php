<?php

use CodeIgniter\Router\RouteCollection;

/**
 * @var RouteCollection $routes
 */

// Home / Dashboard
$routes->get('/', 'Pendaftaran::index');
$routes->get('/user/dashboard', 'Pendaftaran::index');
$routes->get('/user/hasilseleksi', 'Pendaftaran::hasilSeleksi');

// Authentication
$routes->get('/login', 'Auth::login');
$routes->post('/login', 'Auth::doLogin');
$routes->get('/logout', 'Auth::logout');
$routes->get('/register', 'Auth::register');
$routes->post('/register', 'Auth::doRegister');

// Pendaftaran (User Side)
$routes->get('/pendaftaran/create', 'Pendaftaran::create');
$routes->post('/pendaftaran/simpan', 'Pendaftaran::store');
$routes->post('user/upload_foto/(:num)', 'User::uploadFoto/$1');

// Document Upload (User Side)
$routes->get('/updoc/upload_doc', 'UploadDocController::index');
$routes->post('/updoc/store', 'UploadDocController::store');
$routes->get('updoc/lihatdocsaya', 'UploadDocController::lihatDocSaya');

// Admin Management
$routes->group('admin', ['filter' => 'auth'], function($routes) {
    $routes->get('dashboard', 'AdminController::index');
    $routes->get('users', 'AdminController::users');
    $routes->get('daftar_users', 'AdminController::daftarUsers');
    $routes->get('user/(:num)', 'AdminController::detail/$1');
    $routes->get('detail/(:num)', 'AdminController::detail/$1');
    
    $routes->get('approve/(:num)', 'AdminController::approve/$1');
    $routes->get('reject/(:num)', 'AdminController::reject/$1');
    
    $routes->post('nilai/(:num)', 'AdminController::beriNilai/$1');
    $routes->post('nilaiCAT/(:num)', 'AdminController::simpanNilaiCAT/$1');
    $routes->post('updateNilai/(:num)', 'AdminController::updateNilai/$1');
    
    $routes->get('rekap', 'UploadDocController::rekap');
    $routes->get('rekap/export/excel', 'UploadDocController::exportExcel');
    $routes->get('rekap/export/pdf', 'UploadDocController::exportPdf');
    $routes->get('lihatdocuser/(:any)', 'UploadDocController::lihatDocUser/$1');
    $routes->get('lihat/(:segment)', 'LihatDocController::byNik/$1');
    
    $routes->post('tambahUser', 'Admin::tambahUser');
    $routes->get('/', 'Admin::index');
});

// Document Approval (Admin)
$routes->post('dokumen/approve', 'UploadDocController::setujui');

// Fallback for UserController (if needed)
$routes->group('user', ['filter' => 'auth'], function($routes) {
    $routes->get('formdata', 'UserController::formData');
    $routes->post('simpandata', 'UserController::simpanData');
    $routes->get('upload/(:num)', 'UserController::upload/$1');
    $routes->post('upload/(:num)', 'UserController::doUpload/$1');
});
