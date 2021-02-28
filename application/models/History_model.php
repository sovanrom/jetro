<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class History_model extends MY_Model {

	protected $table = 'sales';

	public function __construct()
	{
		parent::__construct();
	}

	public function all()
	{
		$this->load->library('datatables');

		$this->datatables->select('id')
			->select('name')
			->select('phone')
			->select('address')
			->select('date')
			->select('total')
			->select('rate')
			->select('total_khmer')
			->select('is_paid')
			->from($this->table)
			->where('status', 1);


		$edit = "<a href='" . base_url('admin/history/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>";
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

	// public function getProduct()
	// {
	// 	$this->load->library('datatables');

	// 	$this->datatables->select('stockes.id')
	// 		->select('products.code as product_id')
	// 		->select('products.description as product_description')
	// 		->select('stockes.price_out')
	// 		->select('stockes.price_in')
	// 		->select('stockes.qty')
	// 		->select('supplier.company_name as company_id')
	// 		->select('stockes.description')
	// 		->from('stockes')
	// 		->where('stockes.status', 1)
	// 		->join('products', 'products.id = stockes.product_id', 'left')
	// 		->join('supplier', 'supplier.id = stockes.company_id', 'left');


	// 	// $edit = "<a href='" . base_url('admin/stock_in/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>";
	// 	// $actions = $edit;

	// 	$this->datatables->unset_column('id');
	// 	return $this->datatables->generate();
	// }


}