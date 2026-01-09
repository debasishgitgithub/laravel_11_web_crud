<!DOCTYPE html> 
<html lang="en">
<x-header></x-header>

<body>
    <main>
        @session('success')
            <div class="success-message">
                {{ session('success') }}
            </div>
        @endsession
        @yield("content")
    </main>
</body>

<x-footer></x-footer>
</html>