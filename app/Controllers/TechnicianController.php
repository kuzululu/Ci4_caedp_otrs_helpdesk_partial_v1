<?php

namespace App\Controllers;

use App\Controllers\BaseController;
use CodeIgniter\HTTP\ResponseInterface;


// call the model for registration
use App\Models\UserModel;
use App\Models\EdpLogsModel;
use App\Models\EdpHistoryLogsModel;
use CodeIgniter\Exceptions\PageNotFoundExceptions;

class TechnicianController extends BaseController
{

protected $UserModel;
protected $EdpLogsModel;
protected $EdpHistoryLogsModel;
protected $sessionData; //call this every function for sessions

// for security in update
public function __construct(){
// helper("form");
helper(['form', 'shortLink']); // ✅ palitan ito
$this->userModel = new UserModel();
$this->EdpLogsModel = new EdpLogsModel();
$this->EdpHistoryLogsModel = new EdpHistoryLogsModel();
$this->session = session();

// ✅ Iisa lang isulat dito, magagamit sa lahat ng function
$firstName = session()->get('first_name');
$lastName  = session()->get('last_name');
$tech_user_id = session()->get('tech_user_id');
$technician = session()->get("technician");

$this->sessionData = [
    'user_id'      => session()->get('user_id'),
    'full_name'    => $firstName . ' ' . $lastName,
    'initials'     => substr($firstName, 0, 1) . substr($lastName, 0, 1),
    'email'        => session()->get('email'),
    'technician'   => session()->get('technician'),
    'tech_user_id' => session()->get('tech_user_id'),
    'account_type' => session()->get('account_type'),
];

}

public function index()
{
 return view("technician/index", $this->sessionData);
}


// public function completeRecords(){

// // with search query
//  $query = $this->request->getGET("query");

//  if ($query) {
//   // $data["edp_logs"] = $this->EdpLogsModel->like("services", $query)->orlike("status_report", $query)->findAll();	
//  	$data["edp_logs"] = $this->EdpLogsModel->like("services", $query)->orlike("status_report", $query)->paginate(5);
//  }else{
//  	// $data["edp_logs"] = $this->EdpLogsModel->findAll();
//  	$data["edp_logs"] = $this->EdpLogsModel->paginate(5); // ✅ 5 per page
//  }

//  $data["pager"] = $this->EdpLogsModel->pager; // ✅ kailangan sa view


//  $dataAll["edp_logs_all"] = $this->EdpLogsModel->findAll();
//  $dataAll["totalAllRecords"] = count($dataAll["edp_logs_all"]); // count all records

// // return view("technician/index", $this->sessionData, $data); // ✅ gamitin na lang sessionData;
// return view("technician/complete_records", array_merge($this->sessionData, $data, $dataAll));

// }

public function completeRecords()
{
    $query     = $this->request->getGet("query");
    $technician = session()->get('first_name') . ' ' . session()->get('last_name');

    $model = $this->EdpLogsModel->where('technician', $technician)->where('status_report !=', 'Incident Report')->where('TRIM(status_report) !=', '')->orderBy('id', 'DESC');

    if ($query) {$model = $model->groupStart()->like('services', $query)->orLike('status_report', $query)->orLike('remarks', $query)->groupEnd();
    }

    $data['edp_logs']       = $model->paginate(5);
    $data['pager']          = $this->EdpLogsModel->pager;
    $dataAll['edp_logs_all']     = $this->EdpLogsModel->where('technician', $technician)->findAll();
    $dataAll['totalAllRecords']  = count($dataAll['edp_logs_all']);

    return view('technician/complete_records', array_merge($this->sessionData, $data, $dataAll));
}

// FOR FILTER COMPLETE RECORDS
public function filterCompleteRecords()
{
    $query      = $this->request->getGet("query");
    $technician = session()->get('first_name') . ' ' . session()->get('last_name');

    $model = $this->EdpLogsModel->where('technician', $technician)->where('status_report !=', 'Incident Report')->where('TRIM(status_report) !=', '');

    if ($query) {
        $model = $model->groupStart()->like('services', $query)->orLike('status_report', $query)->orLike('remarks', $query)->groupEnd();
    }

    $data['edp_logs'] = $model->findAll(); // ← findAll lang, walang paginate
    
    return view('technician/partials/filterComplete_records_table', $data);
}


// ADD NEW RECORDS 
public function addRecordView(){

// ✅ Generate ticket ID dito
    $uniqueId = str_pad((string) random_int(0, 999999), 6, "0", STR_PAD_LEFT);
    $ticketId = "DBLS-" . $uniqueId;

    $data = array_merge($this->sessionData, [
        'ticketId' => $ticketId,
    ]);

 return view("technician/addNewRecord", array_merge($this->sessionData, $data));
}

public function storeNewRecord(){
 $insertUser = new EdpLogsModel();

$data = array(
	"ticketId" => $this->request->getPOST("insert_ticketId"),
	"date_troubleshoot" => $this->request->getPOST("insert_datetroubleshoot"),
	"services" => $this->request->getPOST("insert_service"),
	"end_user" => $this->request->getPOST("insert_endUser"),
	"problem" => $this->request->getPOST("insert_problem"),
	"assessment" => $this->request->getPOST("insert_asessment"),
	"unit_status" => $this->request->getPOST("insert_unitStatus"),
	"remarks" => $this->request->getPOST("insert_remarks"),
	"remarks_specific" => $this->request->getPOST("insert_remSpecify") ?? "",
	"status_report" => $this->request->getPOST("insert_statusReport"),
	"stats_report_specify" => $this->request->getPOST("insert_statsSpecify") ?? "",
	"technician" => $this->request->getPOST("insert_tech"),
	"tech_user_id" => $this->request->getPOST("insert_techUserid")
 );

$insertUser->insert($data);
 
 // ✅ Specific page
return redirect()->to(base_url('technician/addNewRecord'))->with("success", "Record Successfully Added!");
}

// FOR COMPLETE REPORT PAGE
public function completeReport(){

 // ✅ I-decode ang encrypted id mula sa URL
 $id  = base64_decode(urldecode($this->request->getGet('id')));

 // ✅ I-retrieve ang record
 $record = $this->EdpLogsModel->find($id);

 if (!$record) {
    return redirect()->to(base_url('technician/complete_records'));
  }

 $data = array_merge($this->sessionData, [
        'row' => $record,
    ]);

 return view("technician/complete_report", $data);	
}
// 

public function getNames()
{
	// this function will pass in the javascript filler.js
    $nameModel = new \App\Models\NameArrayModel();
    $records   = $nameModel->getNames();
    
    $names = array_column($records, 'names');
    
    return $this->response->setContentType('application/json')->setJSON($names);
}


// UPDATE COMPLETE REPORT RECORS
public function updateRecord(){

  $db = \Config\Database::connect();

  $id = $this->request->getPost('update_id');

  // Kunin muna ang current record
  $record = $this->EdpLogsModel->find($id);

  // Transaction
  $db->transStart();

  // Insert history
  $db->table('tbl_edp_logs_history')->insert([
        'ticketId'             => $record['ticketId'],
        'date_troubleshoot'    => $record['date_troubleshoot'],
        'services'             => $record['services'],
        'end_user'             => $record['end_user'],
        'problem'              => $record['problem'],
        'assessment'           => $record['assessment'],
        'unit_status'          => $record['unit_status'],
        'remarks'              => $record['remarks'],
        'remarks_specific'     => $record['remarks_specific'],
        'status_report'        => $record['status_report'],
        'stats_report_specify' => $record['stats_report_specify'],
        'technician'           => $record['technician'],
        'update_by'            => $this->sessionData['full_name'],
        'date_time_update'     => date('m/d/Y h:i A')
    ]);

    // Update main table
    $this->EdpLogsModel->update($id, [
        'date_troubleshoot'    => $this->request->getPost('update_datetroubleshoot'),
        'services'             => $this->request->getPost('update_service'),
        'end_user'             => $this->request->getPost('update_endUser'),
        'problem'              => $this->request->getPost('update_problem'),
        'assessment'           => $this->request->getPost('update_asessment'),
        'unit_status'          => $this->request->getPost('update_unitStatus'),
        'remarks'              => $this->request->getPost('update_remarks'),
        'remarks_specific'     => $this->request->getPost('update_remSpecify'),
        'status_report'        => $this->request->getPost('update_statusReport'),
        'stats_report_specify' => $this->request->getPost('update_statsSpecify'),
        'tech_user_id'         => $this->request->getPost('update_techUserId'),
    ]);

    $db->transComplete();

    if ($db->transStatus() === false) {
        return redirect()->to(base_url('technician/complete_records'))->with('error', 'Update failed.');
    }

    return redirect()->to(base_url('technician/complete_records'))->with('success', 'Successfully Updated!');
}


// AJAX RETRIEVE DATA FOR FILE UPLOADING
public function retrieveUploadData(){
 
 // Siguraduhing AJAX request ang pumapasok
 if ($this->request->isAJAX()) {
 	// Kuhanin ang id na ipinasa mula sa AJAX data
 	$id = $this->request->getPOST("uploadFileData");

 	if ($id) {
 	 // Gagamitin ang kasalukuyan mong EdpLogsModel
     $row = $this->EdpLogsModel->find($id);	

     // I-return ang data bilang JSON format
	 return $this->response->setJSON($row);
 	}
 }

// Kung sakaling may error o hindi AJAX
return $this->response->setStatusCode(400)->setJSON(['error' => 'Invalid Request']);
}
//


// UPLOAD DATA 
public function uploadFile()
{
    // Tiyakin na pinindot ang submit button o may POST request
    if ($this->request->getMethod() === 'POST') {
        
        $id = $this->request->getPost('fileUploadId');
        
        // Kunin ang file gamit ang pangalan ng input field sa HTML
        $file = $this->request->getFile('file_upload');

        // I-validate kung may totoong file na pinili at walang error
        if ($id && $file->isValid() && !$file->hasMoved()) {
            
            // AUTOMATIC GENERATION: Gagawa ng random at unique name para iwas patong sa duplicate file names
            $newName = $file->getRandomName();

            // I-mo-move ang file papunta sa 'public/upload/' folder mo
            // Tiyakin na may 'upload' folder ka sa loob ng iyong 'public' directory
            $file->move(FCPATH . 'upload', $newName);

            // I-update ang database gamit ang umiiral mong EdpLogsModel
            $this->EdpLogsModel->update($id, [
                'upload_file' => $newName
            ]);

            // Bumalik sa records page na may success message gamit ang SweetAlert/Flashdata mo
            return redirect()->back()->with('success', 'File successfully uploaded!');
        }
    }

    // Kung sakaling may sumablay o walang file
    return redirect()->back()->with('error', 'Failed to upload file. Please try again.');
}

// GET INCINDENT COUNT
public function getIncidentCount(){

 // Bilangin kung ilang 'Incident Report' ang nasa table gamit ang EdpLogsModel mo
 $count = $this->EdpLogsModel->where("status_report", "Incident Report")->countAllResults();
 return $this->response->setJSON(["count" => $count]);

} 

}

