<?php

namespace App\Http\Controllers\Admin;

use App\Models\User;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Hash;
use App\Http\Requests\admin\UserFormRequest;

class UsersController extends Controller
{
    public function index() {

        $users = User::all();
        return view('admin.users.index', compact('users'));
    }

    public function create() {

        return view('admin.users.create');
    }

    public function store(UserFormRequest $request) {

        $data = $request->validated();

        $user = new User;
        $user->firstname = $data['firstname'];
        $user->lastname = $data['lastname'];
        $user->email = $data['email'];
        $user->password = Hash::make($data['email']);
        $user->save();

        return redirect('users')->with('message','User added successfuly');
    }

    public function destroy($id) {

        User::destroy($id);
        return redirect('users')->with('message','User has been deleted');
    }
}
