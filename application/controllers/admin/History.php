<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class History extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('History_model', 'history');
		$this->load->model('sale_model', 'sale');
	}

	public function index()
	{
		$data['scripts'] = array('history','autosearch');
		$data['active'] = 'history';
		$data['title'] = 'History';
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

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$sale = array(
				'name' => $this->input->post('name'),
				'invoice_id' => $this->input->post('invoice_id'),
				'phone' => $this->input->post('phone'),
				'address' => $this->input->post('address'),
				'cus_id' => $this->input->post('cus_id'),
				'rate' => $this->input->post('rate'),
				'total' => $this->input->post('usd'),
				'total_khmer' => $this->input->post('khmer'),
				'date' => $this->timestamp,
				'is_paid' => ($this->input->post('is_paid') == 'on') ? 1 : 0,
				'created_at' => $this->timestamp
			);
			$message = [];

			$this->db->trans_begin();

			$this->sale->update($id, $sale);

			$this->db->update('sale_details', ['status' => 0], ['sale_id' => $id]);

			foreach ($this->input->post('item_id[]') as $key => $item_id) {

				$sale_detail = [
						'sale_id' => $id,
				 		'product_id' => $this->input->post('item_id')[$key],
				 		'price' => $this->input->post('price')[$key],
				 		'width' => $this->input->post('width')[$key],
				 		'height' => $this->input->post('height')[$key],
				 		'qty' => $this->input->post('qty')[$key]
				];

				$this->db->replace('sale_details', $sale_detail);

			}

			if ($this->db->trans_status() === FALSE) {
				$this->db->trans_rollback();
				$message = ['status' => 0, 'id' => 0];
			} else {
				$this->db->trans_commit();
				$message = ['status' => 1, 'id' => 0];
			}

			echo json_encode($message);
			return '';
		}
		// $data['sales'] = $this->sale->get_by_id($id);
		$this->db->select('sales.id')
			->select('customers.name as name')
			->select('invoice_id')
			->select('customers.phone as phone')
			->select('customers.address as address')
			->select('date')
			->select('cus_id')
			->select('total')
			->select('rate')
			->select('total_khmer')
			->select('is_paid')
			->from('sales')
			->where('sales.status', 1)
			->where('sales.id', $id)
			->join('customers', 'customers.id = sales.cus_id', 'left');
		$data['sales'] = $this->db->get()->row();
		$data['sale_details'] = $this->sale->getDetails($id);
		$data['categories'] = $this->sale->select('categories','name');
		$this->db->where('description', 1);
		$data['types'] = $this->db->get('types')->result();
		$this->db->where('description', 3);
		$data['type1s'] = $this->db->get('types')->result();
		$this->db->where('status', 1);
		$this->db->select('rate');
		$data['rate'] = $this->db->get('rates')->row();
		$data['items'] = $this->db->get('products')->result();
		$this->load->view('apps/sale/index',$data);
	}

	public function getProduct()
	{
		echo $this->history->getProduct();
	}
	public function productPopup()
	{
		$this->load->view('apps/history/productPopup');
	}
	public function printInvoice($id='')
	{
		$this->db->select('sales.id')
			->select('customers.name as name')
			->select('invoice_id')
			->select('customers.phone as phone')
			->select('customers.address as address')
			->select('date')
			->select('total')
			->select('rate')
			->select('total_khmer')
			->select('is_paid')
			->from('sales')
			->where('sales.status', 1)
			->where('sales.id', $id)
			->join('customers', 'customers.id = sales.cus_id', 'left');
		$data['sales'] = $this->db->get()->row();
		$this->db->select('sale_details.id');
		$this->db->select('sale_details.price');
		$this->db->select('sale_details.qty');
		$this->db->select('sale_details.width');
		$this->db->select('sale_details.height');
		$this->db->select('products.code');
		$this->db->select('products.description');
		$this->db->where('sale_id', $id);
		$this->db->where('sale_details.status', 1);
		$this->db->from('sale_details');
		$this->db->join('products', 'products.id = sale_details.product_id');
		$data['sale_details'] = $this->db->get()->result();
		$this->db->select('rate');
		$this->db->where('status', 1);
		$data['rate'] = $this->db->get('rates')->row();
		$this->load->view('apps/sale/invoice', $data);
	}
	public function payment()
	{
		$id = count($this->input->get('data'));
		$getData = array();
		for($i=0;$i<$id;$i++){
			$newData = $this->history->sum($this->input->get('data')[$i]);
			$this->history->update($this->input->get('data')[$i], array('is_paid'=>1));
			array_push($getData, $newData);
		}
		$data['sales'] = $getData;
		$this->db->select('rate');
		$this->db->where('status', 1);
		$data['rate'] = $this->db->get('rates')->row();
		$this->load->view('apps/sale/sum_invoice',$data);
	}

	public function select2()
	{
		echo json_encode(['items' => $this->history->select2($this->input->post('search'),'latin')]);
	}
}