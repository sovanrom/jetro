<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sale extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Sale_model', 'sale');
	}

	public function index()
	{
		$data['scripts'] = array('sale','autosearch');
		$data['active'] = 'sale';
		$data['title'] = 'Categories';
		$this->db->where('status', 1);
		$this->db->select('rate');
		$data['rate'] = $this->db->get('rates')->row();
		$data['content'] = 'apps/sale/index';
        $this->page_construct('app', $data);
	}
	public function all()
	{
		echo $this->sale->all();
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$sale = array(
				'code' => $this->input->post('code'),
				'category_id' => $this->input->post('category'),
				'type_id' => $this->input->post('type'),
				'diamension_id' => $this->input->post('type1'),
				'description' => $this->input->post('description'),
				'created_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->sale->insert($sale)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['categories'] = $this->sale->select('categories','name');
		$this->db->where('description', 1);
		$data['types'] = $this->db->get('types')->result();
		$this->db->where('description', 3);
		$data['type1s'] = $this->db->get('types')->result();
		$this->load->view('apps/sale/create',$data);
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$sale = array(
				'code' => $this->input->post('code'),
				'category_id' => $this->input->post('category'),
				'type_id' => $this->input->post('type'),
				'diamension_id' => $this->input->post('type1'),
				'description' => $this->input->post('description'),
				'updated_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->sale->update($id, $sale)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['sale'] = $this->sale->get_by_id($id);
		$data['categories'] = $this->sale->select('categories','name');
		$this->db->where('description', 1);
		$data['types'] = $this->db->get('types')->result();
		$this->db->where('description', 3);
		$data['type1s'] = $this->db->get('types')->result();
		$this->load->view('apps/sale/edit', $data);
	}

	public function getProduct()
	{
		echo $this->sale->getProduct();
	}
	public function productPopup()
	{
		$this->load->view('apps/sale/productPopup');
	}
	public function select2()
	{
		echo json_encode(['items' => $this->sale->select2($this->input->post('search'),'latin')]);
	}
}