<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Stock_in_model extends MY_Model {

	protected $table = 'stockes';

	public function __construct()
	{
		parent::__construct();
	}

	public function all($user = '')
	{
		$this->load->library('datatables');

		$this->datatables->select('stockes.id')
			->select('products.code as product_id')
			->select('products.description as product_description')
			->select('stockes.price_out')
			->select('stockes.price_in')
			->select('stockes.qty')
			->select('supplier.company_name as company_id')
			->select('stockes.description')
			->from($this->table)
			->where('stockes.status', 1)
			->join('products', 'products.id = stockes.product_id', 'left')
			->join('supplier', 'supplier.id = stockes.company_id', 'left');


		$edit = "<a href='" . base_url('admin/stock_in/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>";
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

}