<?php

namespace App\Models;

use CodeIgniter\Model;

class PortfolioModel extends Model
{
    protected $table = 'portfolios';
    protected $primaryKey = 'id';
    protected $allowedFields = ['title', 'description', 'image_url', 'technologies', 'live_demo_url', 'github_url'];
    protected $useTimestamps = true;
    
    public function getPortfolios()
    {
        $portfolios = $this->findAll();
        foreach ($portfolios as &$portfolio) {
            if ($portfolio['technologies']) {
                if (!is_array($portfolio['technologies'])) {
                    $portfolio['technologies'] = json_decode($portfolio['technologies'], true);
                }
            } else {
                $portfolio['technologies'] = [];
            }
        }
        return $portfolios;
    }
}