<?php

class fileAuth{
    private $files;
    private $allowed;
    private $size;
    private $path = '../uploads';
    private $temporaryPath;
    private $subdirectory;
    private $file_name;
    private $mime;
    private $prefix;
    private $method = 'LOCAL';
    private $ubuntu_repo_loc = '/home/ukrida';
    private $connection;
    private $sftp;

    /**
     * tolong masukan $_FILES di dalam sini
     */
    public function __construct($files = null){
        if(!empty($files)){
            $this->parseFile($files);
        }
    }

    /**
     * Memberikan batasan tipe file untuk di upload
     * secara default aturan ini memperbolehkan segala tipe file untuk di upload
     */
    public function allowed(array $allowed = []){
        $this->allowed = $allowed;
    }

    /**
     * Memberikan batasan ukuran file untuk di upload
     * secara default aturan ini memperbolehkan segala ukuran fileuntuk di upload
     */
    public function size(int $max_allowed_size = 0){
        $this->size = $max_allowed_size;
    }

    /**
     * Mengatur folder utama untuk upload file 
     * secara default akan berada di path utama aplikasi
     */
    public function path(string $path = ''){
        $this->path = $path;
    }

    /**
     * Memberikan folder tambahan didalam path utama
     */
    public function subdirectory(array $subdirectory = []){
        $this->subdirectory = $subdirectory;
    }

    /**
     * Memberikan prefix tambahan untuk nama file yang tersimpan
     */
    public function file_name(array $file_name = []){
        $this->file_name = $file_name;
    }

    /**
     * Setting Method SFTP or LOCAL
     */
    public function setMethod(string $method, string $host, int $port){
        $this->method = $method;

        if ($this->method == 'SFTP') {
            $this->connection = @ssh2_connect($host, $port);
            if (! $this->connection)
                throw new Exception("Could not connect to $host on port $port.");
        }
    }

    /**
     * Login SFTP
     */
    public function loginSFTP($username, $password)
    {
        if (! @ssh2_auth_password($this->connection, $username, $password))
            throw new Exception("Could not authenticate with username $username " .
                                "and password $password.");

        $this->sftp = @ssh2_sftp($this->connection);
        if (! $this->sftp)
            throw new Exception("Could not initialize SFTP subsystem.");
    }

    public function get_file_content($path){
        if ($content = @file_get_contents("ssh2.sftp://".$this->sftp.$this->ubuntu_repo_loc.$path)) {
            return $content;
        }else{
            echo 'FILE TIDAK DITEMUKAN';
            die;
        }

    }

    /**
     * @param string $zip_loc location generated file zip with zipname
     * @param array $zipping format array ['filename' => 'path']
     */
    public function file_zipping_auth(string $zip_loc,array $zipping){
        try {
            $zip = new ZipArchive();
            $status = false;

            if ($zip->open($zip_loc, ZipArchive::CREATE)!==TRUE) {
                throw new Exception("Cannot Open File {$zip_loc}", 1);
            }

            $totalFile = 0 ;
            foreach ($zipping as $key => $value) {
                $file = $this->get_file_content($value);
                $zip->addFromString($key, $file);
                $totalFile++;
            }

            $status = ($totalFile == $zip->numFiles);

            $return = [
                'numFiles' => $zip->numFiles,
                'status' => $status,
                'statusSys' => $zip->statusSys,
                'filename' => $zip->filename,
                'comment' => $zip->comment
            ];

            $zip->close();
        } catch (Exception $th) {
            $return = ['status' => 0, 'msg' => $th->getMessage()];
        }

        return $return;
    }

    public function getSftp(){
        return $this->sftp;
    }

    public function getTemporaryPath(){
        return $this->temporaryPath;
    }

    public function getUbuntuRepoLoc(){
        return $this->ubuntu_repo_loc;
    }

