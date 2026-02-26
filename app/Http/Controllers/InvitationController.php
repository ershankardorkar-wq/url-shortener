<?php

namespace App\Http\Controllers;

use App\Services\InvitationService;
use Illuminate\Http\Request;
use App\Enums\Role;
use App\Models\Invitation;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
class InvitationController extends Controller
{
    public function __construct(
        protected InvitationService $service
    ) {}

    public function create()
    {
        // die(Role::SUPER_ADMIN );
        return view('invite');
    }

    public function store(Request $request)
    {
       $request->validate([
        'email' => 'required|email',
        'uname'=>'required',
        'role'  => 'required'
    ]);

    $data = $request->all();
    

        $r=  $this->service->invite(auth()->user(), $data);

        //  print_r($data); die();
        return redirect()->back()->with('success','Invitation sent');
    }

    public function accept($token)
{
    $invite = Invitation::where('token', $token)->where('accepted', false)->firstOrFail();

    return view('accept', compact('invite'));
}

public function process(Request $request, $token)
{
    $request->validate([
        'password' => 'required|min:6'
    ]);

    $invite = Invitation::where('token', $token)
                        ->where('accepted', false)
                        ->firstOrFail();

    $user = User::create([
        'email'      => $invite->email,
        'password'   => bcrypt($request->password),
        'company_id' => $invite->company_id,
        'role'       => $invite->role,
        'name'       => explode('@', $invite->email)[0]
    ]);

    $invite->update(['accepted' => true]);
    Auth::login($user);
   return redirect('/dashboard')->with('success', 'Account created successfully.');
    
}
}
