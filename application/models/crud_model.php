<?php

class crud_model extends CI_Model {

    function __construct() {
        parent::__construct();

    }

    public function insert( $data, $table ) {
        $this->db->insert( $table, $data );
        return $this->db->insert_id();

    }

       public function update($id, $data, $table) {
        $this->db->where('id', $id);
        return $this->db->update($table, $data);
    }

     public function delete($id, $table) {
        $this->db->where('id', $id);
        return $this->db->delete($table);
    }

     public function get_by_id($id, $table) {
        $query = $this->db->get_where($table, array('id' => $id));
        return $query->row();  
    }

    public function get_contact() {
        $query = $this->db->get( 'contact' );

        return $query->result();
    }

    public function get_works() {
        $query = $this->db->get( 'works' );

        return $query->result();
    }

    public function validate_login( $username, $password ) {

        $result = $this->db->get_where( 'admin', array( 'username' => $username, 'password'=>$password ) )->row();
        if ( !empty( $result ) ) {
            return $result;
        } else {
            return false;
        }

    }

    

}