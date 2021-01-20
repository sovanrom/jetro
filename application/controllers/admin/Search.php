<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search extends My_Controller {

	public function __construct()
	{
		parent::__construct();
        $this->load->library("Aauth");
        $this->load->model('Search_model','search');
	}

	public function all()
	{
        $isPay = $this->data['Admin']||$this->GP['payment_transaction-pay'];
        $isEdit = $this->data['Admin']||$this->GP['payment_transaction-edit'];
		echo $this->search->all($this->input->post('room_id'),$isPay,$isEdit);
	}
	public function index($id='')
	{
	    if (!$this->aauth->is_loggedin()) {
            redirect('/login');
        }
		$data['scripts'] = array('search','autosearch');
        $data['active']   = 'search';
        $data['title']   = 'search';
		$data['content'] = 'apps/search';
		$data['search'] = $this->search->search($id);
        $this->page_construct('app', $data);
	}
	public function search()
	{
		echo json_encode($this->search->search($this->input->post('room_id')));
	}

	public function void($id='')
	{
		$invoice = array('status' => 0 );
		$this->db->where('id',$id);
		$message = ($this->db->update('invoice', $invoice)) ? array('status' => 1) : array('status' => 0);
		echo json_encode($message);
		return '';
	}

	function autocomplete()
	{
		$this->db->select('rooms.id, name');
		$this->db->join('stayings s', 's.room_id = rooms.id');
		$this->db->like('name', $this->input->post('query'), 'BOTH');
        $rooms=$this->db->get('rooms');
		echo json_encode($rooms->result());
	}

}