<?php

namespace App\Models;

use CodeIgniter\Model;

class PropertyOwnerModel extends Model
{
    protected $table = 'property_owners';
    protected $primaryKey = 'id';
    protected $useAutoIncrement = true;
    protected $returnType = 'array';
    protected $useSoftDeletes = false;
    protected $protectFields = true;

    protected $allowedFields = [
        'name',
        'address',
        'contact_number',
        'email',
        'id_type',
        'id_number',
        'tin',
        'owner_type',
        'status'
    ];

    protected $useTimestamps = true;
    protected $dateFormat = 'datetime';
    protected $createdField = 'created_at';
    protected $updatedField = 'updated_at';

    protected $validationRules = [
        'name' => 'required|max_length[200]',
        'owner_type' => 'required|in_list[individual,corporation,government,cooperative,association]',
        'email' => 'permit_empty|valid_email|max_length[100]',
        'contact_number' => 'permit_empty|max_length[30]',
        'tin' => 'permit_empty|max_length[50]',
        'status' => 'permit_empty|in_list[active,inactive]'
    ];

    protected $validationMessages = [
        'name' => [
            'required' => 'Owner name is required',
            'max_length' => 'Owner name cannot exceed 200 characters'
        ],
        'owner_type' => [
            'required' => 'Owner type is required',
            'in_list' => 'Invalid owner type selected'
        ],
        'email' => [
            'valid_email' => 'Please provide a valid email address'
        ]
    ];

    // Get owner with their properties
    public function getWithProperties($id)
    {
        $owner = $this->find($id);
        if (!$owner) {
            return null;
        }

        $properties = $this->db->table('parcels p')
            ->select('p.*, ad.name as barangay_name')
            ->join('administrative_divisions ad', 'p.barangay_code = SUBSTRING(ad.code, -3) AND ad.type = "barangay"', 'left')
            ->where('p.owner_id', $id)
            ->where('p.status', 'active')
            ->orderBy('p.pin')
            ->get()
            ->getResultArray();

        $owner['properties'] = $properties;
        $owner['property_count'] = count($properties);
        $owner['total_area'] = array_sum(array_column($properties, 'area_sqm'));
        $owner['total_assessed_value'] = array_sum(array_column($properties, 'assessed_value'));

        return $owner;
    }

    // Search owners
    public function searchOwners($searchTerm, $filters = [])
    {
        $builder = $this->select('po.*, COUNT(p.id) as property_count, SUM(p.area_sqm) as total_area, SUM(p.assessed_value) as total_assessed_value')
            ->from('property_owners po')
            ->join('parcels p', 'po.id = p.owner_id AND p.status = "active"', 'left')
            ->where('po.status', 'active');

        if (!empty($searchTerm)) {
            $builder->groupStart()
                ->like('po.name', $searchTerm)
                ->orLike('po.address', $searchTerm)
                ->orLike('po.contact_number', $searchTerm)
                ->orLike('po.email', $searchTerm)
                ->orLike('po.tin', $searchTerm)
                ->groupEnd();
        }

        if (!empty($filters['owner_type'])) {
            $builder->where('po.owner_type', $filters['owner_type']);
        }

        return $builder->groupBy('po.id')
            ->orderBy('po.name')
            ->findAll();
    }

