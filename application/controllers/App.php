<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class App extends My_Controller {

	public function __construct()
	{
		parent::__construct();
        // $this->load->model('Dashboard_model','dashboard');
        $this->load->library("Aauth");
	}

	public function index()
	{

        $data['scripts'] = array('dashboard','autosearch');
        // $data['summary'] = $this->dashboard->summary();
        $this->db->where('status', 1);
        $this->db->select('rate');
        $data['rate'] = $this->db->get('rates')->row();
        $data['active']   = 'dashboard';
        $data['title']   = 'Dashboard';
        $data['content'] = 'apps/dashboard';
        $this->page_construct('app', $data);
	}

}