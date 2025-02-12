<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\adminPannelController;
use App\Http\Controllers\footerController;
use App\Http\Controllers\homelController;
use App\Http\Controllers\loginController;
use App\Http\Controllers\loginPannelController;
use App\Http\Controllers\servicesController;
use App\Http\Controllers\studyAbroadController;
use App\Http\Controllers\studyinIndiacontroller;
use App\Http\Controllers\studyMbbsController;

// home section
Route::get('/', [homelController::class, 'index']);
Route::get('/mbbs', [homelController::class, 'mbbs'])->name('mbbs-home');
Route::get('/bds', [homelController::class, 'bds'])->name('bds-home');
Route::get('/md-ms', [homelController::class, 'md'])->name('md-home');
Route::get('/md', [homelController::class, 'mdPreview'])->name('mdPreview-home');
Route::get('/ms', [homelController::class, 'msPreview'])->name('msPreview-home');
Route::get('/bpt', [homelController::class, 'bpt'])->name('bpt-home');
Route::get('/bsc-nursing', [homelController::class, 'bsc'])->name('bsc-home');
Route::get('/bpharma', [homelController::class, 'bpharma'])->name('bpharma-home');
Route::get('/btech', [homelController::class, 'btech'])->name('btech-home');
Route::get('/mba', [homelController::class, 'mba'])->name('mba-home');
Route::get('/llb', [homelController::class, 'llb'])->name('llb-home');
Route::get('/phd', [homelController::class, 'phd'])->name('phd-home');
Route::get('/bams', [homelController::class, 'bams'])->name('bams-home');
Route::get('/bhms', [homelController::class, 'bhms'])->name('bhms-home');
Route::get('/bums', [homelController::class, 'bums'])->name('bums-home');
Route::get('/mds', [homelController::class, 'mds'])->name('mds-home');
Route::get('/bnys', [homelController::class, 'bnys'])->name('bnys-home');
Route::get('/bcsc-ah', [homelController::class, 'bcsc_ah'])->name('bcsc-ah-home');
Route::get('/be', [homelController::class, 'be'])->name('be-home');
Route::get('/be-lateral', [homelController::class, 'be_lateral'])->name('be-lateral-home');
Route::get('/me', [homelController::class, 'me'])->name('me-home');
Route::get('/btech-lateral', [homelController::class, 'btech_lateral'])->name('btech-lateral-home');
Route::get('/mtech', [homelController::class, 'mtech'])->name('mtech-home');
Route::get('/barch', [homelController::class, 'barch'])->name('barch-home');
Route::get('/march', [homelController::class, 'march'])->name('march-home');
Route::get('/de', [homelController::class, 'de'])->name('de-home');
Route::get('/de-lateral', [homelController::class, 'de_lateral'])->name('de-lateral-home');
Route::get('/iti', [homelController::class, 'iti'])->name('iti-home');
Route::get('/bmlt', [homelController::class, 'bmlt'])->name('bmlt-home');
Route::get('/mmlt', [homelController::class, 'mmlt'])->name('mmlt-home');
Route::get('/mpt', [homelController::class, 'mpt'])->name('mpt-home');
Route::get('/bott', [homelController::class, 'bott'])->name('bott-home');
Route::get('/bot', [homelController::class, 'bot'])->name('bot-home');
Route::get('/boptm', [homelController::class, 'boptm'])->name('boptm-home');
Route::get('/brit', [homelController::class, 'brit'])->name('brit-home');
Route::get('/bcct', [homelController::class, 'bcct'])->name('bcct-home');
Route::get('/baslp', [homelController::class, 'baslp'])->name('baslp-home');
Route::get('/anm', [homelController::class, 'anm'])->name('anm-home');
Route::get('/gnm', [homelController::class, 'gnm'])->name('gnm-home');
Route::get('/pb-bsc-nursing', [homelController::class, 'pbbscnursing'])->name('pbbscnursing-home');
Route::get('/msc-nursing', [homelController::class, 'msc'])->name('msc-home');
Route::get('/dpharma', [homelController::class, 'dpharma'])->name('dpharma-home');
Route::get('/bpharma-lateral', [homelController::class, 'bpharmaLateral'])->name('bpharma-lateral-home');
Route::get('/mpharma', [homelController::class, 'mpharma'])->name('mpharma-home');
Route::get('/pharmad', [homelController::class, 'pharmad'])->name('pharmad-home');
Route::get('/phd-engineering', [homelController::class, 'phden'])->name('phd-engineering-home');
Route::get('/phd-medical', [homelController::class, 'phdmedical'])->name('phd-medical-home');
Route::get('/phd-management', [homelController::class, 'phdmanagement'])->name('phd-management-home');
Route::get('/phd-business-administration', [homelController::class, 'phdbda'])->name('phd-administration-home');
Route::get('/phd-paramedical', [homelController::class, 'phdparamedical'])->name('phd-paramedical-home');
Route::get('/phd-humanities', [homelController::class, 'phdhumanities'])->name('phd-humanities-home');
Route::get('/phd-physiotherapy', [homelController::class, 'phdphysiotherapy'])->name('phd-physiotherapy-home');
Route::get('/phd-nursing', [homelController::class, 'phdnursing'])->name('phd-nursing-home');
Route::get('/phd-law', [homelController::class, 'phdlaw'])->name('phd-law-home');
Route::get('/phd-pharmacy', [homelController::class, 'phdpharmacy'])->name('phd-pharmacy-home');
Route::get('/phd-social-sciences', [homelController::class, 'phdsocialsciences'])->name('phd-social-sciences-home');
Route::get('/phd-commerce', [homelController::class, 'phdcommerce'])->name('phd-commerce-home');

