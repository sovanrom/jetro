<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Supplier extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('supplier_model', 'supplier');
	}

	public function index()
	{
		$data['scripts'] = array('supplier','autosearch');
		$data['active'] = 'supplier';
		$data['title'] = 'Manage Supplier';
		$data['content'] = 'apps/supplier/index';
        $this->page_construct('app', $data);
	}

	public function all()
	{
		echo $this->supplier->all();
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$supplier = array(
				'company_name' => $this->input->post('company_name'),
				'phone1' => $this->input->post('phone1'),
				'phone2' => $this->input->post('phone2'),
				'email' => $this->input->post('email'),
				'address' => $this->input->post('address'),
				'created_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->supplier->insert($supplier)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$this->load->view('apps/supplier/create');
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$supplier = array(
				'company_name' => $this->input->post('company_name'),
				'phone1' => $this->input->post('phone1'),
				'phone2' => $this->input->post('phone2'),
				'email' => $this->input->post('email'),
				'address' => $this->input->post('address'),
				'updated_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->supplier->update($id, $supplier)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['supplier'] = $this->supplier->get_by_id($id);
		$this->load->view('apps/supplier/edit', $data);
	}
}