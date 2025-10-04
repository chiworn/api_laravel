<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $emp = DB::table('employees')->get();
        return response()->json([
            "Data" => $emp
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validate = request()->validate([
            "name"      => "required|string|max:20",
            "gender"    => "required|string|max:10",
            "salary"    => "required|numeric"
          
        ]);
        DB::table('employees')->insert([
            'name' => $validate['name'],
            'gender' => $validate['gender'],
            'salary' => $validate['salary'],
            'Create_at' => now(),
            'Update_at' => now()
        ]);
        return response()->json([
            "message" => "Create suceessfully"
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request,  $id)
    {
         $validate = request()->validate([
            "name"      => "required|string|max:20",
            "gender"    => "required|string|max:10",
            "salary"    => "required|numeric"
          
        ]);
        DB::table('employees')->where('id',$id)->update([
            'name' => $validate['name'],
            'gender' => $validate['gender'],
            'salary' => $validate['salary'],
            'Update_at' => now()
        ]);
        return response()->json([
            "message" => "Update suceessfully"
        ]);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy( $id)
    {
        DB::table('employees')->where('id',$id)->delete();
          return response()->json([
            "message" => "Delete suceessfully"
        ]);
    }
}
