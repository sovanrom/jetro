<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Payment_model', 'payment');
	}

	public function index()
	{
		$data['scripts'] = array('payment','autosearch');
		$data['active'] = 'payment';
		$data['title'] = 'Categories';
		$data['content'] = 'apps/payment/index';
        $this->page_construct('app', $data);
	}
	public function all()
	{
		echo $this->payment->all();
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$payment = array(
				'pref' => $this->input->post('pref'),
				'name' => $this->input->post('name'),
				'description' => $this->input->post('description'),
				'created_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->payment->insert($payment)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$this->load->view('apps/payment/create');
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$payment = array(
				'pref' => $this->input->post('pref'),
				'name' => $this->input->post('name'),
				'description' => $this->input->post('description'),
				'updated_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->payment->update($id, $payment)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['payment'] = $this->payment->get_by_id($id);
		$this->load->view('apps/payment/edit', $data);
	}
	public function select2()
	{
		echo json_encode(['items' => $this->payment->select2($this->input->post('search'),'latin')]);
	}
}