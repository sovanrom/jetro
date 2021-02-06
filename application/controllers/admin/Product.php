<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Product_model', 'product');
	}

	public function index()
	{
		$data['scripts'] = array('product','autosearch');
		$data['active'] = 'product';
		$data['title'] = 'Categories';
		$data['content'] = 'apps/product/index';
        $this->page_construct('app', $data);
	}
	public function all()
	{
		echo $this->product->all();
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$product = array(
				'code' => $this->input->post('code'),
				'category_id' => $this->input->post('category'),
				'type_id' => $this->input->post('type'),
				'diamension_id' => $this->input->post('type1'),
				'description' => $this->input->post('description'),
				'created_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->product->insert($product)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['categories'] = $this->product->select('categories','name');
		$this->db->where('description', 1);
		$data['types'] = $this->db->get('types')->result();
		$this->db->where('description', 3);
		$data['type1s'] = $this->db->get('types')->result();
		$this->load->view('apps/product/create',$data);
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$product = array(
				'code' => $this->input->post('code'),
				'category_id' => $this->input->post('category'),
				'type_id' => $this->input->post('type'),
				'diamension_id' => $this->input->post('type1'),
				'description' => $this->input->post('description'),
				'updated_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->product->update($id, $product)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['product'] = $this->product->get_by_id($id);
		$data['categories'] = $this->product->select('categories','name');
		$this->db->where('description', 1);
		$data['types'] = $this->db->get('types')->result();
		$this->db->where('description', 3);
		$data['type1s'] = $this->db->get('types')->result();
		$this->load->view('apps/product/edit', $data);
	}
	public function select2()
	{
		echo json_encode(['items' => $this->product->select2($this->input->post('search'),'latin')]);
	}
}