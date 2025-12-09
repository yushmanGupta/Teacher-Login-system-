<?php
class Teacher_model extends CI_Model {  
    public function check_login($username, $password){
        return $this->db->get_where('teacher', [
            'Name' => $username,
            'password' => $password
        ])->row();
    }
    // 1. Update Session ID when logging in
    public function update_login_session($sno, $session_id) {
        $data = array(
            'current_session_id' => $session_id,
            'last_activity' => date('Y-m-d H:i:s')
        );
        $this->db->where('sno', $sno); // Assuming 'sno' is your primary key
        $this->db->update('teacher', $data);
    }
    // 2. Clear Session when logging out
    public function clear_login_session($sno) {
        $data = array(
            'current_session_id' => NULL,
            'last_activity' => NULL
        );
        $this->db->where('sno', $sno);
        $this->db->update('teacher', $data);
    }
    // 3. Update 'Last Activity' (Heartbeat)
    public function update_last_activity($sno) {
        $this->db->where('sno', $sno);
        $this->db->update('teacher', ['last_activity' => date('Y-m-d H:i:s')]);
    }
}
?>
