<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Spatie\LaravelPdf\Facades\Pdf;
use Dompdf\Dompdf;

class PdfController extends Controller
{
    //
    public function index(){
       Pdf::view('pdf.index')
    ->format('a4')
    ->save('invoice.pdf');



    }
}
