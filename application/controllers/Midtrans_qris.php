<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Midtrans_qris extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
    }

    public function status($order_id = '')
    {
        $this->output
            ->set_content_type('application/json')
            ->set_header('Access-Control-Allow-Origin: *')
            ->set_header('Access-Control-Allow-Methods: POST, OPTIONS')
            ->set_header('Access-Control-Allow-Headers: Content-Type, Authorization');

        if ($this->input->method(TRUE) === 'OPTIONS')
        {
            $this->output->set_status_header(200);
            return;
        }

        if ($this->input->method(TRUE) !== 'POST')
        {
            $response = array(
                'status_code' => '405',
                'status_message' => 'Method not allowed'
            );

            $this->output
                ->set_status_header(405)
                ->set_output(json_encode($response));
            return;
        }

        $order_id = trim($order_id);

        if ($order_id === '')
        {
            $response = array(
                'status_code' => '400',
                'status_message' => 'order_id wajib diisi'
            );

            $this->output
                ->set_status_header(400)
                ->set_output(json_encode($response));
            return;
        }

        $response = array(
            'status_code' => '200',
            'transaction_id' => 'dc27fb43-bb5b-4e8e-b884-de259d4abe35',
            'gross_amount' => '11000.00',
            'currency' => 'IDR',
            'order_id' => $order_id,
            'payment_type' => 'qris',
            'signature_key' => '8c40eecf9672c962f330d7f376431f6d0a4f8a9413ed0b7bc851731559f3982bfd1834effb66b6abcc53b644a9d075705512047439644d0dc4b857f872d4aaa8',
            'transaction_status' => 'settlement',
            'fraud_status' => 'accept',
            'status_message' => 'Success, transaction is found',
            'merchant_id' => 'G672390733',
            'transaction_type' => 'off-us',
            'issuer' => 'Mandiri',
            'acquirer' => 'gopay',
            'merchant_cross_reference_id' => 'b33286db-0862-428b-a3c2-3619626eecbd',
            'transaction_time' => '2026-07-07 18:13:01',
            'settlement_time' => '2026-07-07 18:13:27',
            'expiry_time' => '2026-07-07 18:28:01'
        );

        $this->output
            ->set_status_header(200)
            ->set_output(json_encode($response));
    }
}
