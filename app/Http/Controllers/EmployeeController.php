<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\BiodataEmployee;
use App\Models\RegisterChild;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use DB;
use Auth;

class EmployeeController extends Controller
{
    /**
     * Display a listing of the resource.
     *
     * @return \Illuminate\Http\Response
     */
    public function index(Request $request)
    {
        $biodataEmployee = BiodataEmployee::join('users', 'biodataemployee.id_account', '=', 'users.id')
        ->get(); 

        return view('dashboards.admins.employee', compact("biodataEmployee"));

    }

    public function InputForm(Request $request)
    {
        $request->validate([
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'full_name' => ['required', 'string', 'max:45'],
            'join_date' => ['required', 'date'],
            'brith_date' => ['required', 'date'],
            'phone_number' => ['required', 'digits_between:1,15'],
            'gender' => ['required', 'string'],
            'brith_place' => ['required', 'string'],
            'address' => ['required', 'string'],
            'status' => ['required', 'string'],
            'religion' => ['required', 'string'],
            'last_education' => ['required', 'string'],
            'institution' => ['required', 'string'],
        ]);

        DB::transaction(function () use ($request) {
            $dataUser = new User;
            $dataUser->name  = $request->get("full_name");
            $dataUser->email = $request->get("email");
            $dataUser->role = 3;
            $dataUser->password = Hash::make($request->password);
            $dataUser->save();

            $dataEmployee = new BiodataEmployee;
            $dataEmployee->id_account  = $dataUser->id;
            $dataEmployee->full_name  = $request->get("full_name");
            $dataEmployee->gender  = $request->get("gender");
            $dataEmployee->join_date  = $request->get("join_date");
            $dataEmployee->brith_date  = $request->get("brith_date");
            $dataEmployee->brith_place  = $request->get("brith_place");
            $dataEmployee->address  = $request->get("address");
            $dataEmployee->phone_number  = $request->get("phone_number");
            $dataEmployee->status = $request->get("status");
            $dataEmployee->religion = $request->get("religion");
            $dataEmployee->last_education = $request->get("last_education");
            $dataEmployee->institution = $request->get("institution");
            $dataEmployee->save();
        });

        return redirect('/admin/employee');
    }
}
