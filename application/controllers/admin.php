<?php

defined('BASEPATH') OR exit('No direct script access allowed');

    class admin extends My_Controller{
        public function index(){

            $this->load->library('form_validation');
            $this->form_validation->set_rules('uname','User Name','required|alpha');
            $this->form_validation->set_rules('pass','Password','required|max_length[12]');
            if($this->form_validation->run()){
               $uname=$this->input->post('uname');
               $pass=$this->input->post('pass');
               $this->load->model('loginmodel');
               $id=$this->loginmodel->isvalidate($uname,$pass);
               if($id){
                    $this->load->library('session');
                    $this->session->set_userdata('id',$id);
                    return redirect('admin/welcome');
               }else{
                    echo "Details not matched";
               }
               
               
            }else{
                $this->load->view('admin/login');
            }
            
        }
        public function welcome(){
            $this->load->model('loginmodel');
           $articles= $this->loginmodel->articleList();
            $this->load->view('admin/dashboard',['articles'=>$articles]);
        
        }
        public function register(){
            $this->load->view('admin/register');
        }
        
    }
?>