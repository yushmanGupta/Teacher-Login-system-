<?php
class Student_model extends CI_Model {

    public function __construct(){
        parent::__construct();
         date_default_timezone_set('Asia/Kolkata');
    }

    public function insert_student($data){
         //fix DOB
         if(isset($data['dob']) && !empty($data['dob'])){
        $dob = DateTime::createFromFormat('d-m-Y', $data['dob']);
        if ($dob) {
        $data['dob'] = $dob->format('Y-m-d');
    } else {
        $data['dob'] = NULL; // If user entered invalid date
    }
    }
        // Remove any status if sent by client (protect status)
        if(isset($data['status'])) unset($data['status']);

        $data['submit_date'] = date('Y-m-d');
        $data['submit_time'] = date('H:i:s');
        // created and modified are the same at insert
        //$data['modified_date'] = date('Y-m-d');
       // $data['modified_time'] = date('H:i:s');
        // status defaults to 1 at DB level; don't overwrite it unless DB requires
        return $this->db->insert('student_details', $data);
    }
    public function get_students(){
         $this->db->order_by('name', 'ASC');
        return $this->db->get('student_details')->result();
    }
    public function get_student_by_id($id){
        return $this->db->get_where('student_details', ['sno' => $id])->row();
    }
    // get by name (for modify page's "show details by name")
    public function get_student_by_name($name){
        return $this->db->get_where('student_details', ['Name' => $name])->row();
    }
    public function update_student($id, $data){
        
        // --- STEP 1: FETCH OLD DATA BEFORE UPDATING ---
        $this->db->where('sno', $id);
        $old_data = $this->db->get('student_details')->row_array();
        // --- STEP 2: INSERT OLD DATA INTO HISTORY TABLE ---
        if ($old_data) {
            $history_data = array(
                'original_student_id' => $old_data['sno'],
                'Name'                => $old_data['Name'],
                'roll_no'             => $old_data['roll_no'],
                'address'             => $old_data['address'],
                'parents_name'        => $old_data['parents_name'],
                'phone_no'            => $old_data['phone_no'],
                'email'               => $old_data['email'],
                'dob'                 => $old_data['dob'],
                'action_type'         => 'UPDATE', // Mark as Update
                'modified_at'         => date('Y-m-d H:i:s')
            );
            $this->db->insert('student_history', $history_data);
        }
        // -----------------------------------------------
   // Your existing logic continues...
        $dob = DateTime::createFromFormat('d-m-Y', $data['dob']);
        if ($dob) {
            $data['dob'] = $dob->format('Y-m-d');
        }
        if(isset($data['status'])) unset($data['status']);       
        // update modified date/time
        $data['modified_date'] = date('Y-m-d');
        $data['modified_time'] = date('H:i:s');
        $this->db->where('sno', $id);
        return $this->db->update('student_details', $data);
    }
    public function delete_student($id){
        
        // --- STEP 1: FETCH DATA BEFORE DELETING ---
        $this->db->where('sno', $id);
        $old_data = $this->db->get('student_details')->row_array();
        // --- STEP 2: SAVE TO HISTORY ---
        if ($old_data) {
            $history_data = array(
                'original_student_id' => $old_data['sno'],
                'Name'                => $old_data['Name'],
                'roll_no'             => $old_data['roll_no'],
                'address'             => $old_data['address'],
                'parents_name'        => $old_data['parents_name'],
                'phone_no'            => $old_data['phone_no'],
                'email'               => $old_data['email'],
                'dob'                 => $old_data['dob'],
                'action_type'         => 'DELETE', // Mark as Deleted
                'modified_at'         => date('Y-m-d H:i:s')
            );
            $this->db->insert('student_history', $history_data);
        }      // -----------------------------------------
        return $this->db->delete('student_details', ['sno' => $id]);
    }
 
    public function search_student_like($term){
        $this->db->like('Name', $term);
        return $this->db->get('student_details')->result();
    }
    public function get_all_students_array() {
        return $this->db->get('student_details')->result_array(); // For Excel export if needed
    }

    public function get_students_by_date_range($from, $to) {
    // Ensure dates include the full day
    // If your DB column is DATETIME, we need to cover 00:00:00 to 23:59:59
     $this->db->where('DATE(submit_date) >=', $from);
    $this->db->where('DATE(submit_date) <=', $to);
    // If your DB column is just DATE, you can use:
    // $this->db->where('submission_date >=', $from);
    // $this->db->where('submission_date <=', $to);
     $query = $this->db->get('student_details'); 
     
     // Make sure table name matches
    return $query->result_array();
}
}
?>
