<?php
defined( 'BASEPATH' ) OR exit( 'No direct script access allowed' );

class Login extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model( 'crud_model' );
    }

    public function index() {
        $this->load->view( 'login_form' );

    }
    public function check_admin(){
        if( $_POST ){
            $username=$this->input->post('username');
            $password=$this->input->post('password');
            
            $result=$this->crud_model->validate_login($username,$password);
            if($result){
                $admin=array(
                'admin_id'=>$result->id,
                'username'=>$username,
                'is_login'=>TRUE
                );
                $this->session->set_userdata( $admin );
                redirect('admin');
            }else {
                $this->session->set_flashdata( 'error_msg', 'E-mail or Password is wrong.please try again!' );
                redirect( 'login' );
            }
        }
    }
}