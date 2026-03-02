<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class PaymentController extends CI_Controller {

    public function getTabbyConfig() {
        // Sirf AJAX requests allow karein
        if (!$this->input->is_ajax_request()) {
            show_error('No direct access allowed!', 403);
            return;
        }

        // Private function call karein
        $config = $this->fetchTabbyConfig();

        // Response JSON format mein return karein
        $this->output
            ->set_content_type('application/json')
            ->set_output(json_encode($config));
    }

    // Private function jo sensitive data handle karega
    private function fetchTabbyConfig() {
        return [
            'publicKey' => 'pk_0193f7d5-9035-0b28-3cb6-e3aad1cf9827',
            'merchantCode' => 'Fitnessbase'
        ];
    }
}