    /**
     * Checking Directory
     */
    public function checkDirectory($key){
        if ($this->method == 'LOCAL') {
            if (!(is_dir($this->path))){
                mkdir($this->path, 0700);
            }
            if(!empty($this->subdirectory[$key])){
                $this->temporaryPath = $this->path;					
                $explodedPath = explode("/",$this->subdirectory[$key]);
                foreach ($explodedPath as $key => $value){
                    $this->temporaryPath .= '/'.$value.'';
                    if (!(is_dir($this->temporaryPath))){
                        mkdir($this->temporaryPath, 0700);
                    }
                }
                $this->temporaryPath .= '/';
            }
        }

        if ($this->method == 'SFTP') {
            if (!(file_exists('ssh2.sftp://'.$this->sftp.$this->ubuntu_repo_loc.$this->path))){
                ssh2_sftp_mkdir($this->sftp, $this->ubuntu_repo_loc.$this->path);
            }
            if(!empty($this->subdirectory[$key])){
                $this->temporaryPath = $this->path;			
                $explodedPath = explode("/",$this->subdirectory[$key]);
                foreach ($explodedPath as $key => $value){
                    $this->temporaryPath .= '/'.$value.'';
                    if (!(file_exists('ssh2.sftp://'.$this->sftp.$this->ubuntu_repo_loc.$this->temporaryPath))){
                        ssh2_sftp_mkdir($this->sftp, $this->ubuntu_repo_loc.$this->temporaryPath);
                    }
                }
                $this->temporaryPath .= '/';
            }
        }
    }

    private function parseFile($file){
        $temp = [];
        foreach ($file as $key => $value) {
            if (is_array($value['name'])) {
                foreach ($value['name'] as $keys => $values) {
                    $value['input_name'][] = $key;
                }
                foreach ($value as $keys => $values) {
                    foreach ($values as $number => $data) {
                        $dum[$number][$keys] = $data;
                    }
                }
                foreach ($dum as $keys => $values) {
                    $temp[] = $values;
                }
                continue;
            }
            $value['input_name'] = $key;
            $temp[] = $value;
        }
        $this->files = $temp;
    }

    private function mimeAuth($file_data_mime, $ext, $nm_file){
        if (!empty($this->allowed)) {
            $mime = mime::mimeData($this->allowed);
            if (array_key_exists($ext, $mime)) {
                $mime_allowed = $mime[$ext];
                $pass = false;
                if (is_array($mime_allowed)) {
                    foreach ($mime_allowed as $key => $value) {
                        if ($file_data_mime == trim($value)) {
                            $pass = true;
                            break;
                        }
                    }
                }else{
                    if ($file_data_mime == $mime_allowed) {
                        $pass = true;
                    }
                }
                if ($pass == false) {
                    return [
                        'status' => false,
                        'file_name' => $nm_file,
                        'message' => 'Extensi tidak ditemukan',
                        'err_code' => 'ext_not_found',
                        'file_ext' => $file_data_mime,
                    ];
                }
                
            }else{
                return [
                    'status' => false,
                    'file_name' => $nm_file,
                    'message' => 'Extensi tidak diperbolehkan',
                    'err_code' => 'ext_not_allowed',
                    'file_ext' => $file_data_mime,
                ];
            }
        }
        return [
            'status' => true,
            'file_ext' => $file_data_mime,
        ];
    }

    private function sizeAuth($file_size, $nm_file){
        if ($file_size >= $this->size && $this->size != 0) {
            $data = [
                'status' => false,
                'status_file' => true,
                'file_name' => $nm_file,
                'message' => 'Size Melebihi Dari Yang Diperbolehkan',
                'err_code' => 'size_not_allowed'
            ];
            return $data;
        }
        return [
            'status' => true
        ];
    }

