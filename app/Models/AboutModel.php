<?php

namespace App\Models;

use CodeIgniter\Model;

class AboutModel extends Model
{
    protected $table = 'about';
    
    public function getAboutData()
    {
        // Data statis untuk Dikriana dengan semua key yang diperlukan
        return [
            'name' => 'Dikriana',
            'title' => 'Full-Stack Developer',
            'description' => 'Halo! Saya Dikriana, seorang full-stack developer yang bersemangat dalam membangun aplikasi web yang indah, fungsional, dan berpusat pada pengguna. Dengan pengalaman lebih dari 5 tahun, saya telah mengasah keterampilan saya di seluruh stack, menghidupkan ide dari konsep hingga produksi.',
            'email' => 'dikriana@ummi.ac.id',
            'photo_url' => 'https://images.unsplash.com/photo-1494790108755-2616b612b786?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=687&q=80',
            'resume_url' => '#', // Tambahkan ini
            'github_url' => '#', // Tambahkan ini
            'linkedin_url' => '#' // Tambahkan ini
        ];
    }
}