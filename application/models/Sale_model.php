<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sale_model extends MY_Model {

	protected $table = 'sales';

	public function __construct()
	{
		parent::__construct();
	}

	public function all()
	{
		$this->load->library('datatables');

		$this->datatables->select('sales.id')
			->select('sales.code')
			->select('categories.name as category_id')
			->select('type1.name as type_id')
			->select('type2.name as diamension_id')
			->select('sales.description')
			->from($this->table)
			->where('sales.status', 1)
			->join('types type1', 'type1.id = sales.type_id', 'left')
			->join('types type2', 'type2.id = sales.diamension_id', 'left')
			->join('categories', 'categories.id = sales.category_id', 'left');


		$edit = "<a href='" . base_url('admin/product/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>";
		$actions = $edit;

		$this->datatables->add_column(
			"actions",
			"<div class='text-center'>
				<div class='btn-group'>$actions</div>
			</div>",
			"id"
		);
		$this->datatables->unset_column('id');
		return $this->datatables->generate();
	}

	public function getProduct()
	{
		$this->load->library('datatables');

		$this->datatables->select('stockes.id')
			->select('products.code as product_id')
			->select('products.id as id')
			->select('products.description as product_description')
			->select('stockes.price_out')
			->select('stockes.price_in')
			->select('stockes.qty')
			->select('supplier.company_name as company_id')
			->select('stockes.description')
			->from('stockes')
			->where('stockes.status', 1)
			->join('products', 'products.id = stockes.product_id', 'left')
			->join('supplier', 'supplier.id = stockes.company_id', 'left');


		// $edit = "<a href='" . base_url('admin/stock_in/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>";
		// $actions = $edit;

		$this->datatables->unset_column('id');
		return $this->datatables->generate();
	}

	public function getDetails($id='')
	{
		$this->db->select('*');
		$this->db->from('sale_details');
		$this->db->where('sale_id', $id);
		$this->db->where('status', 1);
		return $this->db->get()->result();	
	}

	public function verify($phone='')
	{
		$this->db->select('*');
		$this->db->where('phone', $phone);
		return $this->db->get('customers')->row();
	}
}