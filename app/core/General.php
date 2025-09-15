<?php

class General extends Controller {

	public static function expectedParams($requiredParams = null, $post = null){
		$result = array(
			"status" => false,
		);
		if($requiredParams === null || $post === null){
			$result["msg"] = "no data were sent to the server";
			$result["info"] = "either required param is null or no post data was send";
		}else{
			$completeParams = false;
			$isAssoc = (new static)->isAssoc($requiredParams);
			foreach ($requiredParams as $key => $value) {
				$usedKey = ($isAssoc) ? $key : $value;
				if(empty($post[$usedKey]) || (isset($post[$usedKey]) && ($post[$usedKey] == "" || $post[$usedKey]== "false"))){
					$notSendData = ($isAssoc) ? $value : $usedKey;
					$result["text"] = "This data was not send :";
					$result["msg"] = "This data was not send : <strong>[{$notSendData}]</strong>";
					$result["not_send_data"] = $usedKey;
				break;
				}
				if(empty(next($requiredParams))){
					$checkSession = (new static)->check_session();
					$result['status'] = $checkSession['status'];
					!empty($checkSession['msg']) ? $result['msg'] = $checkSession['msg'] : null ;
				}
			}
		}
		return $result;
	}
	
	private function check_session(){
		$result = array(
			"status" => false,
			"msg" => "It's seems you don't have the required session to do this action or your session had been expired.<br>Please re log your account from portal.ukrida.ac.id and try again.<br>If the problem persist please contact PTI - Software for further help.<br><br>Thank you for your understanding",
		);
		$requiredSession = array(
			'UkridaID',
			'apps_priv'
		);
		foreach ($requiredSession as $key => $value){
			if(empty($_SESSION[$value])){
				$result["msg"] = "This data was not send : ".$value;
				$result["not_send_data"] = $value;
			break;
			}
			if(empty($requiredSession[$key + 1])){
				$result = array(
					'status' => true,
				);
			}
		}
		return $result;
	}

	private function isAssoc(array $arr){
		if (array() === $arr) return false;
		return array_keys($arr) !== range(0, count($arr) - 1);
	}

	public function trim_input($data = null){
		if(empty($data))
			return false;
		$arrayInput = array();
		if(!is_array($data)){
			array_push($arrayInput, trim(preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $data)));
		}else{
			$arrayInput = $data;
		}
		$data = $this->trimValue($arrayInput);
		return $data;
	}

	private function trimValue($data){
		foreach ($data as $key => $value) {
			$data[$key] = (!is_array($value)) ?  trim(preg_replace('/[\x00-\x1F\x7F-\xFF]/', '', $value)) : $this->trimValue($value);
		}
		return $data;
	}

	public static function read_csv($path, $delimiter = ";", $unlink = 0){
        $csvData = array();
        $row = 0;
        $name = array();
        $status = false;
        $total = 0;
        if (file_exists($path)){
            if (($handle = fopen($path, "r")) !== FALSE) {
                while (($data = fgetcsv($handle, 1000, $delimiter)) !== FALSE) {
                    foreach ($data as $key => $value){
                        if($row == 0){
                            $name[$key] = $value;
                        }else{
                            $assocName = $name[$key];
                            $csvData[$row -1][$assocName] = $value;
                        }
                    }
                    $row++;
                }
                fclose($handle);
                $total = $row - 2;
                $status = true;
                if($unlink){
                    unlink($path);
                }
            }
            $result = array(
                'status' => $status, 
                'data' => $csvData, 
                'total' => $total, 
            );
        }else{
            var_dump($path);
        }
        return $result;
    }
	
}
