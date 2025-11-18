<?php

namespace App\Database\Migrations;

use CodeIgniter\Database\Migration;

class AddMessengerStyleReadStatus extends Migration
{
    public function up()
    {
        // Add last_read_message_id to conversation_participants
        $this->forge->addColumn('conversation_participants', [
            'last_read_message_id' => [
                'type' => 'INT',
                'constraint' => 11,
                'null' => true,
                'comment' => 'Last message ID read by this user in this conversation'
            ]
        ]);

        // Add unread_count to conversations
        $this->forge->addColumn('conversations', [
            'unread_count' => [
                'type' => 'INT',
                'constraint' => 11,
                'default' => 0,
                'comment' => 'Cached unread message count for performance'
            ]
        ]);

        // Update messages status enum to include delivered/read
        $this->forge->modifyColumn('messages', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['sent', 'delivered', 'read', 'unsent', 'failed'],
                'default' => 'sent',
                'comment' => 'Message delivery and read status'
            ]
        ]);

        // Add indexes for better performance
        $this->forge->addKey('conversation_participants', 'last_read_message_id', false, false, 'conversation_participants');
        $this->forge->addKey('conversations', 'unread_count', false, false, 'conversations');
    }

    public function down()
    {
        // Remove the added columns
        $this->forge->dropColumn('conversation_participants', 'last_read_message_id');
        $this->forge->dropColumn('conversations', 'unread_count');

        // Revert messages status enum
        $this->forge->modifyColumn('messages', [
            'status' => [
                'type' => 'ENUM',
                'constraint' => ['sent', 'unsent', 'failed'],
                'default' => 'sent'
            ]
        ]);
    }
}
