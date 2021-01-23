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
				'name' => $this->input->post('name'),
				'description' => $this->input->post('description'),
				'created_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->category->insert($category)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$this->load->view('apps/category/create');
	}

	public function edit($id)
	{
		if (!empty($this->input->post())) {
			$category = array(
				'pref' => $this->input->post('pref'),
				'name' => $this->input->post('name'),
				'description' => $this->input->post('description'),
				'updated_at' => $this->timestamp,
				'status' => ($this->input->post('status') == 'on') ? 1 : 0
			);
			$message = ($this->category->update($id, $category)) ? array('status' => 1) : array('status' => 0);
			echo json_encode($message);
			return '';
		}
		$data['category'] = $this->category->get_by_id($id);
		$this->load->view('apps/category/edit', $data);
	}
	public function select2()
	{
		echo json_encode(['items' => $this->category->select2($this->input->post('search'),'latin')]);
	}
}