<?php

namespace App\Models;

use CodeIgniter\Model;

class SimpleModel extends Model
{
    /**
     * Insert record into table
     *
     * @param string $table Table name
     * @param array $data Data to insert
     * @return int Insert ID
     */
    public function insertRecord($table, $data)
    {
        $this->db->table($table)->insert($data);
        return $this->db->insertID();
    }

    /**
     * Update record in table
     *
     * @param string $table Table name
     * @param int $id Record ID
     * @param array $data Data to update
     * @return bool Success status
     */
    public function updateRecord($table, $id, $data)
    {
        $this->db->table($table)
                    ->where('id', $id)
                    ->update($data);
        return $this->db->affectedRows() > 0;
    }

    /**
     * Fetch single record by ID
     *
     * @param string $table Table name
     * @param int $id Record ID
     * @return array|null Record data
     */
    public function fetchRecord($table, $id)
    {
        return $this->db->table($table)
                    ->where('id', $id)
                    ->get()
                    ->getRowArray();
    }

    /**
     * Fetch all records from table
     *
     * @param string $table Table name
     * @param array $conditions Optional WHERE conditions
     * @param int $limit Optional limit
     * @param int $offset Optional offset
     * @return array Records
     */
    public function fetchRecords($table, $conditions = [], $limit = null, $offset = 0)
    {
        $query = $this->db->table($table);
        
        if (!empty($conditions)) {
            $query->where($conditions);
        }
        
        if ($limit !== null) {
            $query->limit($limit, $offset);
        }
        
        return $query->get()
                    ->getResultArray();
    }
}
