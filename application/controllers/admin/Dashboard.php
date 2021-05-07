<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends My_Controller {

	public function __construct()
	{
		parent::__construct();
        // $this->load->model('Dashboard_model','dashboard');
        $this->load->library("Aauth");
	}

	public function index()
	{
	    if (!$this->aauth->is_loggedin()) {
            redirect('/login');
        }
        $this->db->where('status', 1);
		$this->db->select('rate');
		$data['rate'] = $this->db->get('rates')->row();
		$data['scripts'] = array('dashboard','autosearch');
        $data['active']   = 'dashboard';
        $data['title']   = 'Dashboard';
		$data['content'] = 'apps/dashboard';
        $this->page_construct('app', $data);
	}
}