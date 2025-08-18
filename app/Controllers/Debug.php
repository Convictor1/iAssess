<?php

namespace App\Controllers;

class Debug extends BaseController
{
    public function checkUsers()
    {
        $db = \Config\Database::connect();

        $data = [];
        $data['title'] = 'Debug Users and Transactions';

        // Check users table for assessors
        $data['assessors'] = $db->query("SELECT id, firstname, lastname, role FROM users WHERE role = 'assessor'")->getResultArray();

        // Check transaction assignments
        $data['assignments'] = $db->query("
            SELECT DISTINCT t.assigned_to, u.firstname, u.lastname, COUNT(*) as transaction_count 
            FROM transactions t 
            LEFT JOIN users u ON u.id = t.assigned_to 
            WHERE t.assigned_to IS NOT NULL 
            GROUP BY t.assigned_to, u.firstname, u.lastname
        ")->getResultArray();

        // Recent transactions
        $data['transactions'] = $db->query("SELECT id, transaction_code, assigned_to, status FROM transactions ORDER BY id DESC LIMIT 10")->getResultArray();

        // Current session info
        $data['session_user_id'] = session()->get('user_id');
        $data['session_role'] = session()->get('role');
        $data['session_username'] = session()->get('username');
        $data['all_session_data'] = session()->get(); // Get all session data

        // Test the TransactionModel method directly
        $transactionModel = new \App\Models\TransactionModel();
        $data['test_transactions'] = $transactionModel->getAssignedTransactions(2); // Test with user ID 2

        return view('debug_users', $data);
    }

    public function checkSession()
    {
        $session = session();

        $data = [
            'logged_in' => $session->get('logged_in'),
            'user_id' => $session->get('user_id'),
            'role' => $session->get('role'),
            'username' => $session->get('username'),
            'last_activity' => $session->get('last_activity'),
            'all_session_data' => $session->get(),
            'session_id' => session_id(),
            'current_time' => time()
        ];

        return $this->response->setJSON($data);
    }
}
