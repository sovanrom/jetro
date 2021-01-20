<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permission extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
        $this->load->library('form_validation');
        $this->load->model('Permission_model', 'permission');
	}
    public function index()
    {
        $data['scripts'] = array('permission','autosearch');
        $data['active'] = 'permissions';
        $data['title'] = 'Permission';
        $data['content'] = 'apps/permission/index';
        $this->page_construct('app', $data);
    }
    public function all()
    {
        echo $this->permission->all();
    }
    // edit
    function edit($id=0){
        $this->form_validation->set_rules('group_name', 'group_name', 'trim|required');
        $this->form_validation->set_rules('definition', 'definition', 'trim');

        // validation from check up
        if ($this->form_validation->run() == true) {
            $id = $this->input->post('group_id');
            $data = [
                'name'          => $this->input->post('group_name'),
                'definition'    => $this->input->post('definition'),
                'status'        => empty($this->input->post('status'))?0:1
            ];

        }
        //
        if ($this->form_validation->run() == true) {
            if($id){
                //group update
                $this->permission->update($id,$data);
            }else{
                //insert group
                $this->permission->insert($data);

                //permission
                $data_group = [
                    'group_id'      => $this->db->insert_id()
                ];
                $this->db->insert("permissions",$data_group);
            }
            echo json_encode(array('status' => 1));

        } else {
            $page_data['error']         = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            //
            $page_data['permission']    = $this->permission->get_by_id($id);
            $page_data['page']          = 'permission';
            $page_data['page_title']    = 'edit_permission';
            $this->load->view('apps/permission/edit', $page_data);
        }
    }

    /*--------------------- group permission -------- --*/
    function group_permission($id=''){

        $this->form_validation->set_rules('building', 'building', 'trim');
        if ($this->form_validation->run() == true) {
            $data = [
                'building-index'                => $this->input->post('building-index'),
                'building-edit'                 => $this->input->post('building-edit'),
                'building-add'                  => $this->input->post('building-add'),

                'staying-index'                 => $this->input->post('staying-index'),
                'staying-edit'                  => $this->input->post('staying-edit'),
                'staying-add'                   => $this->input->post('staying-add'),

                'floor-index'                   => $this->input->post('floor-index'),
                'floor-edit'                    => $this->input->post('floor-edit'),
                'floor-add'                     => $this->input->post('floor-add'),

                'room-index'                    => $this->input->post('room-index'),
                'room-edit'                     => $this->input->post('room-edit'),
                'room-add'                      => $this->input->post('room-add'),

                'usage-index'                   => $this->input->post('usage-index'),
                'usage-edit'                    => $this->input->post('usage-edit'),
                'usage-add'                     => $this->input->post('usage-add'),

                'type-index'                    => $this->input->post('type-index'),
                'type-edit'                     => $this->input->post('type-edit'),
                'type-add'                      => $this->input->post('type-add'),

                'price-index'                   => $this->input->post('price-index'),
                'price-edit'                    => $this->input->post('price-edit'),
                'price-add'                     => $this->input->post('price-add'),

                'rate-index'                   => $this->input->post('rate-index'),
                'rate-edit'                    => $this->input->post('rate-edit'),
                'rate-add'                     => $this->input->post('rate-add'),

                'room_payment-index'            => $this->input->post('room_payment-index'),
                'room_payment-edit'             => $this->input->post('room_payment-edit'),
                'room_payment-add'              => $this->input->post('room_payment-add'),
                'room_payment-print'           => $this->input->post('room_payment-print'),

                'payment_transaction-index'            => $this->input->post('payment_transaction-index'),
                'payment_transaction-edit'             => $this->input->post('payment_transaction-edit'),
                'payment_transaction-pay'           => $this->input->post('payment_transaction-pay'),
                'payment_transaction-print'           => $this->input->post('payment_transaction-print'),

                'reservation-index'             => $this->input->post('reservation-index'),
                'reservation-edit'              => $this->input->post('reservation-edit'),
                'reservation-add'               => $this->input->post('reservation-add'),

                'user-index'                    => $this->input->post('user-index'),
                'user-edit'                     => $this->input->post('user-edit'),
                'user-add'                      => $this->input->post('user-add'),

                'permission-index'              => $this->input->post('permission-index'),
                'permission-edit'               => $this->input->post('permission-edit')
            ];
        }

        //
        if ($this->form_validation->run() == true) {
            $this->db->where('group_id', $id);
            $this->db->update('permissions', $data);

            $this->session->set_flashdata('message','Group permission edited');
            redirect('admin/permission/group_permission/'.$id);

        } else {
            $page_data['error']    = validation_errors() ? validation_errors() : $this->session->flashdata('error');

            $page_data['id']    = $id;
            $page_data['p']     = $this->permission->getGroupPermissions($id);
            $page_data['group'] = $this->permission->getUserGroupById($id);

            $page_data['active']  = 'permissions';
            $page_data['selected']  = 'permission';
            $page_data['content']  = 'apps/permission/group_permission';
            $page_data['page_title'] = 'group_permission';
            $this->page_construct('app', $page_data);
        }
    }
}