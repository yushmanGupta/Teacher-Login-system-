<?php
class Login extends CI_Controller {
    
    public function index(){
        $this->load->view('login');
    }
    public function auth(){
        $this->load->model('Teacher_model');
        $username = $this->input->post('username');
        $password = $this->input->post('password');
        $check = $this->Teacher_model->check_login($username, $password);
        if($check){
            // 1. Define Timeout (e.g., 5 minutes)
            // If they closed browser 6 mins ago, we consider them offline and allow new login.
            $timeout_minutes = 5; 
            $time_threshold = date('Y-m-d H:i:s', strtotime("-$timeout_minutes minutes"));
            // 2. Check if someone else is logged in
            // Logic: Is there a session ID? AND Is the activity recent?
            if (!empty($check->current_session_id) && $check->last_activity > $time_threshold && $check->current_session_id != session_id()) {
                // Check if it's NOT the current browser trying to re-login
                // (Optional but good practice
                   echo "<script>
                        alert(' You are already logged in on another device! Please logout there first or wait $timeout_minutes minutes.');
                        window.location.href='" . base_url('login') . "';
                      </script>";
                    return; // STOP HERE
            }
            // 3. If we passed the check, Log them in          
            // Update DB with NEW Session ID
            $this->Teacher_model->update_login_session($check->sno, session_id());
            // Set Session
            $this->session->set_userdata('teacher_id', $check->sno);
            redirect('student/');
            
        } else {
            echo "<script>
            alert('❌ Invalid Username or Password');
            window.location.href='" . base_url('login') . "';
          </script>";
        }
    }

    public function logout(){
        $id = $this->session->userdata('teacher_id');
        
        // 1. Load model and clear DB session
        $this->load->model('Teacher_model');
        $this->Teacher_model->clear_login_session($id);

        // 2. Destroy local session
        $this->session->unset_userdata('teacher_id');
        redirect('login');
    }
}
?>
