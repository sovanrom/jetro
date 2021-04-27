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

		$this->datatables->select('sales.id')
			->select('customers.name as name')
			->select('invoice_id')
			->select('customers.phone as phone')
			->select('customers.address as address')
			->select('date')
			->select('total')
			->select('rate')
			->select('total_khmer')
			->select('is_paid')
			->from($this->table)
			->where('sales.status', 1);
			$this->db->join('customers', 'customers.id = sales.cus_id', 'left');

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

	public function sum($id='')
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
		return $this->db->get()->row();
	}
}