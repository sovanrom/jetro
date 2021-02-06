<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category_model extends MY_Model {

	protected $table = 'customers';

	public function __construct()
	{
		parent::__construct();
	}

	public function all($user = '')
	{
		$this->load->library('datatables');

		$this->datatables->select('customers.id')
			->select('customers.name')
			->select('phone_number')
			->select('address')
			->select('types.name as customer_type')
			->from($this->table)
			->where('customers.status', 1)
			->join('types', 'types.id = customers.customer_type', 'left');

		$edit = "<a href='" . base_url('admin/customer/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>";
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