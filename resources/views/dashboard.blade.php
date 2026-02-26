<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ucwords(str_replace('_', ' ', auth()->user()->role))}} {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    {{ __("You're logged in!") }}
                </div>
            </div>


             @if(auth()->user()->role=='admin' || auth()->user()->role=='member')
              {{-- Team Members --}}
            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-2">Team Members</h3>

                <table class="w-full border">
                    <thead>
                        <tr>
                            <th class="border p-2 text-left">Name</th>
                            <th class="border p-2 text-left">Email</th>
                            <th class="border p-2 text-left">Role</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($team as $member)
                            <tr>
                                <td class="border p-2">{{ $member->name }}</td>
                                <td class="border p-2">{{ $member->email }}</td>
                                <td class="border p-2">{{ $member->role }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                          <div class="mt-4">
    {{ $team->links() }}
</div>

            </div>
            @endif






                @if(auth()->user()->role=='super_admin')
              {{-- Team Members --}}
            <div class="bg-white shadow rounded p-4">
                <h3 class="font-semibold mb-2">Company</h3>

                <table class="w-full border">
                    <thead>
                        <tr>
                            <th class="border p-2 text-left">Name</th>                        </tr>
                    </thead>
                    <tbody>
                        @foreach($company as $member)
                            <tr>
                                <td class="border p-2">{{ $member->name }}</td>
                                {{-- <td class="border p-2">{{ $member->email }}</td>
                                <td class="border p-2">{{ $member->role }}</td> --}}
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="mt-4">
    {{ $company->links() }}
</div>

            </div>
            @endif



        </div>
    </div>
</x-app-layout>
