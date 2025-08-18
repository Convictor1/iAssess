<?php

namespace App\Controllers;

class ApiTest extends BaseController
{
    public function testTransactions()
    {
        // Load the transaction model
        $transactionModel = new \App\Models\TransactionModel();

        // Test with user ID 2 directly
        $transactions = $transactionModel->getAssignedTransactions(2);

        $response = [
            'test_user_id' => 2,
            'session_user_id' => session()->get('user_id'),
            'session_role' => session()->get('role'),
            'transactions_found' => count($transactions),
            'transactions' => $transactions
        ];

        return $this->response->setJSON($response);
    }
}
