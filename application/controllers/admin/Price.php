<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Price extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Price_model', 'price');
	}

	public function index()
	{
		$data['scripts'] = array('price','autosearch');
		$data['active'] = 'price';
		$data['title'] = 'Price List';
		$data['content'] = 'apps/price/index';
        $this->page_construct('app', $data);
	}

	public function all()
	{
		echo $this->price->all();
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$price = array(
				'price' => $this->input->post('price'),
				'product_code' => $this->input->post('product_id'),
				'type_id' => $this->input->post('type_id'),
				'created_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->price->insert($price)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$this->db->where('description', 2);
		$data['types'] = $this->db->get('types')->result();
		$data['products'] = $this->db->get('products')->result();
		$this->load->view('apps/price/create',$data);
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$price = array(
				'price' => $this->input->post('price'),
				'product_code' => $this->input->post('product_id'),
				'type_id' => $this->input->post('type_id'),
				'updated_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->price->update($id, $price)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$this->db->where('description', 2);
		$data['types'] = $this->db->get('types')->result();
		$data['products'] = $this->db->get('products')->result();
		$data['price'] = $this->price->get_by_id($id);
		$this->load->view('apps/price/edit', $data);
	}

	public function select2()
	{
		echo json_encode(['items' => $this->price->select2($this->input->post('search'),'price')]);
	}
}