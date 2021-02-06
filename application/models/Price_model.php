<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Price_model extends MY_Model {

	protected $table = 'prices';

	public function __construct()
	{
		parent::__construct();
	}

	public function all()
	{
		$this->load->library('datatables');
		$this->datatables->select('prices.id')
		->select('price')
		->select('products.code as code')
		->select('products.description as description')
		->select('types.name as type_id')
		->from($this->table)
		->where('prices.status', 1)
		->join('products', 'products.id = prices.product_code', 'left')
		->join('types', 'types.id = prices.type_id', 'left');

		$edit = "<a href='" . base_url('admin/price/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>";

		$actions = ($edit);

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