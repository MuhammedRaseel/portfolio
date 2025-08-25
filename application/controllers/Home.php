<?php
defined('BASEPATH') or exit('No direct script access allowed');

/**
 *
 * @property CI_Loader        $load
 * @property CI_Input         $input
 * @property CI_Session       $session
 * @property CI_Form_validation $form_validation
 * @property Crud_model       $crud_model
 */
class Home extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('crud_model');
        $this->load->library('form_validation');
        $this->load->library('session');
    }

    public function index()
    {
        $data['works'] = $this->crud_model->get_works();
        $this->load->view('index', $data);
    }

    public function contact_form()
    {
        // Backend validation rules
        $this->form_validation->set_rules('name', 'Name', 'required|min_length[2]');
        $this->form_validation->set_rules('email', 'Email', 'required|valid_email');
        $this->form_validation->set_rules('phone', 'Phone', 'required|numeric|min_length[10]');
        $this->form_validation->set_rules('subject', 'Subject', 'required');
        $this->form_validation->set_rules('message', 'Message', 'required');

        if ($this->form_validation->run() === FALSE) {
            // Send errors back
            $this->session->set_flashdata('error', validation_errors());
            redirect('home');
        } else {
            $contact = array(
                'name'    => $this->input->post('name', TRUE),
                'email'   => $this->input->post('email', TRUE),
                'phone'   => $this->input->post('phone', TRUE),
                'subject' => $this->input->post('subject', TRUE),
                'messege' => $this->input->post('message', TRUE),
            );

            $result = $this->crud_model->insert($contact, 'contact');

            if ($result) {
                $this->session->set_flashdata('success', '✅ Thank you for contacting me!');
            } else {
                $this->session->set_flashdata('error', '❌ Error in form submission.');
            }
        redirect('home#contact');
        //htfuyh
        }
    }
}
