<nav>
    <a href="/" class="{{ request()->is('/') ? 'active' : '' }}"> Start </a>
    <a href="/ortfluss" class="{{ request()->is('ortfluss') ? 'active' : '' }}"> Orte und Flüsse </a>
    <a href="/impressum" class="{{ request()->is('impressum') ? 'active' : '' }}"> Impressum </a>
    <a href="/links" class="{{ request()->is('links') ? 'active' : '' }}"> Links </a>
    <a href="/namen" class="{{ request()->is('namen') ? 'active' : '' }}"> Namen </a>
    <a href="/fahrplan" class="{{ request()->is('fahrplan') ? 'active' : '' }}"> Fahrplan </a>
</nav>