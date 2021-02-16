<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class History extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('History_model', 'history');
	}

	public function index()
	{
		$data['scripts'] = array('history','autosearch');
		$data['active'] = 'history';
		$data['title'] = 'Categories';
		$this->db->where('status', 1);
		$this->db->select('rate');
		$data['rate'] = $this->db->get('rates')->row();
		$data['content'] = 'apps/history/index';
        $this->page_construct('app', $data);
	}
	public function all()
	{
		echo $this->history->all();
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$history = array(
				'name' => $this->input->post('name'),
				'phone' => $this->input->post('phone'),
				'rate' => $this->input->post('rate'),
				'total' => $this->input->post('usd'),
				'total_khmer' => $this->input->post('khmer'),
				'date' => $this->timestamp,
				'is_paid' => ($this->input->post('is_paid') == 'on') ? 1 : 0,
				'created_at' => $this->timestamp
			);
			// $this->db->insert('historys', $history);
			// $history_id = $this->db->insert_id();
			$history_detail = array(
				'history_id' => $history_id,
				'product_id' => $this->input->post('item_id'),
				'price' => $this->input->post('price'),
				'qty' => $this->input->post('qty')
			);
			var_dump($history_detail);
			var_dump($history);
			// $message = ($this->history->insert($history)) ? array('status' => 1) : array('status' => 0);
			// echo json_encode($message);
			// return '';
		}
		$data['categories'] = $this->history->select('categories','name');
		$this->db->where('description', 1);
		$data['types'] = $this->db->get('types')->result();
		$this->db->where('description', 3);
		$data['type1s'] = $this->db->get('types')->result();
		$this->load->view('apps/history/create',$data);
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$history = array(
				'code' => $this->input->post('code'),
				'category_id' => $this->input->post('category'),
				'type_id' => $this->input->post('type'),
				'diamension_id' => $this->input->post('type1'),
				'description' => $this->input->post('description'),
				'updated_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->history->update($id, $history)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['history'] = $this->history->get_by_id($id);
		$data['categories'] = $this->history->select('categories','name');
		$this->db->where('description', 1);
		$data['types'] = $this->db->get('types')->result();
		$this->db->where('description', 3);
		$data['type1s'] = $this->db->get('types')->result();
		$this->load->view('apps/history/edit', $data);
	}

	public function getProduct()
	{
		echo $this->history->getProduct();
	}
	public function productPopup()
	{
		$this->load->view('apps/history/productPopup');
	}
	public function print($id='')
	{
		$data['sales'] = $this->history->get_by_id($id);
		$this->db->select('sale_details.id');
		$this->db->select('sale_details.price');
		$this->db->select('sale_details.qty');
		$this->db->select('products.code');
		$this->db->select('products.description');
		$this->db->where('sale_id', $id);
		$this->db->where('sale_details.status', 1);
		$this->db->from('sale_details');
		$this->db->join('products', 'products.id = sale_details.product_id');
		$data['sale_details'] = $this->db->get()->result();
		$this->load->view('apps/sale/invoice', $data);
	}
	public function select2()
	{
		echo json_encode(['items' => $this->history->select2($this->input->post('search'),'latin')]);
	}
}