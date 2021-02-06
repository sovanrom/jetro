<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Product_model extends MY_Model {

	protected $table = 'products';

	public function __construct()
	{
		parent::__construct();
	}

	public function all()
	{
		$this->load->library('datatables');

		$this->datatables->select('products.id')
			->select('products.code')
			->select('categories.name as category_id')
			->select('type1.name as type_id')
			->select('type2.name as diamension_id')
			->select('products.description')
			->from($this->table)
			->where('products.status', 1)
			->join('types type1', 'type1.id = products.type_id', 'left')
			->join('types type2', 'type2.id = products.diamension_id', 'left')
			->join('categories', 'categories.id = products.category_id', 'left');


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

}