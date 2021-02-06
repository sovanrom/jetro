<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Customer extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Customer_model', 'customer');
	}

	public function index()
	{
		$data['scripts'] = array('customer','autosearch');
		$data['active'] = 'customer';
		$data['title'] = 'Categories';
		$data['content'] = 'apps/customer/index';
        $this->page_construct('app', $data);
	}
	public function all()
	{
		echo $this->customer->all();
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$customer = array(
				'customer_type' => $this->input->post('customer_type'),
				'name' => $this->input->post('name'),
				'address' => $this->input->post('address'),
				'phone_number' => $this->input->post('phone_number'),
				'created_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->customer->insert($customer)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['cusotmers'] = $this->customer->select('types');
		$this->load->view('apps/customer/create',$data);
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$customer = array(
				'customer_type' => $this->input->post('customer_type'),
				'name' => $this->input->post('name'),
				'address' => $this->input->post('address'),
				'phone_number' => $this->input->post('phone_number'),
				'updated_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->customer->update($id, $customer)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['customer'] = $this->customer->get_by_id($id);
		$this->load->view('apps/customer/edit', $data);
	}
	public function select2()
	{
		echo json_encode(['items' => $this->customer->select2($this->input->post('search'),'latin')]);
	}
}