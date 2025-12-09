<?php
class Student extends CI_Controller {

    public function __construct(){
        parent::__construct();
        // require login for all Student actions
        if(!$this->session->userdata('teacher_id')){
            redirect('login');
        }
        $this->load->model('Student_model');
        $this->load->library('form_validation');
        $this->load->model('Teacher_model');
        $this->Teacher_model->update_last_activity($this->session->userdata('teacher_id'));
    } 
    // PAGE 1: main form page (loads full form)
    public function index(){
        $this->load->view('student_form'); // main page that has container and loads other pages via AJAX
    }
    // AJAX insert - with validation & sanitization
    public function insert(){
        // validation rules
        $this->form_validation->set_rules('Name','Name','required|trim');
        $this->form_validation->set_rules('roll_no','Roll No','required|numeric|greater_than_equal_to[0]|max_length[3]');
        $this->form_validation->set_rules('phone_no','Phone','required|numeric|exact_length[10]');
        $this->form_validation->set_rules('email','Email','required|valid_email');
        // other rules as needed
        if($this->form_validation->run() == FALSE){
            // return JSON errors
            $errors = [
                'Name' => form_error('Name'),
                'roll_no' => form_error('roll_no'),
                'phone_no' => form_error('phone_no'),
                'email' => form_error('email')
            ];
            echo json_encode(['status'=>'error','errors'=>$errors]);
            return;
        }
    // sanitize all POST values (TRUE for xss_clean)
        $data = $this->input->post(NULL, TRUE);

        $this->Student_model->insert_student($data);
        echo json_encode(['status'=>'success','message'=>'Student added']);
    }
    public function get_all_names_json(){
    // Fetch only necessary fields to make it fast
    $students = $this->db->select('Name, roll_no')->get('student_details')->result();
    $list = [];
    foreach($students as $s){
        // Format: "Ayushman (101)" so users can distinguish duplicates
        $list[] = $s->Name . " (" . $s->roll_no . ")";
    }
    echo json_encode($list);
}
    // Called by modify page: find student by name and return details (JSON)
    public function get_by_name($name = NULL){
        $name = $this->input->post('name') ?? $name;
        if(!$name) { echo json_encode(['status'=>'error','message'=>'No name']); return; }
        $realName=$name;
        if(strpos($name, '(') !== false){
        $nameParts = explode('(', $name);
        $realName = trim($nameParts[0]);
        }
        $row = $this->Student_model->get_student_by_name($realName);
        if($row) echo json_encode(['status'=>'success','data'=>$row]);
        else{
            echo json_encode(['status'=>'error','message'=>'Student not found (Searched for: '.$realName.')']);
        }
    }


    // PAGE 3: find/table page (returns the HTML table view with DataTables)
    public function find_data(){
        $students = $this->Student_model->get_students();

        foreach($students as $s){
        echo "<tr>
                <td>{$s->Name}</td>
                <td>{$s->roll_no}</td>
                <td>{$s->address}</td>
                <td>{$s->parents_name}</td>
                <td>{$s->phone_no}</td>
                <td>{$s->email}</td>
                <td>{$s->dob}</td>
              </tr>";
    }
}
    // Update (AJAX) — UI can't change 'status'
    public function update(){
        $this->form_validation->set_rules('Name','Name','required|trim');
        $this->form_validation->set_rules('roll_no','Roll No','required|numeric|max_length[3]');
        $this->form_validation->set_rules('phone_no','Phone','required|numeric|exact_length[10]');
        $this->form_validation->set_rules('email','Email','required|valid_email');
        if($this->form_validation->run() == FALSE){
            $errors = [
                'Name' => form_error('Name'),
                'roll_no' => form_error('roll_no'),
                'phone_no' => form_error('phone_no'),
                'email' => form_error('email')
            ];
            echo json_encode(['status'=>'error','errors'=>$errors]);
            return;
        }
        $id = $this->input->post('sno');
        $data = $this->input->post(NULL, TRUE);
        $this->Student_model->update_student($id, $data);
        echo json_encode(['status'=>'success','message'=>'Updated']);
    }
    // show row by id (used by edit flow in table)
    public function getStudent($id){
        $row = $this->Student_model->get_student_by_id($id);
        echo json_encode($row);
    }

