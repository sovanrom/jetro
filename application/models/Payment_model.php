<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Payment_model extends MY_Model {

	protected $table = 'sales';

	public function __construct()
	{
		parent::__construct();
	}

	public function all($user = '')
	{
		$this->load->library('datatables');

		$this->datatables->select('sales.id')
			->select('sales.pref')
			->select('sales.name')
			->select('sales.description')
			
			->from($this->table)
			->where('sales.status', 1);

		$edit = "<a href='" . base_url('admin/payment/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>";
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