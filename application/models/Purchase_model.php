
<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase_model extends MY_Model {

	protected $table = 'purchases';

	public function __construct()
	{
		parent::__construct();
	}

	public function all($user = '')
	{
		$this->load->library('datatables');
		$this->datatables->select("$this->table.id")
			->select("$this->table.comment")
			->select("$this->table.post_date")
			->select("$this->table.status")
			->select("sum(pd.quantity) as qty")
			->select("$this->table.grand")
			->select('aauth_users.full_name as user')
			->from($this->table)
			->join('aauth_users', "aauth_users.id = $this->table.user_id")
			->join('purchase_details pd', "pd.purchase_id = $this->table.id");
			// ->where('purchases.status', 1);

		$edit = "<a href='" . base_url('admin/purchase/edit/$1') . "' class='edit' title='edit'><i class='entypo-list-add'></i></a> -  
		         <a href='" . base_url('admin/purchase_order/create/$1') . "' class='edit' title='edit'><i class='entypo-export'></i></a>";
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

	public function getItem($user = '')
	{
		$this->load->library('datatables');
		$this->datatables->select("id")
			->select("latin")
			->select("description")
			->select("item_type")
			->from('items')
			->where('status',1)
			->where('created_by',$user);

		$this->datatables->unset_column('id');
		return $this->datatables->generate();
	}

	public function getPrice($user = '')
	{
		$this->load->library('datatables');
		$this->datatables->select("id")
			->select("price")
			->select("description")
			->from('prices')
			->where('status',1)
			->where('created_by',$user);

		$this->datatables->unset_column('id');
		return $this->datatables->generate();
	}
	public function getVendor($user = '')
	{
		$this->load->library('datatables');
		$this->datatables->select("id")
			->select("company_name")
			->from('vendor')
			->where('status',1);
			// ->where('created_by',$user);

		$this->datatables->unset_column('id');
		return $this->datatables->generate();
	}
}