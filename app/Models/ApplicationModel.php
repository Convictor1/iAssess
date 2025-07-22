<?php

namespace App\Models;

use CodeIgniter\Model;

class ApplicationModel extends Model
{
    protected $table = 'applications';
    protected $primaryKey = 'id';

    protected $allowedFields = [
        'transaction_code',
        'transaction_type',
        'sub_transaction',
        'owner_name',
        'tax_declaration_nos',
        'title_number',
        'unit_no',
        'lot_no',
        'block_no',
        'street',
        'location',
        'barangay',
        'cert_types',
        'cert_copies',
        'traceback_year',
        'names_to_search',
        'requestor_name',
        'requestor_address',
        'contact_number',
        'email_address',
        'purpose',
        'requirements',
        'status',
        'rating',
        'remarks',
        'created_at',
        'processed_at',
        'ip_address',
        'user_agent'
    ];

    protected $useTimestamps = false; // Set to true if you want CodeIgniter to manage created_at/updated_at

    // Custom method to get by transaction code
    public function getByTransactionCode($code)
    {
        return $this->where('transaction_code', $code)->first();
    }
}
