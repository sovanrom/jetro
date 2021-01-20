<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Category extends MY_Controller {

	public function __construct()
	{
		parent::__construct();
		$this->load->model('Category_model', 'category');
	}

	public function index()
	{
		$data['scripts'] = array('category','autosearch');
		$data['active'] = 'category';
		$data['title'] = 'Categories';
		$data['content'] = 'apps/category/index';
        $this->page_construct('app', $data);
	}
	public function all()
	{
		echo $this->category->all();
	}

	public function create()
	{
		if (!empty($this->input->post())) {
			$category = array(
				'pref' => $this->input->post('pref'),
				'khmer' => $this->input->post('khmer'),
				'latin' => $this->input->post('latin'),
				'parent' => $this->input->post('parent'),
				'parent' => $this->input->post('parent'),
				'description' => $this->input->post('description'),
				'created_at' => $this->timestamp,
				'created_by' => $this->user,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->category->insert($category)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['parents'] = $this->category->select('categories','latin');
		$this->load->view('apps/category/create',$data);
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$category = array(
				'pref' => $this->input->post('pref'),
				'khmer' => $this->input->post('khmer'),
				'parent' => $this->input->post('parent'),
				'latin' => $this->input->post('latin'),
				'description' => $this->input->post('description'),
				'updated_at' => $this->timestamp,
				'updated_by' => $this->user,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->category->update($id, $category)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['category'] = $this->category->get_by_id($id);
		$data['parents'] = $this->category->select('categories','latin');
		$this->load->view('apps/category/edit', $data);
	}
	public function select2()
	{
		echo json_encode(['items' => $this->category->select2($this->input->post('search'),'latin')]);
	}
}