<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class NormalUserPersonalFormController extends Controller
{
    public function jobInfoFormCreate()
    {
        return view('user.createForm.jobInfo_form');
    }
}
