<?php

namespace App\Models;

use CodeIgniter\Model;

class CommonModel extends Model
{
    /**
     * Get all records from a table
     *
     * @param string $table Table name
     * @return array
     */
    public function getAllRecords($table)
    {
        return $this->db->table($table)
                    ->orderBy('id', 'DESC')
                    ->get()
                    ->getResultArray();
    }

    /**
     * Get record by ID
     *
     * @param string $table Table name
     * @param int $id Record ID
     * @return array|null
     */
    public function getRecordById($table, $id)
    {
        return $this->db->table($table)
                    ->where('id', $id)
                    ->get()
                    ->getRowArray();
    }

   public function getRecordByTable($table)
    {
        $row = $this->db->table('componant_common')
            ->where('table', $table)
            ->get()
            ->getRowArray();

        // ✅ If data exists → decode JSON
        if ($row && !empty($row['data'])) {
            $row['data'] = json_decode($row['data'], true) ?? [];
        } else {
            $row['data'] = [];
        }

        return $row['data'];
    }

    public function saveComponentData($table, $data)
    {
        // Convert array/object → JSON
        $jsonData = json_encode($data);

        // Check if record exists
        $existing = $this->db->table('componant_common')
            ->where('table', $table)
            ->get()
            ->getRowArray();

        if ($existing) {
            // ✅ Update
            return $this->db->table('componant_common')
                ->where('table', $table)
                ->update([
                    'data' => $jsonData
                ]);
        } else {
            // ✅ Insert
            return $this->db->table('componant_common')
                ->insert([
                    'table' => $table,
                    'data'  => $jsonData
                ]);
        }
    }

    /**
     * Insert record into table
     *
     * @param string $table Table name
     * @param array $data Data to insert
     * @return bool
     */
    public function insertRecord($table, $data)
    {
        $this->db->table($table)->insert($data);
        return $this->db->affectedRows() > 0;
    }

    /**
     * Insert or update record with last image upload handling
     *
     * @param string $table Table name
     * @param array $data Data to insert/update
     * @param string $tableKey Table identifier for lookup
     * @return int Record ID
     */
    public function insertOrUpdateWithImage($table, $data, $tableKey)
    {
        // Check if record exists
        $existingRecord = $this->db->table('componant_common')
                                    ->where('table', $tableKey)
                                    ->get()
                                    ->getRowArray();
        
        if ($existingRecord) {
            // Update existing record
            $this->db->table('componant_common')
                        ->where('table', $tableKey)
                        ->update($data);
            return $existingRecord['id'];
        } else {
            // Insert new record
            $this->db->table('componant_common')->insert($data);
            return $this->db->insertID();
        }
    }

    /**
     * Update record in table
     *
     * @param string $table Table name
     * @param int $id Record ID
     * @param array $data Data to update
     * @return bool
     */
    public function updateRecord($table, $id, $data)
    {
        $this->db->table($table)
                    ->where('id', $id)
                    ->update($data);
        return $this->db->affectedRows() > 0;
    }

    /**
     * Delete record from table
     *
     * @param string $table Table name
     * @param int $id Record ID
     * @return bool
     */
    public function deleteRecord($table, $id)
    {
        $this->db->table($table)
                    ->where('id', $id)
                    ->delete();
        return $this->db->affectedRows() > 0;
    }

    /**
     * Count records in table
     *
     * @param string $table Table name
     * @return int
     */
    public function countRecords($table)
    {
        return $this->db->table($table)->countAllResults();
    }

    /**
     * Get records with pagination
     *
     * @param string $table Table name
     * @param int $limit Limit per page
     * @param int $offset Offset
     * @return array
     */
    public function getRecordsWithPagination($table, $limit = 10, $offset = 0)
    {
        return $this->db->table($table)
                    ->orderBy('id', 'DESC')
                    ->limit($limit, $offset)
                    ->get()
                    ->getResultArray();
    }

    /**
     * Search records in table
     *
     * @param string $table Table name
     * @param string $column Column to search
     * @param string $keyword Search keyword
     * @return array
     */
    public function searchRecords($table, $column, $keyword)
    {
        return $this->db->table($table)
                    ->like($column, $keyword)
                    ->get()
                    ->getResultArray();
    }

    /**
     * Get table info
     *
     * @param string $table Table name
     * @return array
     */
    public function getTableInfo($table)
    {
        return $this->db->table($table)
                    ->getFieldData($this->db->getFieldData($table))
                    ->get()
                    ->getResultArray();
    }
}