// footer section
Route::get('/privacy-policy', [footerController::class, 'privacy_policy'])->name('privacy-policy-footer');
Route::get('/disclaimer', [footerController::class, 'disclaimer'])->name('disclaimer-footer');
Route::get('/terms-conditions', [footerController::class, 'termandconditions'])->name('terms-conditions-footer');
Route::get('/refer-earn-policy', [footerController::class, 'referandearn'])->name('referandearn-footer');
Route::get('/refund-cancellation-policy', [footerController::class, 'refundandcancellation'])->name('refundandcancellation-footer');
Route::get('/feedback-and-suggestion', [footerController::class, 'feedbackandsuggestion'])->name('feedback-and-suggestion-footer');
Route::get('/complain-box', [footerController::class, 'complainbox'])->name('complainbox-footer');

// about us section
Route::get('/about-us', [AboutController::class, 'about_us']);
Route::get('/our-mission', [AboutController::class, 'our_mission']);
Route::get('/our-vision', [AboutController::class, 'our_vision']);
Route::get('/our-approach', [AboutController::class, 'our_approach']);
Route::get('/why-us', [AboutController::class, 'why_us']);

// services section
Route::get('/process', [servicesController::class, 'processCompany']);
Route::get('/career-counselling', [servicesController::class, 'career_counselling']);
Route::get('/admission-guidance', [servicesController::class, 'admission_guidance']);
Route::get('/admission-counselling-services', [servicesController::class, 'admission_counselling_services']);
Route::get('/What-should-you-do', [servicesController::class, 'what_to_do']);
Route::get('/admission-on-spot', [servicesController::class, 'admission_onspot']);
Route::get('/student-creditcard', [servicesController::class, 'student_creditcard']);

