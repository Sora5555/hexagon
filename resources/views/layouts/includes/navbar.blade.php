<nav class="w-100 d-flex justify-content-around align-items-center mb-5 px-4 sticky-top bg-white">
    <div class="d-flex justify-content-start align-items-center">
        <a href="/" class="nav-title">Hexagon</a>
        <h5></h5>
    </div>
    <ul class="nav-menu">
        <li><a href="{{ route("profile") }}">Profile</a></li>
        <li>
            <form action="{{ route("logout") }}" method="post">
                @csrf
                <button type="submit" class="logout">Logout</button>

            </form>
        </li>
    </ul>
</nav>