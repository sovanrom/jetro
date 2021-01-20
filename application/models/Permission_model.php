<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Permission_model extends MY_Model
{

    protected $table = 'aauth_groups';

    public function __construct()
    {
        parent::__construct();
    }

    public function all()
    {
        $this->load->library('datatables');
        $this->datatables->select('id')
            ->select('name')
            ->select('definition')
            ->from($this->table)
            ->where('status', 1)
            ->where('id not in(1)');

        $edit = "   <a href='" . base_url('admin/permission/group_permission/$1') . "' title='edit'><i class='entypo-list'></i></a>
                    <a href='" . base_url('admin/permission/edit/$1') . "' class='edit' title='edit'><i class='entypo-pencil'></i></a>
                    ";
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

    public function getUserGroupById($id)
    {
        $q = $this->db->get_where($this->table, ['id' => $id], 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return false;
    }


    public function getGroupPermissions($id)
    {
        $q = $this->db->get_where('permissions', ['group_id' => $id], 1);
        if ($q->num_rows() > 0) {
            return $q->row();
        }
        return false;

    }
}