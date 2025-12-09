<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Computer;

class ComputerController extends Controller
{
    
    public function index()
    {
        return view('computers.index', [
            'computers' => Computer::all()
        ]);
    }

   
    public function create()
    {
        return view('computers.create');
    }

    
    public function store(Request $request)
    {
        $request->validate([
           'computer_image' => 'required'
        ]);
        $computer = new Computer();
        $computer->name = $request->input('computer_name');
        $computer->origin = $request->input('computer_origin');
        $computer->price = $request->input('computer_price');

        if ($request->hasFile('computer_image')) {
            $computer->image = $request->file('computer_image')->store('images', 'public');
        } 
        $computer->save();
        return redirect()->route('computers.index');

        
    }

   
    public function show(string $id)
    {
        return view('computers.show'); 
    }

    
    public function edit(string $id)
    {
        //
    }

   
    public function update(Request $request, string $id)
    {
        //
    }

    
    public function destroy(string $id)
    {
        //
    }
}
