<?php

use \Firebase\JWT\JWT;

class SSO {
    private $UkridaID;
    private $full_name;
    private $photo_user;
    private $priv_sso;
    private $url_target;

    public function setUkridaID($UkridaID){
        $this->UkridaID = $UkridaID;
        $_SESSION['UkridaID'] = $UkridaID;
    }

    public function set_full_name($full_name){
        $this->full_name = $full_name;
        $_SESSION['full_name'] = $full_name;
    }

    public static function createLoginToken($security_id){
        $issued = time();
        $payload = [
            'jti' => $security_id,
            'iss' => 'Universitas Kristen Krida Wacana',
            'exp' => $issued+(60*60*2),
            'sub' => 'PORTAL',
            'iat' => $issued,
            'aud' => 'localhost',
            'apps' => [
                'full_name' => $_SESSION['full_name'],
                'UkridaID' => $_SESSION['UkridaID']
            ]
        ];
        $key = file_get_contents(PRIVATE_KEY);
        $key = openssl_get_privatekey($key, PRIVATE_KEY_PARAPRASE);
        $jwt = JWT::encode($payload, $key, 'RS256');
        $return = ['jwt' => $jwt];

        return $return;
    }

    public static function createForgotToken($security_id, $full_name, $UkridaID){
        $issued = time();
        $payload = [
            'jti' => $security_id,
            'iss' => 'Universitas Kristen Krida Wacana',
            'exp' => $issued+(60*60*2),
            'sub' => 'PORTAL',
            'iat' => $issued,
            'aud' => 'localhost',
            'apps' => [
                'full_name' => $full_name,
                'UkridaID' => $UkridaID
            ]
        ];
        $key = file_get_contents(PRIVATE_KEY);
        $key = openssl_get_privatekey($key, PRIVATE_KEY_PARAPRASE);
        $jwt = JWT::encode($payload, $key, 'RS256');
        $return = ['jwt' => $jwt];

        return $return;
    }

    public static function token_validation($token){
        try {
            JWT::$leeway = 60;
            $certificate = file_get_contents(PUBLIC_KEY);
            $publicKey = openssl_pkey_get_public($certificate);

            $decoded = JWT::decode($token, $publicKey, array('RS256'));
            $decoded_array = (array) $decoded;

            $return = [
                'status' => true,
                'decoded' => $decoded_array
            ];
            return $return;
        } catch (Exception $th) {
            $return = [
                'status' => false,
                'Exception' => $th->getMessage()
            ];
            return $return;
        }
    }

    public static function createAppsToken($jti, $url_target, $priv_sso, $apps_name){
        $_SESSION['priv'] = $priv_sso;
        $_SESSION['url_target'] = $url_target;

        $issued = time();
        $payload = [
            'jti' => $jti,
            'iss' => 'Universitas Kristen Krida Wacana',
            'exp' => $issued+(60*60*2),
            'sub' => strtoupper($apps_name),
            'iat' => $issued,
            'aud' => 'localhost',
            'apps' => [
                'full_name' => $_SESSION['full_name'],
                'UkridaID' => $_SESSION['UkridaID'],
                'url_target' => $url_target,
                'priv' => $priv_sso
            ]
        ];
        $key = file_get_contents(PRIVATE_KEY);
        $key = openssl_get_privatekey($key, PRIVATE_KEY_PARAPRASE);
        $jwt = JWT::encode($payload, $key, 'RS256');
        $return = ['jwt' => $jwt];

        return $return;
    }

    public static function getDeviceInfo()
    {
        $u_agent = $_SERVER['HTTP_USER_AGENT'];
        $bname = 'Unknown';
        $platform = 'Unknown';
        $version= "";

        //First get the platform?
        if (preg_match('/linux/i', $u_agent)) {
            $platform = 'linux';
        }
        elseif (preg_match('/macintosh|mac os x/i', $u_agent)) {
            $platform = 'mac';
        }
        elseif (preg_match('/windows|win32/i', $u_agent)) {
            $platform = 'windows';
        }
    
        // Next get the name of the useragent yes seperately and for good reason
        if(preg_match('/MSIE/i',$u_agent) && !preg_match('/Opera/i',$u_agent))
        {
            $bname = 'Internet Explorer';
            $ub = "MSIE";
        }
        elseif(preg_match('/Firefox/i',$u_agent))
        {
            $bname = 'Mozilla Firefox';
            $ub = "Firefox";
        }
        elseif(preg_match('/Chrome/i',$u_agent))
        {
            $bname = 'Google Chrome';
            $ub = "Chrome";
        }
        elseif(preg_match('/Safari/i',$u_agent))
        {
            $bname = 'Apple Safari';
            $ub = "Safari";
        }
        elseif(preg_match('/Opera/i',$u_agent))
        {
            $bname = 'Opera';
            $ub = "Opera";
        }
        elseif(preg_match('/Netscape/i',$u_agent))
        {
            $bname = 'Netscape';
            $ub = "Netscape";
        }
    
        // finally get the correct version number
        $known = array('Version', $ub, 'other');
        $pattern = '#(?<browser>' . join('|', $known) .
        ')[/ ]+(?<version>[0-9.|a-zA-Z.]*)#';
        if (!preg_match_all($pattern, $u_agent, $matches)) {
            // we have no matching number just continue
        }
    
        // see how many we have
        $i = count($matches['browser']);
        if ($i != 1) {
            //we will have two since we are not using 'other' argument yet
            //see if version is before or after the name
            if (strripos($u_agent,"Version") < strripos($u_agent,$ub)){
                $version= $matches['version'][0];
            }
            else {
                $version= $matches['version'][1];
            }
        }
        else {
            $version= $matches['version'][0];
        }
    
        // check if we have a number
        if ($version==null || $version=="") {$version="?";}
    
        $detect = new Mobile_Detect;
        $detect->setUserAgent($u_agent);

        if ($detect->isMobile()) {
            $device = 'Mobile';
        }else{
            $device = 'PC';
        }

        $ipaddress = '';
        if (getenv('HTTP_CLIENT_IP'))
            $ipaddress = getenv('HTTP_CLIENT_IP');
        else if(getenv('HTTP_X_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_X_FORWARDED_FOR');
        else if(getenv('HTTP_X_FORWARDED'))
            $ipaddress = getenv('HTTP_X_FORWARDED');
        else if(getenv('HTTP_FORWARDED_FOR'))
            $ipaddress = getenv('HTTP_FORWARDED_FOR');
        else if(getenv('HTTP_FORWARDED'))
        $ipaddress = getenv('HTTP_FORWARDED');
        else if(getenv('REMOTE_ADDR'))
            $ipaddress = getenv('REMOTE_ADDR');
        else
            $ipaddress = 'UNKNOWN';
        
        return array(
            'userAgent' => $u_agent,
            'name'      => $bname,
            'version'   => $version,
            'platform'  => $platform,
            'device'    => $device,
            'ipAdress'  => $ipaddress,
            'pattern'   => $pattern
        );
    }
}