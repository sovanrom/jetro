<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock_in extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Stock_in_model', 'stock_in');
	}

	public function index()
	{
		$data['scripts'] = array('stock_in','autosearch');
		$data['active'] = 'stock_in';
		$data['title'] = 'Categories';
		$data['content'] = 'apps/stock_in/index';
        $this->page_construct('app', $data);
	}
	public function all()
	{
		echo $this->stock_in->all();
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$stock_in = array(
				'product_id' => $this->input->post('product_id'),
				'company_id' => $this->input->post('company'),
				// 'price_in' => $this->input->post('price_in'),
				'price_out' => $this->input->post('price_out'),
				// 'qty' => $this->input->post('qty'),
				// 'description' => $this->input->post('description'),
				'created_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			if ($this->input->post('update_id')) {
				$stock_in['qty'] = $this->input->post('qty') + $this->input->post('update_qty');
				$this->db->where('product_id', $this->input->post('update_id'));
				$message = ($this->db->update('stockes', $stock_in)) ? array('status' => 1) : array('status' => 0);
				echo json_encode($message);
				return '';
			}
			$message = ($this->stock_in->insert($stock_in)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['products'] = $this->db->get('products')->result();
		$data['companys'] = $this->stock_in->select('supplier','company_name');
		$this->load->view('apps/stock_in/create',$data);
	}

	public function stockout()
	{
		if (!empty($this->input->post())) {
			$stock_out = array(
				'product_id' => $this->input->post('product_id'),
				'company_id' => $this->input->post('company'),
				// 'price_in' => $this->input->post('price_in'),
				'price_out' => $this->input->post('price_out'),
				// 'qty' => $this->input->post('qty'),
				// 'description' => $this->input->post('description'),
				'created_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);

			$this->db->where('stockes', $stock_in['product_id']);
			$message = ($this->stock_in->update($id, $stock_out)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['products'] = $this->db->get('products')->result();
		$data['companys'] = $this->stock_in->select('supplier','company_name');
		$this->load->view('apps/stock_in/stock_out',$data);
	}

	public function getData($id='')
	{
         $this->db->select('*');
         $this->db->where('id', $id);
         echo json_encode($this->db->get('stockes')->row());
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$stock_in = array(
				'product_id' => $this->input->post('product_id'),
				'company_id' => $this->input->post('company'),
				// 'price_in' => $this->input->post('price_in'),
				'price_out' => $this->input->post('price_out'),
				// 'qty' => $this->input->post('qty'),
				// 'description' => $this->input->post('description'),
				'updated_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->stock_in->update($id, $stock_in)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['stock_in'] = $this->stock_in->get_by_id($id);
		$data['products'] = $this->db->get('products')->result();
		$data['companys'] = $this->stock_in->select('supplier','company_name');
		$this->load->view('apps/stock_in/edit', $data);
	}
	public function select2()
	{
		echo json_encode(['items' => $this->stock_in->select2($this->input->post('search'),'description')]);
	}
}