// study india section
Route::get('/engineering-in-india', [studyinIndiacontroller::class, 'engineeringinIndia']);
Route::get('/hotelmanagement-in-india', [studyinIndiacontroller::class, 'hotelManagement']);
Route::get('/physicaleducation-in-india', [studyinIndiacontroller::class, 'PhysicalEducation']);
Route::get('/science-in-india', [studyinIndiacontroller::class, 'Science']);
Route::get('/nursing-in-india', [studyinIndiacontroller::class, 'Nursing'])->name('nursingIndia');
Route::get('/medical-in-india', [studyinIndiacontroller::class, 'Medical']);
Route::get('/architecture-in-india', [studyinIndiacontroller::class, 'Architecture']);
Route::get('/design-in-india', [studyinIndiacontroller::class, 'Design']);
Route::get('/journalism-in-india', [studyinIndiacontroller::class, 'Journalism']);
Route::get('/agriculture-in-india', [studyinIndiacontroller::class, 'Agriculture']);
Route::get('/pharmacy-in-india', [studyinIndiacontroller::class, 'Pharmacy']);
Route::get('/m-phill-in-india', [studyinIndiacontroller::class, 'Mphill']);
Route::get('/management-in-india', [studyinIndiacontroller::class, 'Management']);
Route::get('/education-in-india', [studyinIndiacontroller::class, 'Education']);
Route::get('/commerce-in-india', [studyinIndiacontroller::class, 'Commerce']);
Route::get('/law-in-india', [studyinIndiacontroller::class, 'Law']);
Route::get('/paramedical-in-india', [studyinIndiacontroller::class, 'Paramedical']);
Route::get('/phd-in-india', [studyinIndiacontroller::class, 'PHD']);

// study abroad section
Route::get('/university-colleges-admission-process', [studyAbroadController::class, 'uncadmission'])->name('univercityandcollegesadmissionprocess');
Route::get('/documentation', [studyAbroadController::class, 'documentation'])->name('documentation-for-aborad');
Route::get('/embassy-process', [studyAbroadController::class, 'embassyProcess'])->name('embassy-process');
Route::get('/foreign-exchange', [studyAbroadController::class, 'foreignExchange'])->name('FOREX');
Route::get('/visa-assistance', [studyAbroadController::class, 'visaAssistance'])->name('visa');
Route::get('/travel-assistance', [studyAbroadController::class, 'travelAssistance'])->name('travel-assistance');
Route::get('/airport-pickup-services', [studyAbroadController::class, 'airportPickup'])->name('airport-pickup');
Route::get('/accommodation-facilities', [studyAbroadController::class, 'accomodationFacilities'])->name('accomodation');
Route::get('/campus-support', [studyAbroadController::class, 'campusSupport'])->name('campus-support');
Route::get('/bank-loan-assistance', [studyAbroadController::class, 'bankloanAssistance'])->name('bankloan');

// study mbbs section
Route::get('/mbbs-in-nepal', [studyMbbsController::class, 'nepalmbbs'])->name('nepal');
Route::get('/mbbs-in-russia', [studyMbbsController::class, 'russiambbs'])->name('russia');
Route::get('/mbbs-in-kyrgyzstan', [studyMbbsController::class, 'kyrgyzstanmbbs'])->name('kyrgyzstan');
Route::get('/mbbs-in-kazakhstan', [studyMbbsController::class, 'kazakhstanmbbs'])->name('kazakhstan');
Route::get('/mbbs-in-ukraine', [studyMbbsController::class, 'ukrainembbs'])->name('ukraine');
Route::get('/mbbs-in-armenia', [studyMbbsController::class, 'armeniambbs'])->name('armenia');
Route::get('/mbbs-in-georgia', [studyMbbsController::class, 'georgiambbs'])->name('georgia');
Route::get('/mbbs-in-usa', [studyMbbsController::class, 'usambbs'])->name('usa');
Route::get('/mbbs-in-uk', [studyMbbsController::class, 'ukmbbs'])->name('uk');
Route::get('/mbbs-in-bangladesh', [studyMbbsController::class, 'bangladeshmbbs'])->name('bangladesh');
Route::get('/mbbs-in-uzbekistan', [studyMbbsController::class, 'uzbekistanmbbs'])->name('uzbekistan');
Route::get('/mbbs-in-philippines', [studyMbbsController::class, 'philippinesmbbs'])->name('philippines');

// dashboard section 
Route::get('/dashboard', [adminPannelController::class, 'index'])->name('dashboard');

// login pannel section
Route::get('/admin', [loginPannelController::class, 'index'])->name('admin-pannel');

// login section
Route::get('/login', [loginController::class, 'index'])->name('loginid');
Route::post('/login', [loginController::class, 'register'])->name('authinticate');



