<?php

namespace App\Http\Controllers;

use App\Models\Student;
use App\Models\Contact;
use Illuminate\Http\Request;

class StudentController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index()
    {
        //  $students=Student::with('contact')->find(2);
         $students=Student::where('gender','Female')
        //  ->withWhereHas('contact',function($query)
         ->WhereHas('contact',function($query)
         {
                $query->where('city','Bangalore');
         })->get();
        
        //  ->where('gender','Female')->get();
        //  echo $students->name . "<br>";
        //  echo $students->contact->email . "<br>";
    //  $students=Student::all();
    //   $students=Student::with('contact')->get();
    //$students=Student::with('getcontact')->get();
     return $students;
    }

    /**
     * Show the form for creating a new resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function create()
    {
        $student=Student::create([
            'name'=>'prachi',
            'age'=>23,
            "gender"=>'F'
        ]);

        $student->contact()->create([
            'email'=>'kk12@gmail.com',
            'phone'=>'1223333',
            'address'=>'qweeww2',
            'city'=>'mumbai'
        ]);
    }

    /**
     * Store a newly created resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function show($id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function edit($id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function update(Request $request, $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     *
     * @param  int  $id
     * @return \Illuminate\Http\Response
     */
    public function destroy($id)
    {
        //
    }
}
