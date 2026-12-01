<?php

namespace App\Models;

use CodeIgniter\Model;

class VeiculoModel extends Model
{
    protected $table            = 'veiculos';
    protected $primaryKey       = 'id';
    protected $allowedFields    = ['marca', 'modelo', 'preco', 'cor', 'status'];
}