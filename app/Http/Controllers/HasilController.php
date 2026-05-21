<?php

namespace App\Http\Controllers;

use App\Services\SAWService;
use Illuminate\Http\Request;

class HasilController extends Controller
{
    protected SAWService $saw;

    public function __construct(SAWService $saw)
    {
        $this->saw = $saw;
    }

    public function proses()
    {
        $data = $this->saw->hitung();
        return view('hasil.proses', $data);
    }

    public function ranking()
    {
        $data = $this->saw->hitung();
        return view('hasil.ranking', $data);
    }
}
