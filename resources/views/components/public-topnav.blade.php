<div class="flex container-home">
    <div class="flex flex-grow gap-10 pl-5 pr-5 pt-3 pb-3 bg-gray-800">
        <div class="flex-1 items-center">
            <h1><a class="text-white" href="/">CAT0</a></h1>
        </div>
        <div class="flex items-center">
            <nav class="flex gap-2 align-middle ">
                <a class="a-white" href="{{ route('authUser.signin') }}">In-Shore</a>
                <a class="a-white">|</a>
                <a class="a-white" href="{{ route('authUser.signin') }}">Near-Shore</a>
                <a class="a-white">|</a>
                <a class="a-white" href="{{ route('authUser.signin') }}">Off-shore</a>
            </nav>
        </div>
        <div class="flex items-center">
            <a href="{{ route('authUser.signin') }}">
                <button class="btn-yt">SignIn</button>
            </a>
        </div>
    </div>
</div>