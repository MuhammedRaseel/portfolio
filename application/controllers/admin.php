<?php
defined('BASEPATH') OR exit('No direct script access allowed');

/**
 * Admin Controller
 *
 * @property CI_Loader        $load
 * @property CI_Input         $input
 * @property CI_Session       $session
 * @property CI_Upload        $upload
 * @property Crud_model       $crud_model
 */
class Admin extends CI_Controller {

    public function __construct() {
        parent::__construct();

        // Check session
        if (!isset($this->session->userdata['admin_id'])) {
            redirect('login');
        }

        // Load model and libraries
        $this->load->model('crud_model');
        $this->load->library('upload');
        $this->load->library('session');
    }

    public function index() {
        $data['data_list'] = $this->crud_model->get_contact();
        $data['work_list'] = $this->crud_model->get_works();
        $this->load->view('admin/service', $data);
    }

    // public function work() {
    //     $this->load->view('admin/work_admin');
    // }

    public function add_work() {
        $project_type = $this->input->post('project_type');
        $client       = $this->input->post('client');
        $duration     = $this->input->post('duration');
        $budget       = $this->input->post('budget');
        $task         = $this->input->post('task');
        $url          = $this->input->post('url');
        $title        = $this->input->post('title');
        $about        = $this->input->post('about');
        $image        = '';

        if ($_FILES['image']['name'] != null) {
            $config['upload_path']   = FCPATH . 'uploads/works/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if (!$this->upload->do_upload("image")) {
                $this->session->set_flashdata('error_msg', $this->upload->display_errors());
                redirect('admin/work');
            } else {
                $image_data = $this->upload->data();
                $image      = $image_data['file_name'];
            }
        }

        $add_work = array(
            'project_type' => $project_type,
            'client'       => $client,
            'duration'     => $duration,
            'budget'       => $budget,
            'task'         => $task,
            'url'          => $url,
            'title'        => $title,
            'about'        => $about,
            'image'        => $image,
        );

        $result = $this->crud_model->insert($add_work, 'works');
        if ($result) {
            $this->session->set_flashdata('success_message', 'Your work was added');
            redirect('admin');
        }
    }

    public function edit_work($id) {
        $data['work'] = $this->crud_model->get_by_id($id, 'works');
        
        if (empty($data['work'])) {
            $this->session->set_flashdata('error_message', 'Work item not found.');
            redirect('admin');
        }
        
        $this->load->view('admin/edit_work', $data);
    }

    public function update_work() {
        $id        = $this->input->post('id');
        $old_image = $this->input->post('old_image');
        $image     = $old_image; // default

        if (isset($_FILES['image']) && $_FILES['image']['name'] != '') {
            $config['upload_path']   = FCPATH . 'uploads/works/';
            $config['allowed_types'] = 'gif|jpg|jpeg|png';
            $config['encrypt_name']  = TRUE;

            $this->upload->initialize($config);

            if ($this->upload->do_upload('image')) {
                $upload_data = $this->upload->data();
                $image       = $upload_data['file_name'];

                if (file_exists($config['upload_path'] . $old_image)) {
                    unlink($config['upload_path'] . $old_image);
                }
            } else {
                $this->session->set_flashdata('error_message', $this->upload->display_errors());
                redirect('admin/edit_work/' . $id);
            }
        }

        $updated_data = array(
            'project_type' => $this->input->post('project_type'),
            'client'       => $this->input->post('client'),
            'duration'     => $this->input->post('duration'),
            'budget'       => $this->input->post('budget'),
            'task'         => $this->input->post('task'),
            'url'          => $this->input->post('url'),
            'title'        => $this->input->post('title'),
            'about'        => $this->input->post('about'),
            'image'        => $image
        );

        $result = $this->crud_model->update($id, $updated_data, 'works');

        if ($result) {
            $this->session->set_flashdata('success_message', 'Work has been updated successfully.');
        } else {
            $this->session->set_flashdata('error_message', 'Failed to update work.');
        }
        redirect('admin');
    }

    public function delete_work($id) {
        $work = $this->crud_model->get_by_id($id, 'works');
        
        $result = $this->crud_model->delete($id, 'works');

        if ($result) {
            if ($work && !empty($work->image) && file_exists(FCPATH . 'uploads/works/' . $work->image)) {
                unlink(FCPATH . 'uploads/works/' . $work->image);
            }
            $this->session->set_flashdata('success_message', 'Work has been deleted successfully.');
        } else {
            $this->session->set_flashdata('error_message', 'Failed to delete work.');
        }
        redirect('admin');
    }
}
