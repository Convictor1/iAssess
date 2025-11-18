<?php

namespace App\Models;

use CodeIgniter\Model;

class MessageAttachmentModel extends Model
{
    protected $table = 'message_attachments';
    protected $primaryKey = 'id';
    protected $returnType = 'array';
    protected $useTimestamps = false;
    protected $allowedFields = [
        'message_id',
        'url',
        'storage_path',
        'mime',
        'size',
        'original_name',
        'created_at',
    ];
}


