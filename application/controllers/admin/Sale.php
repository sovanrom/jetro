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
		// die();
		if (!empty($this->input->post())) {
			$customer = array(
			 	'name' => $this->input->post('name'),
			 	'phone' => $this->input->post('phone'),
				'address' => $this->input->post('address'),
			);
			$this->db->insert('customers', $customer);
			$cus_id = $this->db->insert_id();
			$sale = array(
				'name' => $this->input->post('name'),
				'invoice_id' => strtotime($this->timestamp),
				'phone' => $this->input->post('phone'),
				'address' => $this->input->post('address'),
				'rate' => $this->input->post('rate'),
				'cus_id' => $cus_id,
				'total' => $this->input->post('usd'),
				'total_khmer' => $this->input->post('khmer'),
				'date' => $this->timestamp,
				'is_paid' => ($this->input->post('is_paid') == 'on') ? 1 : 0,
				'created_at' => $this->timestamp
			);
			$this->db->insert('sales', $sale);
			$sale_id = $this->db->insert_id();
			$sale_details= array();
			$cnt=count($this->input->post('item_id'));
			for ($i=0; $i < $cnt; $i++){
				if ( $this->input->post('product_id')[$i] !== '') {
					$sale_detail = array(
				 		'sale_id' => $sale_id,
				 		'product_id' => $this->input->post('item_id')[$i],
				 		'price' => $this->input->post('price')[$i],
				 		'width' => $this->input->post('width')[$i],
				 		'height' => $this->input->post('height')[$i],
				 		'qty' => $this->input->post('qty')[$i]
				 	);
					array_push($sale_details, $sale_detail);
				}	
			}
			$message = ($this->db->insert_batch('sale_details', $sale_details)) ? array('status' => 1, 'id' => $sale_id) : array('status' => 0, 'id' => 0);
			echo json_encode($message);
			return '';
		}
	}

	public function getProduct()
	{
		echo $this->sale->getProduct();
	}
	public function productPopup()
	{
		$this->load->view('apps/sale/productPopup');
	}
	public function verify($phone='')
	{
		echo json_encode($this->sale->verify($phone));
	}
	public function select2()
	{
		echo json_encode(['items' => $this->sale->select2($this->input->post('search'),'latin')]);
	}
}