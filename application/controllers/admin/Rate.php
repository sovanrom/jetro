<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rate extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Rate_model', 'rate');
	}

	public function index()
	{
		$data['scripts'] = array('rate','autosearch');
		$data['active'] = 'rate';
		$data['title'] = 'Rate List';
		$data['content'] = 'apps/rate/index';
        $this->page_construct('app', $data);
	}

	public function all()
	{
        $isEdit = $this->data['Admin']||$this->GP['rate-edit'];
		echo $this->rate->all($this->user,$isEdit);
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$rate = array(
				'currency_id' => $this->input->post('currency_id'),
				'rate' => $this->input->post('rate'),
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->rate->insert($rate)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['currencies'] = $this->rate->select('currency','currency_name');
		$this->load->view('apps/rate/create',$data);
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$rate = array(
				'currency_id' => $this->input->post('currency_id'),
				'rate' => $this->input->post('rate'),
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$rate1 = array('status' =>0 );
			$this->db->where('currency_id', $this->input->post('currency_id'));
			$this->db->update('rates',$rate1);
			$message = ($this->rate->insert($rate)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['rate'] = $this->rate->get_by_id($id);
		$data['currencies'] = $this->rate->select('currency','currency_name');
		$this->load->view('apps/rate/edit', $data);
	}
}