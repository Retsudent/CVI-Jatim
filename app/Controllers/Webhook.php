<?php

namespace App\Controllers;

use App\Models\Model_app;

class Webhook extends BaseController
{
	protected $session;
	protected $model_app;
	protected $request;
	protected $uuid;
	
	public function __construct()
	{
		$this->session = session();
		$this->model = new Model_app;
		$this->request = \Config\Services::request();
		$this->uuid = new \Ramsey\Uuid\UuidFactory();
	}
	
	public function index(){
		$this->response->setHeader('Content-Type', 'application/json');
		
		$content = json_decode(file_get_contents('php://input'), true);
		
		if(isset($content)){
			$id = $content['id'];
			$pushName = $content['pushName'];
			$isGroup = $content['isGroup'];
			if ($isGroup == true) {
				$subjectGroup = $content['group']['subject'];
				$ownerGroup = $content['group']['owner'];
				$decriptionGroup = $content['group']['desc'];
				$partisipanGroup = $content['group']['participants'];
			}
			$message = $content['message'];
			$phone = $content['phone'];
			$messageType = $content['messageType'];
			$file = $content['file'];
			$mimeType = $content['mimeType'];
			$deviceId = $content['deviceId'];
			$sender = $content['sender'];
			$timestamp = $content['timestamp'];
			
			$data=array(
				'id_message'=>$id,
				'device_id'=>$deviceId,
				'phone'=>$phone,
				'pushname'=>$pushName,
				'message'=>$message,
				'message_type'=>$messageType,
				'sender'=>$sender,
				'status_pesan'=>1,
				'created_at'=>date('Y-m-d H:i:s'),
			);
			$this->model->insertData('tbl_wagateway',$data);
			
			$cekpesan = $this->model->getLastMessage($phone);
			if(!empty($cekpesan)){
				foreach($cekpesan as $row){
					$lastmessage = $row->message;
					$textx['keyword']= $row->message;
				}
			} else {
				$lastmessage = $message;
				$textx['keyword'] = $message;
			}
			
			$dtbot = $this->model->getSelectedData('tbl_whatsapp_bot',$textx)->getResult();
			foreach($dtbot as $row){
				$idwabot = $row->id_wabot;
				if($row->jenis_bot=='text'){
					/*
					$payload[] = [
						'category' => 'text',
						'message' => $row->konten_isi,
					];
					*/
					
					$payload[] = [
						'category' => 'template',
						'message' => '{
							"title":{"type":"text","content":"'.$row->konten_header.'"},
							"buttons":{"quickReply":["Kembali","Menu Utama","Selesai"]},
							"content":"'.$row->konten_isi.'",
							"footer":"'.$row->konten_footer.'"
						}'
					];
				} else if($row->jenis_bot=='list'){
					$dtlist = json_encode($this->model->getDataList($idwabot));
					$payload[] = [
						'category' => 'list',
						'message' => '{
							"title":"'.$row->konten_header.'",
							"description":"'.$row->konten_isi.'",
							"buttonText":"Pilih Menu",
							"lists":'.$dtlist.',
							"footer":"'.$row->konten_footer.'"
						}'
					];
				} else if($row->jenis_bot=='image'){
					$payload[] = [
						'category' => 'image',
						'caption' => $row->konten_isi,
						'urlFile' => 'https://cdn-asset.jawapos.com/wp-content/uploads/2019/01/keluarga-pawang-di-jepang-maafkan-macan-putih-yang-membunuhnya_m_.jpg'
					];
				} else if($row->jenis_bot=='document'){
					$payload[] = [
						'category' => 'document',
						'urlFile' => 'https://africau.edu/images/default/sample.pdf'
					];

				} else if($row->jenis_bot=='video'){
					$payload[] = [
						'category' => 'video',
						'caption' => $row->konten_isi,
						'urlFile' => 'http://techslides.com/demos/sample-videos/small.mp4'
					];

				} else if($row->jenis_bot=='template'){
					$payload[] = [
						'category' => 'template',
						'message' => '{
							"title":{"type":"image","content":"https:\/\/cdn-asset.jawapos.com\/wp-content\/uploads\/2019\/01\/keluarga-pawang-di-jepang-maafkan-macan-putih-yang-membunuhnya_m_.jpg"},
							"buttons":{"url":{"display":"wablas.com","link":"https:\/\/wablas.com"},"call":{"display":"contact us","phone":"081223644660"},"quickReply":["reply 1","reply 2"]},
							"content":"sending template message...",
							"footer":"footer template here"
						}'
					];

				}
				
				echo json_encode(['data' => $payload]);
			}
			
		}
	}
	
	public function test(){
		
	}
}