    public function SFTPUpload($local_file, $remote_file)
    {
        $sftp = $this->sftp;
        $stream = @fopen("ssh2.sftp://$sftp$remote_file", 'w');

        if (! $stream)
            throw new Exception("Could not open file: $remote_file");

        $data_to_send = @file_get_contents($local_file);
        if ($data_to_send === false)
            throw new Exception("Could not open local file: $local_file.");

        if (@fwrite($stream, $data_to_send) === false)
            throw new Exception("Could not send data from file: $local_file.");

        @fclose($stream);
    }

    private function moveFile($value, $ext, $nm_file, $file_name){
        $id_file = uniqid($file_name);

        if ($this->method == 'SFTP') {
            try {
                $this->SFTPUpload($value['tmp_name'], $this->ubuntu_repo_loc.$this->temporaryPath.''.$id_file.'.'.$ext);
                $data = [
                    'status' => true,
                    'message' => '<strong>Berhasil</strong> Upload Data',
                    'file_name' => $nm_file,
                    'file_name_no_ext' => $value['info']['filename'],
                    'directory' => $this->temporaryPath.''.$id_file.'.'.$ext,
                    'new_file_name' => $id_file.'.'.$ext,
                    'mime_type' => $value['type'],
                    'id_file' => $id_file,
                    'field_name' => $value['input_name']
                ];
                return $data;
            } catch (Exception $th) {
                return [
                    'status' => false,
                    'file_name' => $nm_file,
                    'message' => $th->getMessage()
                ];
            }
        }
        
        if ($this->method == 'LOCAL') {
            if (move_uploaded_file($value['tmp_name'], $this->temporaryPath.''.$id_file.'.'.$ext)) {
                $directory = str_replace('../','', $this->temporaryPath);
                $replacePath = str_replace('../','', UPLOAD_BASE).'/';
                $directory = str_replace($replacePath,'', $directory);
                $data = [
                    'status' => true,
                    'message' => '<strong>Berhasil</strong> Upload Data',
                    'file_name' => $nm_file,
                    'directory' => $directory.''.$id_file.'.'.$ext,
                    'new_file_name' => $id_file.'.'.$ext,
                    'id_file' => $id_file,
                    'field_name' => $value['input_name']
                ];
                return $data;
            }else{
                return [
                    'status' => false,
                    'file_name' => $nm_file,
                    'message' => 'Terjadi Kesalahan Saat Upload Data'
                ];
            }
        }
    }

    /**
     * Mengembalikan return berupa array sesuai jumlah yang diupload
     * parameter yang dikembalikan adalah
     * jika upload file gagal
     * status => false, file_name => nama asli file yang gagal,message => pesan gagal
     * jika upload berhasil
     * status => true, messagae => pesan sukses, file_name => nama asli file yang sukses, directory => path simpan dokumen, 
     * new_file_name => nama file yang tersimpan, id_file => id_unik file, field_name => nama html input file
     */
    public function Auth(){
        $result = [];
        foreach ($this->files as $key => $value) {
            if ($value['error'] == 4) {
                continue;
            }
            $nm_file   = $value['name'];
            $source = $value['tmp_name'];
            $file_size = ($value['size'] / 1024.4); // to kb;
            $info = pathinfo($value['name']);
            $value['info'] = $info;
            $this->checkDirectory($key);
            $sizeAuth = $this->sizeAuth($file_size, $nm_file);
            if ($sizeAuth['status'] == FALSE) {
                $result[] = $sizeAuth;
                continue;
            }

            $file_data_mime = mime_content_type($value['tmp_name']);
            $EXT = $info['extension'];
            $ext = strtolower($EXT);

            $mime = $this->mimeAuth($file_data_mime, $ext, $nm_file);
            if ($mime['status'] == FALSE) {
                $result[] = $mime;
                continue;
            }

            if (isset($this->file_name[$key])) {
                $this->prefix = $this->file_name[$key];
            }
            $moveFile = $this->moveFile($value, $ext, $nm_file, $this->prefix);
            $moveFile["ext"] = $file_data_mime;
            $result[] = $moveFile;
            continue;
        }
        return $result;
    }
}
