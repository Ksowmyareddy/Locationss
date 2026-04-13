<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Location_model extends CI_Model {

    public function getCountries() {
        return $this->db->select('id, name')
                        ->order_by('name', 'ASC')
                        ->get('countries')
                        ->result();
    }

    public function getStates($country_id) {
        return $this->db->select('id, name')
                        ->where('country_id', $country_id)
                        ->order_by('name', 'ASC')
                        ->get('states')
                        ->result();
    }

    public function getCities($state_id) {
        return $this->db->select('id, name')
                        ->where('state_id', $state_id)
                        ->order_by('name', 'ASC')
                        ->get('cities')
                        ->result();
    }

    public function stateExists($state, $country_id) {
        return $this->db->where('name', $state)
                        ->where('country_id', $country_id)
                        ->get('states')
                        ->row();
    }

    public function cityExists($city, $state_id) {
        return $this->db->where('name', $city)
                        ->where('state_id', $state_id)
                        ->get('cities')
                        ->row();
    }

    public function insertState($data) {
        return $this->db->insert('states', $data);
    }

    public function insertCity($data) {
        return $this->db->insert('cities', $data);
    }
}