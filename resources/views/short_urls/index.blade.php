<x-app-layout>
    <div class="container mx-auto p-4">

        <h2 class="text-xl font-bold mb-4">Short URL</h2>

        {{-- Success Message --}}
        @if(session('success'))
            <div class="bg-green-100 text-green-700 p-2 mb-4">
                {{ session('success') }}
            </div>
        @endif

        {{-- CREATE FORM (Only Sales & Manager) --}}
        @if(in_array(auth()->user()->role, ['admin','member']))
            <div class="bg-white p-4 border mb-6">
                <h3 class="font-semibold mb-2">Create Short URL</h3>

                <form method="POST" action="/short-urls">
                    @csrf

                    <input
                        type="url"
                        name="original_url"
                        placeholder="Enter URL"
                        class="border p-2 w-72"
                        required
                    />
<button class="bg-blue-500 text-white px-4 py-2" style="
    background: blue;
">
                    Create
                    </button>
                </form>
            </div>
        @endif

       <div class="bg-white border">
    <table class="table-auto w-full">
        <thead>
            <tr>
                <th class="border p-2 text-left">Original URL</th>
                <th class="border p-2 text-left">Short Code</th>
            
                <th class="border p-2 text-left">Hit Count</th>
            </tr>
        </thead>

        <tbody>
            @forelse($urls as $url)
                <tr>
                    <td class="border p-2">{{ $url->original_url }}</td>
                    <td class="border p-2">
                        <a href="/s/{{ $url->short_code }}" target="_blank"
                           class="text-blue-600 underline">
                            {{ $url->short_code }}
                        </a>
                    </td>
                      <td class="border p-2">{{ $url->hit_count }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="2" class="text-center p-4">
                        No URLs found
                    </td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>

{{-- Pagination --}}
<div class="mt-4">
    {{ $urls->links() }}
</div>

    </div>
</x-app-layout>