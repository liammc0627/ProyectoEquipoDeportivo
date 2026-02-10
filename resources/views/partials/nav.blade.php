<div class="header">
        <a href="{{route('inicio')}}">
        <img src="/img/logoBarcelona.png" id="logo" alt="Logo FC Barcelona">
        </a>
        <div class="auth-links">
            @guest
                <a href="{{ route('loginForm') }}" class="link-auth">Iniciar Sesión</a>
                <a href="{{ route('signupForm') }}" class="link-auth">Registrate</a>
            @else
                <div class="user-info">
                    <span style="color: #fff; margin-right:10px;">Hola, {{ Auth::user()->username }}@if(Auth::user()->role === 'admin') (Admin)@endif</span>
                    <a href="{{ route('users.account') }}" class="link-auth">Mi cuenta</a>
                    <form method="POST" action="{{ route('logout') }}" style="display:inline">
                        @csrf
                        <button type="submit" class="link-auth">Cerrar sesión</button>
                    </form>
                </div>
            @endguest
        </div>
</div>
<div class="navegador">
<nav>
            <ul class="lista">
                <li><a href="{{route('inicio')}}">Inicio</a></li>
                <li><a href="{{route('players.index')}}">Jugadores</a></li>
                <li><a href="{{route('events.index')}}">Eventos</a></li>
                <li><a href="https://store.fcbarcelona.com/es/?ext=OCM_418&utm_source=WebBarca&utm_medium=Menu&utm_campaign=MenuWebBarca_ORG_BLM_HOME_OCM_webBarca_TXT_WW_ES&adobe_mc=MCMID%3D25686626783189508272831226147337499824%7CMCORGID%3D7BEDF655569E15537F000101%2540AdobeOrg%7CTS%3D1770714369">Tienda</a></li>
                <li><a href="{{route('contact.create')}}">Contacto</a></li>
                <li><a href="{{route('dondeestamos')}}">Donde estamos</a></li>
            </ul>
</nav>
</div>
