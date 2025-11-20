<?php

namespace App\Controllers;

use App\Models\PortfolioModel;
use App\Models\AboutModel;
use App\Models\SkillModel;

class Home extends BaseController
{
    protected $portfolioModel;
    protected $aboutModel;
    protected $skillModel;
    
    public function __construct()
    {
        $this->portfolioModel = new PortfolioModel();
        $this->aboutModel = new AboutModel();
        $this->skillModel = new SkillModel();
    }
    
    public function index()
    {
        $data = [
            'title' => 'Dikriana - Full-Stack Developer', 
            'portfolios' => $this->portfolioModel->getPortfolios(),
            'about' => $this->aboutModel->getAboutData(),
            'skills' => $this->skillModel->getSkills()
        ];
        
        return view('home/index', $data);
    }
}