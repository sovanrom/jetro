<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Rate_model extends MY_Model {

	protected $table = 'rates';

	public function __construct()
	{
		parent::__construct();
	}

	public function all($user = '',$isEdit)
	{
		$this->load->library('datatables');
		$this->datatables->select('rates.id')
		->select('currency.currency_code as currency_id')
		->select('rate')
		->from($this->table)
		->where('rates.status', 1)
		->join('currency', 'currency.id = rates.currency_id', 'left');


		$edit = "<a href='" . base_url('admin/rate/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>";
        $actions = ($isEdit==1?$edit:"");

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