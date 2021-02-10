<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends My_Controller {

	public function __construct()
	{
		parent::__construct();
        $this->load->model('Dashboard_model','dashboard');
        $this->load->library("Aauth");
	}

	public function index()
	{
	    if (!$this->aauth->is_loggedin()) {
            redirect('/login');
        }
		$data['scripts'] = array('dashboard','autosearch');
        $this->db->where('status', 1);
		$this->db->select('rate');
		$data['rate'] = $this->db->get('rates')->row();
        $data['active']   = 'dashboard';
        $data['title']   = 'Dashboard';
		$data['content'] = 'apps/dashboard';
        $this->page_construct('app', $data);
	}
	public function void($id='')
	{
		$invoice = array('status' => 0 );
		$this->db->where('id',$id);
		$message = ($this->db->update('invoice', $invoice)) ? array('status' => 1) : array('status' => 0);
		echo json_encode($message);
		return '';
	}

	public function get_unpaid()
	{
		$this->db->select('invoice.id')
		 		 ->select("concat(`rooms`.`name`,'\n\r',stayings.staying_name,'\n\r',types.name) as title")
		 		 ->select('stayings.next_paid_date as start')
			->from('stayings')
			->join('rooms', 'rooms.id = stayings.room_id')
            ->join('invoice', 'invoice.id = stayings.last_invoice_id','left')
            ->join('types', 'types.id = stayings.type_id','left')
			->where('stayings.next_paid_date >=', date('Y-m-d H:i:s', strtotime($this->input->post('start'))))
			->where('stayings.next_paid_date <=', date('Y-m-d H:i:s', strtotime($this->input->post('end'))));

		echo json_encode(['stayings' => $this->db->get()->result()]);
	}

}