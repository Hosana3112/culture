<?php

namespace App\Services;

use FedaPay\FedaPay;
use FedaPay\Transaction;
use FedaPay\Customer;
use Exception;

class FedaPayService
{
    public function __construct()
    {
        // Configuration initiale
        $this->initialize();
    }
    
    /**
     * Initialiser la configuration FedaPay
     */
    private function initialize()
    {
        $mode = config('fedapay.mode');
        $apiKey = config('fedapay.api_key');
        
        FedaPay::setApiKey($apiKey);
        FedaPay::setEnvironment($mode);
    }
    
    /**
     * Créer un paiement
     */
    public function createPayment($data)
    {
        try {
            // 1. Créer le client chez FedaPay
            $customer = Customer::create([
                'firstname' => $data['customer']['firstname'],
                'lastname' => $data['customer']['lastname'],
                'email' => $data['customer']['email'],
                'phone_number' => $data['customer']['phone'] ?? null,
            ]);
            
            // 2. Créer la transaction
            $transaction = Transaction::create([
                'description' => $data['description'],
                'amount' => $data['amount'] * 100, // Convertir en centimes
                'currency' => ['code' => 'XOF'],
                'customer' => $customer,
                'callback_url' => url(config('fedapay.success_url')),
                'cancel_url' => url(config('fedapay.cancel_url')),
            ]);
            
            // 3. Générer le token de paiement
            $token = $transaction->generateToken();
            
            return [
                'success' => true,
                'transaction' => $transaction,
                'payment_url' => $token->url,
                'transaction_id' => $transaction->id,
            ];
            
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
    
    /**
     * Vérifier le statut d'une transaction
     */
    public function verifyPayment($transactionId)
    {
        try {
            $transaction = Transaction::retrieve($transactionId);
            
            return [
                'success' => true,
                'status' => $transaction->status,
                'transaction' => $transaction,
            ];
        } catch (Exception $e) {
            return [
                'success' => false,
                'error' => $e->getMessage(),
            ];
        }
    }
}