   public function export_excel(){
    // 1. Load the Autoloader (This is the key fix)
    require FCPATH . 'vendor/autoload.php';
    $students = $this->Student_model->get_all_students_array();
    // 2. Create Spreadsheet
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    // Header row
  $sheet->setCellValue('A1', 'S.No');
    $sheet->setCellValue('B1', 'Roll No');
    $sheet->setCellValue('C1', 'Name');
    $sheet->setCellValue('D1', 'Parents Name');
    $sheet->setCellValue('E1', 'Address');
    $sheet->setCellValue('F1', 'Phone');
    $sheet->setCellValue('G1', 'Email');
    $sheet->setCellValue('H1', 'DOB');
    $sheet->getStyle("A1:H1")->getFont()->setBold(true);
    // Data rows
    $row = 2; $count = 1;
    foreach ($students as $s) {
        $sheet->setCellValue('A'.$row, $count++);
        // Keys below must match your DB column names EXACTLY
        $sheet->setCellValue('B'.$row, $s['roll_no']);
        $sheet->setCellValue('C'.$row, $s['Name']);         // Capital 'N' as per your DB
        $sheet->setCellValue('D'.$row, $s['parents_name']); 
        $sheet->setCellValue('E'.$row, $s['address']);
        $sheet->setCellValue('F'.$row, $s['phone_no']);     // 'phone_no' as per DB
        $sheet->setCellValue('G'.$row, $s['email']);
        $sheet->setCellValue('H'.$row, $s['dob']);
        $row++;
    }
   foreach (range('A','H') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $filename = "students_" . date('Ymd') . ".xlsx";

    // 3. Clean Output Buffer to prevent corrupt file warning
    if (ob_get_contents()) ob_end_clean();

    // 4. Set Correct Headers
    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="'.$filename.'"');
    header('Cache-Control: max-age=0');

    $writer->save("php://output");
    exit;
}
   //for pdf 
public function export_pdf(){
    // 1. Load the Composer Autoloader (Fixes the "No such file" error)
    require FCPATH . 'vendor/autoload.php';    
    // Use the same array method that worked for Excel to ensure data exists
    $data['students'] = $this->Student_model->get_all_students_array();
    // 2. Initialize Dompdf
    $dompdf = new \Dompdf\Dompdf();  
    // 3. Load View
    // Ensure you have created application/views/student_pdf.php
    $html = $this->load->view('student_pdf', $data, true);
    $dompdf->loadHtml($html);
    $dompdf->setPaper('A4', 'portrait');
    $dompdf->render(); 
    // Attachment: 0 = Open in Browser, 1 = Download
    $dompdf->stream("students.pdf", array("Attachment" => 1));
}
public function delete($id){
        $this->Student_model->delete_student($id);
        echo json_encode(['status'=>'success']);        
    }


 public function export_excel_range() {
    // 1. Get dates from URL
    $from_date = $this->input->post('from_date');
    $to_date = $this->input->post('to_date');

    if (!$from_date || !$to_date) {
        echo "Please select valid dates.";
        return;
    }
  // 2. Load Autoloader
    require FCPATH . 'vendor/autoload.php';
    // 3. Get FILTERED data from Model
    $students = $this->Student_model->get_students_by_date_range($from_date, $to_date);
    if (empty($students)) {
        echo "<script>alert('No records found for this date range'); window.close();</script>";
        return;
    }
    // 4. Create Spreadsheet
    $spreadsheet = new \PhpOffice\PhpSpreadsheet\Spreadsheet();
    $sheet = $spreadsheet->getActiveSheet();
    // Headers
    $sheet->setCellValue('A1', 'S.No');
    $sheet->setCellValue('B1', 'Roll No');
    $sheet->setCellValue('C1', 'Name');
    $sheet->setCellValue('D1', 'Parents Name');
    $sheet->setCellValue('E1', 'Address');
    $sheet->setCellValue('F1', 'Phone');
    $sheet->setCellValue('G1', 'Email');
    $sheet->setCellValue('H1', 'DOB');
    $sheet->setCellValue('I1', 'Submit Date'); // Added this column
    $sheet->getStyle("A1:I1")->getFont()->setBold(true);

    // Data Rows
    $row = 2; 
    $count = 1;
    foreach ($students as $s) {
        $sheet->setCellValue('A'.$row, $count++);
        $sheet->setCellValue('B'.$row, $s['roll_no']);
        $sheet->setCellValue('C'.$row, $s['Name']);
        $sheet->setCellValue('D'.$row, $s['parents_name']);
        $sheet->setCellValue('E'.$row, $s['address']);
        $sheet->setCellValue('F'.$row, $s['phone_no']);
        $sheet->setCellValue('G'.$row, $s['email']);
        $sheet->setCellValue('H'.$row, $s['dob']);
        // Assuming you have a 'submission_date' or 'created_at' column
        $sheet->setCellValue('I'.$row, $s['submit_date']); 
        $row++;
    }
    // Auto-size columns
    foreach (range('A','I') as $col) {
        $sheet->getColumnDimension($col)->setAutoSize(true);
    }
    // 5. Download
    $filename = "students_" . $from_date . "_to_" . $to_date . ".xlsx";
    
    if (ob_get_contents()) ob_end_clean();

    header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    header('Content-Disposition: attachment; filename="'.$filename.'"');
    header('Cache-Control: max-age=0');

    $writer = new \PhpOffice\PhpSpreadsheet\Writer\Xlsx($spreadsheet);
    $writer->save("php://output");
    exit;
}
    

}
?>
