<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();
use chillerlan\QRCode\QRCode;use chillerlan\QRCode\QROptions;use chillerlan\QRCode\Output\QRGdImagePNG;
$logo='data:image/png;base64,'.base64_encode(file_get_contents(public_path('assets/images/logo.png')));
$pngQr=preg_replace('#^data:image/[^;]+;base64,#','',(new QRCode(new QROptions(['outputInterface'=>QRGdImagePNG::class,'outputBase64'=>true,'scale'=>6])))->render('https://x/y'));
$bc=base64_encode((new \Picqer\Barcode\BarcodeGeneratorPNG())->getBarcode('X', \Picqer\Barcode\BarcodeGeneratorPNG::TYPE_CODE_128));
$student=(object)['applicant_course'=>'DMLT','applicant_dob'=>'2000-01-01','applicant_enrollment_no'=>'EN123','applicant_father_name'=>'F','applicant_signature'=>null,'institute_name'=>'GIT','applicant_profile'=>null];
$subjects=collect(array_map(fn($i)=>(object)['code'=>"S$i",'end_time'=>'12:00','exam_date'=>'2026-07-01','start_time'=>'10:00','subject_name'=>"Subject $i",'semester'=>'1','year'=>'1'],range(1,8)));
$admit=(object)['exam_held'=>'2026','semester'=>'1','year'=>'1','roll_no'=>'R1','session'=>'2026','id'=>1];
$base=['student'=>$student,'student_name'=>'John','student_photo'=>$logo,'admit_card'=>$admit,'subjects'=>$subjects,'exam_title'=>'EXAM','university_logo'=>$logo,'university_address'=>'a','watermark_text'=>'GLOBAL HEALTH','controller_signature'=>null,'stamp_img'=>null,'roll_number'=>'R1','semester_year'=>'1','instructions'=>['a','b'],'app_name'=>'G','barcode_text'=>'X','centre_name'=>'GIT','centre_address'=>'a','centre_code'=>'G1','qr_code'=>$pngQr,'qr_mime'=>'image/png','barcode'=>$bc,'barcode_mime'=>'image/png'];
function r($data){ $t=microtime(true); $pdf=\Barryvdh\DomPDF\Facade\Pdf::loadHTML(view('pdf.admit-card',$data)->render()); $pdf->setPaper('A4','portrait'); $pdf->output(); return round((microtime(true)-$t)*1000);}
r($base); // warm
echo "full (logo x2 +qr+bc): ".r($base)."ms\n";
echo "no university_logo: ".r(array_merge($base,['university_logo'=>null]))."ms\n";
echo "no student_photo: ".r(array_merge($base,['student_photo'=>null]))."ms\n";
echo "no logos at all: ".r(array_merge($base,['university_logo'=>null,'student_photo'=>null]))."ms\n";
echo "no qr+bc: ".r(array_merge($base,['qr_code'=>null,'barcode'=>null]))."ms\n";
