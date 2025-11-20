<?php

namespace App\Models;

use CodeIgniter\Model;

class ContactModel extends Model
{
    protected $table = 'contacts';
    protected $primaryKey = 'id';
    protected $allowedFields = ['name', 'email', 'subject', 'message', 'submitted_at'];
    protected $useTimestamps = false;
    
    protected $validationRules = [
        'name' => 'required|min_length[3]|max_length[100]',
        'email' => 'required|valid_email|max_length[150]',
        'message' => 'required|min_length[10]',
    ];
    
    protected $validationMessages = [
        'name' => [
            'required' => 'Nama harus diisi.',
            'min_length' => 'Nama minimal 3 karakter.',
            'max_length' => 'Nama maksimal 100 karakter.',
        ],
        'email' => [
            'required' => 'Email harus diisi.',
            'valid_email' => 'Format email tidak valid.',
            'max_length' => 'Email maksimal 150 karakter.',
        ],
        'message' => [
            'required' => 'Pesan harus diisi.',
            'min_length' => 'Pesan minimal 10 karakter.',
        ],
    ];
    
    public function saveContact($data)
    {
        $data['submitted_at'] = date('Y-m-d H:i:s');
        return $this->insert($data);
    }
}