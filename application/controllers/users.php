<?php

defined('BASEPATH') OR exit('No direct script access allowed');


    class users extends My_Controller{
        public function index(){
            $this->load->view('users/articleList');
    }
    }
?>