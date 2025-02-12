<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class homelController extends Controller
{
    public function index()
    {
        $title = 'home';
        return view('mypage', compact('title'));
    }

    public function mbbs()
    {
        $title = 'mbbs';
        return view('mbbs', compact('title'));
    }

    public function bds()
    {
        $title = 'bds';
        return view('bds', compact('title'));
    }

    public function md()
    {
        $title = 'md';
        return view('md', compact('title'));
    }

    public function bpt()
    {
        $title = 'bpt';
        return view('bpt', compact('title'));
    }

    public function bsc()
    {
        $title = 'bsc';
        return view('bsc', compact('title'));
    }

    public function bpharma()
    {
        $title = 'bpharma';
        return view('bpharma', compact('title'));
    }

    public function btech()
    {
        $title = 'btech';
        return view('btech', compact('title'));
    }

    public function mba()
    {
        $title = 'mba';
        return view('mba', compact('title'));
    }

    public function llb()
    {
        $title = 'llb';
        return view('llb', compact('title'));
    }

    public function phd()
    {
        $title = 'phd';
        return view('phd', compact('title'));
    }

    public function mdPreview()
    {
        $title = 'mdPreview';
        return view('mdPreview', compact('title'));
    }

    public function msPreview()
    {
        $title = 'msPreview';
        return view('msPreview', compact('title'));
    }

    public function bams()
    {
        $title = 'bams';
        return view('bams', compact('title'));
    }

    public function bhms()
    {
        $title = 'bhms';
        return view('bhms', compact('title'));
    }

    public function bums()
    {
        $title = 'bums';
        return view('bums', compact('title'));
    }

    public function mds()
    {
        $title = 'mds';
        return view('mds', compact('title'));
    }

    public function bnys()
    {
        $title = 'bnys';
        return view('bnys', compact('title'));
    }

    public function bcsc_ah()
    {
        $title = 'bcsc-ah';
        return view('bcsc-ah', compact('title'));
    }

    public function be()
    {
        $title = 'be';
        return view('be', compact('title'));
    }

    public function be_lateral()
    {
        $title = 'be-lateral';
        return view('be-lateral', compact('title'));
    }

    public function me()
    {
        $title = 'me';
        return view('me', compact('title'));
    }

    public function btech_lateral()
    {
        $title = 'btech-lateral';
        return view('btech-lateral', compact('title'));
    }

    public function mtech()
    {
        $title = 'mtech';
        return view('mtech', compact('title'));
    }

    public function barch()
    {
        $title = 'barch';
        return view('barch', compact('title'));
    }

    public function march()
    {
        $title = 'march';
        return view('march', compact('title'));
    }

    public function de()
    {
        $title = 'de';
        return view('de', compact('title'));
    }

    public function de_lateral()
    {
        $title = 'de-lateral';
        return view('de-lateral', compact('title'));
    }

    public function iti()
    {
        $title = 'iti';
        return view('iti', compact('title'));
    }

    public function bmlt()
    {
        $title = 'bmlt';
        return view('bmlt', compact('title'));
    }

    public function mmlt()
    {
        $title = 'mmlt';
        return view('mmlt', compact('title'));
    }

    public function mpt()
    {
        $title = 'mpt';
        return view('mpt', compact('title'));
    }

    public function bott()
    {
        $title = 'bott';
        return view('bott', compact('title'));
    }

    public function bot()
    {
        $title = 'bot';
        return view('bot', compact('title'));
    }

    public function boptm()
    {
        $title = 'boptm';
        return view('boptm', compact('title'));
    }

    public function brit()
    {
        $title = 'brit';
        return view('brit', compact('title'));
    }

    public function bcct()
    {
        $title = 'bcct';
        return view('bcct', compact('title'));
    }

    public function baslp()
    {
        $title = 'baslp';
        return view('baslp', compact('title'));
    }

    public function anm()
    {
        $title = 'anm';
        return view('anm', compact('title'));
    }

    public function gnm()
    {
        $title = 'gnm';
        return view('gnm', compact('title'));
    }

    public function pbbscnursing()
    {
        $title = 'pbbscnursing';
        return view('pbbscnursing', compact('title'));
    }

    public function msc()
    {
        $title = 'msc';
        return view('msc', compact('title'));
    }

    public function dpharma()
    {
        $title = 'dpharma';
        return view('dpharma', compact('title'));
    }
    
    public function bpharmaLateral()
    {
        $title = 'bpharma-lateral';
        return view('bpharma-lateral', compact('title'));
    }

    public function mpharma()
    {
        $title = 'mpharma';
        return view('mpharma', compact('title'));
    }

    public function pharmad()
    {
        $title = 'pharmad';
        return view('pharmad', compact('title'));
    }

    public function phden()
    {
        $title = 'phdengineering';
        return view('phdengineering', compact('title'));
    }

    public function phdmedical()
    {
        $title = 'phdmedical';
        return view('phdmedical', compact('title'));
    }

    public function phdmanagement()
    {
        $title = 'phdmanagement';
        return view('phdmanagement', compact('title'));
    }

    public function phdbda()
    {
        $title = 'phdbda';
        return view('phdbda', compact('title'));
    }

    public function phdparamedical()
    {
        $title = 'phdparamedical';
        return view('phdparamedical', compact('title'));
    }

    public function phdhumanities()
    {
        $title = 'phdhumanities';
        return view('phdhumanities', compact('title'));
    }

    public function phdphysiotherapy()
    {
        $title = 'phdphysiotherapy';
        return view('phdphysiotherapy', compact('title'));
    }

    public function phdnursing()
    {
        $title = 'phdnursing';
        return view('phdnursing', compact('title'));
    }

    public function phdlaw()
    {
        $title = 'phdlaw';
        return view('phdlaw', compact('title'));
    }

    public function phdpharmacy()
    {
        $title = 'phdpharmacy';
        return view('phdpharmacy', compact('title'));
    }

    public function phdsocialsciences()
    {
        $title = 'phdsocialsciences';
        return view('phdsocialsciences', compact('title'));
    }

    public function phdcommerce()
    {
        $title = 'phdcommerce';
        return view('phdcommerce', compact('title'));
    }


}
