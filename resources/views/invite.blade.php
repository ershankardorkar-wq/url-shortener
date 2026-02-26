<x-app-layout>
    <head>
        <!-- Bootstrap -->
        <link rel="stylesheet"
              href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">

        <style>
            .invite-wrapper {
                max-width: 420px;
                margin: 20px auto 0 auto;
                background: #fff;
                padding: 20px;
                border-radius: 8px;
                box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            }
        </style>
    </head>

    <div class="container">
        <div class="invite-wrapper">

            <h2 class="text-center mb-4">
                Invite 
                @if(auth()->user()->role === \App\Enums\Role::SUPER_ADMIN->value)
                    Company
                @else
                    User
                @endif
            </h2>

            {{-- Success Message --}}
            @if(session('success'))
                <div class="alert alert-success">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Validation Errors --}}
            @if($errors->any())
                <div class="alert alert-danger">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="/invite">
                @csrf

                @if(auth()->user()->role === \App\Enums\Role::SUPER_ADMIN->value)
                    <div class="mb-3">
                        <label class="form-label">Company Name</label>
                        <input type="text" name="cname" class="form-control"
                            placeholder="Enter company name"
                            value="{{ old('cname') }}">
                    </div>
                @endif

                <div class="mb-3">

                     @if(auth()->user()->role === \App\Enums\Role::SUPER_ADMIN->value)
 <label class="form-label">Company Admin Name</label>
                     @else

                    <label class="form-label">User Name</label>
                     @endif
                    <input type="text" name="uname" class="form-control"
                        placeholder="Enter user name"
                        value="{{ old('uname') }}">
                </div>

                <div class="mb-3">


                     @if(auth()->user()->role === \App\Enums\Role::SUPER_ADMIN->value)
 <label class="form-label">Company Admin Email</label>
                     @else

                    <label class="form-label">User Email</label>
                     @endif


                    {{-- <label class="form-label">Email</label> --}}
                    <input type="email" name="email" class="form-control"
                        placeholder="Enter email"
                        value="{{ old('email') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Role</label>
                    <select name="role" class="form-select">
                        <option value="">Select Role</option>

                           @if(auth()->user()->role === \App\Enums\Role::ADMIN->value
                           || auth()->user()->role === \App\Enums\Role::SUPER_ADMIN->value
                           
                           )
                        <option value="admin" {{ old('role') == 'admin' ? 'selected' : '' }}>
                            Admin
                        </option>

   @endif
                        @if(auth()->user()->role === \App\Enums\Role::ADMIN->value)
                            <option value="member" {{ old('role') == 'member' ? 'selected' : '' }}>
                                Member
                            </option>
                        @endif
                    </select>
                </div>


                <button 
                
                 @if(auth()->user()->role === \App\Enums\Role::MEMBER->value
                           ) 
 disabled
                           @endif
                type="submit" class="btn btn-primary w-100">
                    Invite
                </button>
            </form>

        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</x-app-layout>