<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Search_model extends MY_Model {

	protected $table = 'invoice';

	public function __construct()
	{
		parent::__construct();
	}
    public function all($room_id='',$isPay,$isEdit)
    {
        $this->load->library('datatables');
        $this->datatables->select('invoice.id')
            ->select('invoice.paid_date')
            ->select('(water_usage * water_price) as water_amount')
            ->select('(elect_usage * elect_price) as elect_amount')
            ->select('invoice.is_paid')
            ->select('invoice.room_amount')
            ->select('invoice.unpaid_amount as total')
            ->select('invoice.forward_amount')
            ->select('invoice.status')
            ->from($this->table)
            ->where('stayings.status', 1)
            ->where('invoice.room_id', $room_id)
            ->join('rooms', 'rooms.id = invoice.room_id')
            ->join('stayings', 'stayings.room_id = rooms.id');

        $action='<div class="btn-group">
		                        <button type="button" class="btn btn-default btn-sm dropdown-toggle" data-toggle="dropdown">
		                            Action <span class="caret"></span>
		                        </button>
		                        <ul class="dropdown-menu dropdown-default pull-right" role="menu">';
        //
        if($isPay==1) {
            $action.='<li class="take_payment" >
                    <a href = "payment_transaction/create/$1" rel="create"><i class="entypo-bookmarks" ></i> Paid</a >
                            </li >
                            <li class="divider" ></li >';
        }

        $action.='<li class="view">
                    <a href="payment_transaction/view_invoice/$1" rel="view" title="view"><i class="entypo-credit-card"></i>
                    View Invoice </a>
                </li>';
        //
        if($isEdit==1) {
            $action .= '<li class="divider"></li> 
            <li class="editAction">
                <a href="payment_transaction/edit/$1" rel="edit"  title="edit"><i class="entypo-pencil"></i>
                    Edit </a>
            </li>';
        }
        $action.='</ul>';
        $actions = $action;
        $this->datatables->add_column(
            "actions",
            "<div class='text-center'>
				<div class='btn-group'>
					".$actions."
				</div>
			</div>",
            "id"
        );
        $this->datatables->unset_column('id');
        return $this->datatables->generate();
    }
	 function search($room=''){
		$this->db->select('stayings.id')
			->select('stayings.room_id')
			->select('rooms.name')
			->select('rooms.id as room_id')
			->select('stayings.staying_name')
			->select('stayings.phone')
            ->select('stayings.number_person')
            ->select('stayings.car')
            ->select('stayings.moto')
            ->select('stayings.bicycle')
			->select('rooms.price')
            ->select('stayings.paid_date')
            ->select('invoice.staying_date_start')
            ->select('invoice.staying_date_end')
			->select('stayings.date_in')
			->select('stayings.next_paid_date')
			->select('invoice.water_new as new_water_usage')
			->select('invoice.water_old as old_water_usage')
			->select('invoice.elect_new as new_elect_usage')
			->select('invoice.elect_old as old_elect_usage')
			->select('types.name as type')
			->select('rooms.new_water_usage as water_usage')
			->select('rooms.new_elect_usage as elect_usage')

	        ->from('stayings')
	        ->where('stayings.status',1)
	        ->where('stayings.room_id',$room)
            ->join('invoice', 'invoice.id = stayings.last_invoice_id')
            ->join('rooms', 'rooms.id = stayings.room_id')
	        ->join('usages', 'usages.id = stayings.usage_id','left')
	        // ->join('checkups', 'checkups.room_id = rooms.id','left')
	        ->join('types', 'types.id = stayings.type_id','left');
        return $this->db->get()->row();
	}
}