    // Get statistics by owner type
    public function getStatisticsByType()
    {
        return $this->db->query("
            SELECT 
                po.owner_type,
                COUNT(DISTINCT po.id) as owner_count,
                COUNT(p.id) as property_count,
                SUM(p.area_sqm) as total_area,
                SUM(p.assessed_value) as total_assessed_value,
                AVG(p.assessed_value) as avg_property_value
            FROM property_owners po
            LEFT JOIN parcels p ON po.id = p.owner_id AND p.status = 'active'
            WHERE po.status = 'active'
            GROUP BY po.owner_type
            ORDER BY property_count DESC
        ")->getResultArray();
    }

    // Get top taxpayers
    public function getTopTaxpayers($limit = 10, $year = null)
    {
        $year = $year ?: date('Y');

        return $this->db->query("
            SELECT 
                po.name,
                po.owner_type,
                po.address,
                COUNT(DISTINCT p.id) as property_count,
                SUM(p.assessed_value) as total_assessed_value,
                SUM(tp.paid_amount) as total_paid,
                ROUND((SUM(tp.paid_amount) / SUM(tp.total_amount)) * 100, 2) as payment_rate
            FROM property_owners po
            INNER JOIN parcels p ON po.id = p.owner_id AND p.status = 'active'
            LEFT JOIN tax_payments tp ON p.id = tp.parcel_id AND tp.tax_year = ?
            WHERE po.status = 'active'
            GROUP BY po.id
            ORDER BY total_paid DESC
            LIMIT ?
        ", [$year, $limit])->getResultArray();
    }

    // Get delinquent owners
    public function getDelinquentOwners($minAmount = 0)
    {
        return $this->db->query("
            SELECT 
                po.*,
                COUNT(p.id) as delinquent_properties,
                SUM(p.delinquent_amount) as total_delinquent,
                MAX(p.years_unpaid) as max_years_unpaid
            FROM property_owners po
            INNER JOIN parcels p ON po.id = p.owner_id 
            WHERE p.payment_status = 'delinquent'
            AND p.delinquent_amount >= ?
            AND p.status = 'active'
            AND po.status = 'active'
            GROUP BY po.id
            ORDER BY total_delinquent DESC
        ", [$minAmount])->getResultArray();
    }

    // Merge duplicate owners
    public function mergeDuplicates($keepId, $mergeIds)
    {
        $this->db->transStart();

        try {
            // Update all parcels to point to the kept owner
            foreach ($mergeIds as $mergeId) {
                $this->db->table('parcels')
                    ->where('owner_id', $mergeId)
                    ->update(['owner_id' => $keepId]);

                // Update parcel history
                $this->db->table('parcel_history')
                    ->where('owner_id', $mergeId)
                    ->update(['owner_id' => $keepId]);
            }

            // Delete the merged owners
            $this->whereIn('id', $mergeIds)->delete();

            $this->db->transComplete();
            return $this->db->transStatus();
        } catch (\Exception $e) {
            $this->db->transRollback();
            return false;
        }
    }

    // Find potential duplicates
    public function findPotentialDuplicates()
    {
        return $this->db->query("
            SELECT 
                po1.id as owner1_id,
                po1.name as owner1_name,
                po1.address as owner1_address,
                po2.id as owner2_id,
                po2.name as owner2_name,
                po2.address as owner2_address,
                CASE 
                    WHEN SOUNDEX(po1.name) = SOUNDEX(po2.name) THEN 'name_similar'
                    WHEN po1.tin = po2.tin AND po1.tin IS NOT NULL THEN 'same_tin'
                    WHEN po1.contact_number = po2.contact_number AND po1.contact_number IS NOT NULL THEN 'same_contact'
                    WHEN po1.email = po2.email AND po1.email IS NOT NULL THEN 'same_email'
                    ELSE 'address_similar'
                END as match_reason
            FROM property_owners po1, property_owners po2
            WHERE po1.id < po2.id
            AND po1.status = 'active' AND po2.status = 'active'
            AND (
                SOUNDEX(po1.name) = SOUNDEX(po2.name)
                OR (po1.tin = po2.tin AND po1.tin IS NOT NULL AND po1.tin != '')
                OR (po1.contact_number = po2.contact_number AND po1.contact_number IS NOT NULL AND po1.contact_number != '')
                OR (po1.email = po2.email AND po1.email IS NOT NULL AND po1.email != '')
                OR (LEVENSHTEIN(po1.address, po2.address) < 5 AND LENGTH(po1.address) > 10)
            )
            ORDER BY match_reason, po1.name
        ")->getResultArray();
    }

    // Generate owner reports
    public function generateOwnershipReport($filters = [])
    {
        $builder = $this->db->table('property_owners po')
            ->select('
                po.*,
                COUNT(p.id) as property_count,
                SUM(p.area_sqm) as total_area,
                SUM(p.assessed_value) as total_assessed_value,
                SUM(p.tax_amount) as total_tax_due,
                GROUP_CONCAT(DISTINCT ad.name) as barangays
            ')
            ->join('parcels p', 'po.id = p.owner_id AND p.status = "active"', 'left')
            ->join('administrative_divisions ad', 'p.barangay_code = SUBSTRING(ad.code, -3) AND ad.type = "barangay"', 'left')
            ->where('po.status', 'active');

        if (!empty($filters['owner_type'])) {
            $builder->where('po.owner_type', $filters['owner_type']);
        }
        if (!empty($filters['min_properties'])) {
            $builder->having('property_count >=', $filters['min_properties']);
        }
        if (!empty($filters['min_value'])) {
            $builder->having('total_assessed_value >=', $filters['min_value']);
        }

        return $builder->groupBy('po.id')
            ->orderBy('total_assessed_value', 'DESC')
            ->get()
            ->getResultArray();
    }
}