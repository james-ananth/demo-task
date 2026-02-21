<?php

namespace App\Models;

use CodeIgniter\Model;

class users extends Model
{
    protected $table            = 'tbl_customers';
    protected $primaryKey       = 'id';
    protected $useAutoIncrement = true;
    protected $returnType       = 'array';
    protected $useSoftDeletes   = false;
    protected $protectFields    = true;
    protected $allowedFields    = [];

    protected bool $allowEmptyInserts = false;
    protected bool $updateOnlyChanged = true;

    protected array $casts = [];
    protected array $castHandlers = [];

    // Dates
    protected $useTimestamps = false;
    protected $dateFormat    = 'datetime';
    protected $createdField  = 'created_at';
    protected $updatedField  = 'updated_at';
    protected $deletedField  = 'deleted_at';

    // Validation
    protected $validationRules      = [];
    protected $validationMessages   = [];
    protected $skipValidation       = false;
    protected $cleanValidationRules = true;

    // Callbacks
    protected $allowCallbacks = true;
    protected $beforeInsert   = [];
    protected $afterInsert    = [];
    protected $beforeUpdate   = [];
    protected $afterUpdate    = [];
    protected $beforeFind     = [];
    protected $afterFind      = [];
    protected $beforeDelete   = [];
    protected $afterDelete    = [];


    public function getCustomers()
    {
        $builder = $this->db->table('tbl_customers');

        $query = $builder->limit(10)->get();
        return $query->getResultArray();
    }

    public function searchCustomers($keyword)
    {
        try {
            if (empty($keyword)) {
                throw new \InvalidArgumentException('Keyword cannot be empty');
            } else {
                $keyword = trim($keyword);
                $builder = $this->db->table('tbl_customers');
                $builder->like('first_name', $keyword);
                $builder->orLike('last_name', $keyword);
                $builder->orLike('city', $keyword);
                $builder->orLike('country', $keyword);
                $query = $builder->get();
                return $query->getResultObject();
            }
        } catch (\InvalidArgumentException $e) {
            throw new \Exception($e->getMessage());
        }
    }
}
