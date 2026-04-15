<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Project;
use App\Models\Message;

class PortfolioController extends Controller
{
    public function index()
    {
        $projects = Project::all();
        return view('portfolio', compact('projects'));
    }

    public function storeContact(Request $request)
    {
        $data = $request->validate([
            'nom' => 'required|string|max:255',
            'email' => 'required|email',
            'message' => 'required',
        ]);

        Message::create($data);

        return view('confirmation', $data);
    }
}
