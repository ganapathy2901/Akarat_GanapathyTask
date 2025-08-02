<!DOCTYPE html>
<html>
    <head>
        <link rel="stylesheet" href="{{ asset('css/welcome.css') }}">
    </head>
    <body>
        <div class="border container py-5">
            <div>
                <h1 class="head">Welcome to Akarat</h1>
                <div class="btn-group">
                    <a href="{{ route('login') }}">
                        <button class="btn-1">Login</button>
                    </a>
                    <a href="{{ route('login') }}">
                        <button class="btn-2">New Register</button>
                    </a>
                </div>
            </div>
        </div>

        {{-- Published Content Titles --}}
        <div class="container mt-4">
            <h2>Published Contents</h2>
            <ul>
                @forelse($publishedContents as $content)
                    <li>{{ $content->title }}</li>
                @empty
                    <li>No published content found.</li>
                @endforelse
            </ul>
        </div>
    </body>
</html>
