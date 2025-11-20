<?php

namespace App\Controllers;

use App\Models\ContactModel;

class Contact extends BaseController
{
    protected $contactModel;
    
    public function __construct()
    {
        $this->contactModel = new ContactModel();
    }
    
    public function submit()
    {
        // Debug 1: Cek apakah method POST bekerja
        // file_put_contents(WRITEPATH . 'debug1.txt', 'Method: ' . $this->request->getMethod() . PHP_EOL, FILE_APPEND);
        
        if (!$this->request->is('post')) {
            // file_put_contents(WRITEPATH . 'debug2.txt', 'Bukan POST request' . PHP_EOL, FILE_APPEND);
            return redirect()->to('/#contact');
        }
        
        // Debug 3: Cek data POST
        $postData = $this->request->getPost();
        // file_put_contents(WRITEPATH . 'debug3.txt', 'POST Data: ' . print_r($postData, true) . PHP_EOL, FILE_APPEND);
        
        $data = [
            'name' => $this->request->getPost('name'),
            'email' => $this->request->getPost('email'),
            'subject' => $this->request->getPost('subject'),
            'message' => $this->request->getPost('message'),
        ];
        
        // Debug 4: Cek data sebelum validasi
        // file_put_contents(WRITEPATH . 'debug4.txt', 'Data sebelum validasi: ' . print_r($data, true) . PHP_EOL, FILE_APPEND);
        
        // Validasi sederhana
        $errors = [];
        if (empty($data['name'])) $errors[] = 'Nama harus diisi';
        if (empty($data['email'])) $errors[] = 'Email harus diisi';
        if (empty($data['message'])) $errors[] = 'Pesan harus diisi';
        if (!filter_var($data['email'], FILTER_VALIDATE_EMAIL)) $errors[] = 'Format email tidak valid';
        
        if (!empty($errors)) {
            // file_put_contents(WRITEPATH . 'debug5.txt', 'Validation errors: ' . print_r($errors, true) . PHP_EOL, FILE_APPEND);
            return redirect()->to('/#contact')
                ->with('errors', $errors)
                ->withInput();
        }
        
        // Debug 6: Cek sebelum save
        // file_put_contents(WRITEPATH . 'debug6.txt', 'Before save contact' . PHP_EOL, FILE_APPEND);
        
        try {
            $data['submitted_at'] = date('Y-m-d H:i:s');
            
            // Debug 7: Cek data final
            // file_put_contents(WRITEPATH . 'debug7.txt', 'Final data: ' . print_r($data, true) . PHP_EOL, FILE_APPEND);
            
            // Insert langsung ke database
            $db = \Config\Database::connect();
            $builder = $db->table('contacts');
            $result = $builder->insert($data);
            
            // Debug 8: Cek hasil insert
            // file_put_contents(WRITEPATH . 'debug8.txt', 'Insert result: ' . ($result ? 'true' : 'false') . PHP_EOL, FILE_APPEND);
            // file_put_contents(WRITEPATH . 'debug9.txt', 'DB Error: ' . $db->error() . PHP_EOL, FILE_APPEND);
            
            if ($result) {
                return redirect()->to('/#contact')
                    ->with('success', 'Pesan berhasil dikirim! Saya akan membalasnya via email.');
            } else {
                return redirect()->to('/#contact')
                    ->with('error', 'Maaf, terjadi kesalahan database. Silakan coba lagi.')
                    ->withInput();
            }
            
        } catch (\Exception $e) {
            // file_put_contents(WRITEPATH . 'debug10.txt', 'Exception: ' . $e->getMessage() . PHP_EOL, FILE_APPEND);
            return redirect()->to('/#contact')
                ->with('error', 'Terjadi kesalahan sistem: ' . $e->getMessage())
                ->withInput();
        }
    }
}