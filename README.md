# framework_module

Kosongan Coy
=======
# sisfo

## Table of Contents

- [About](#Its OUR UKRIDA FRAMEWORK)
- [Usage](#usage)
- [Contributing](../CONTRIBUTING.md)

## About <a name = "about"></a>

## Getting Started <a name = "getting_started"></a>

Using JWT.
Install

openssl to create .ssh key.
https://rietta.com/blog/openssl-generating-rsa-key-from-command/

composer
https://getcomposer.org/download/

### Installing

Type on cmd:
composer install

# Dump SQL

sql dapat diambil pada folder app/sql

# MAILER
EXAMPLE PENGGUNAAN MAILER
<pre>
$mailer = new Mailer;

//Penggunaan nama boleh kosong
//contoh penggunaan 
$mailer->addAddress(EMAIL, NAMA); // yang ini jgn di pake cman kasih tau data apa yang diperlukan

//Penggunaan Pilih salah 1
$mailer->addAddress('andrih.2014tin027@ukrida.ac.id', 'Andrih Setiawan');
$mailer->addAddress('andrih.2014tin027@ukrida.ac.id');

//Setting Subject Email
$mailer->Subject('TESTING');

//fungsi body dapat digunakan untuk mengirim email dengan format HTML
$mailer->Body('<b>TESTING SEND EMAIL</b>');

//addCC untuk CC email
$mailer->addCC('andrih.2014tin027@ukrida.ac.id');

//addBCC untuk BCC email
$mailer->addBCC('andrih.2014tin027@ukrida.ac.id');

//AltBody untuk pengiriman email tanpa format HTML hanya text saja tidak akan membuat menjadi HTML
$mailer->AltBody('SEMUA YANG DIKIRIMKAN DISINI AKAN DIUBAH MENJADI TEXT SAJA');

$mailer->SendMailer();
</pre>

# New Core FileAuth
Example
<pre>
//Declare Pertama Bersama Filenya
$fileAuth = new fileAuth($_FILES);

//Setting extensi yang dijinkan
$fileAuth->allowed(['jpg']);

//Declare Path
$fileAuth->path('../app/uploads');

//Jika ada batasan upload gunakan fungsi ini size dalam kb.
$fileAuth->size(1000000);

//Jika ada subdirectory bisa di lakukan ini jumlah array sesuaikan dengan jumlah file jika kurang dr itu akan diambil subdirectory yang terakhir
$fileAuth->subdirectory(['Test']);

//Untuk fungsi melakukan upload
$result = $fileAuth->Auth();

//contoh hasil return

D:\Apache24\htdocs\admisi\app\controllers\user\payment.php:42:
array (size=1)
  0 => 
    array (size=6)
      'status' => boolean true
      'message' => string '<strong>Berhasil</strong> Upload Data' (length=37)
      'file_name' => string '2020-04-30_095426.jpg' (length=21)
      'directory' => string 'app/uploads/Test/5eba466176753.jpg' (length=34)
      'new_file_name' => string '5eba466176753.jpg' (length=17)
      'id_file' => string '5eba466176753' (length=13)
</pre>