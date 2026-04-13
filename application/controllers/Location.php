<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Location extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->database();
        $this->load->model('Location_model');
        $this->load->helper('url');
    }

    public function index() {
        $data['countries'] = $this->Location_model->getCountries();
        $this->load->view('location_view', $data);
    }

    public function getStates() {
        $country_id = $this->input->post('country_id');

        if (empty($country_id)) {
            echo json_encode([]);
            return;
        }

        echo json_encode($this->Location_model->getStates($country_id));
    }

    public function getCities() {
        $state_id = $this->input->post('state_id');

        if (empty($state_id)) {
            echo json_encode([]);
            return;
        }

        echo json_encode($this->Location_model->getCities($state_id));
    }

    public function addState() {
        $state = trim($this->input->post('state'));
        $country_id = $this->input->post('country_id');

        if ($state == '' || $country_id == '') {
            echo json_encode(['status' => 'error']);
            return;
        }

        $exists = $this->Location_model->stateExists($state, $country_id);

        if ($exists) {
            echo json_encode(['status' => 'exists']);
            return;
        }

        $this->Location_model->insertState([
            'name' => $state,
            'country_id' => $country_id
        ]);

        echo json_encode(['status' => 'success']);
    }

    public function addCity() {
        $city = trim($this->input->post('city'));
        $state_id = $this->input->post('state_id');

        if ($city == '' || $state_id == '') {
            echo json_encode(['status' => 'error']);
            return;
        }

        $exists = $this->Location_model->cityExists($city, $state_id);

        if ($exists) {
            echo json_encode(['status' => 'exists']);
            return;
        }

        $this->Location_model->insertCity([
            'name' => $city,
            'state_id' => $state_id
        ]);

        echo json_encode(['status' => 'success']);
    }
}