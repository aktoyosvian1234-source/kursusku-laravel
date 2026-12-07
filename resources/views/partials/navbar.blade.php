<style>
    :root {
        --kn-deep: #0b2e2b;
        --kn-main: #0f766e;
        --kn-gold: #fbbf24;
        --kn-gold-hover: #f5b50f;
    }

    .kn-navbar {
        position: sticky;
        top: 0;
        z-index: 1030;
        background: var(--kn-deep);
        border-bottom: 3px solid var(--kn-gold);
        box-shadow: 0 4px 18px rgba(11,46,43,.12);
        font-family: 'Plus Jakarta Sans', sans-serif;
    }

    .kn-inner {
        min-height: 72px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 24px;
    }

    .kn-brand {
        color: #fff;
        font-size: 1.55rem;
        font-weight: 800;
        letter-spacing: -1px;
        text-decoration: none;
        white-space: nowrap;
    }

    .kn-brand span {
        color: var(--kn-gold);
    }

    .kn-brand:hover {
        color: #fff;
    }

    .kn-menu {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    /* Tombol menu utama */
    .kn-cta {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 11px 19px;
        min-height: 42px;
        border: 1px solid var(--kn-gold);
        border-radius: 9px;
        background: var(--kn-gold);
        color: var(--kn-deep);
        font-size: .84rem;
        font-weight: 800;
        text-decoration: none;
        white-space: nowrap;
        box-shadow: 0 5px 14px rgba(251,191,36,.18);
        transition: all .2s ease;
    }

    .kn-cta:hover {
        background: var(--kn-gold-hover);
        border-color: var(--kn-gold-hover);
        color: var(--kn-deep);
        transform: translateY(-2px);
        box-shadow: 0 7px 18px rgba(251,191,36,.25);
    }

    .kn-cta.active {
        outline: 2px solid rgba(255,255,255,.8);
        outline-offset: 3px;
    }

    .kn-auth-group {
        display: flex;
        align-items: center;
        gap: 12px;
    }

    .kn-auth-group form {
        margin: 0;
    }

    .kn-auth-button {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-height: 42px;
        padding: 9px 17px;
        border: 1px solid var(--kn-gold);
        border-radius: 9px;
        background: transparent;
        color: var(--kn-gold);
        font-size: .84rem;
        font-weight: 700;
        text-decoration: none;
        white-space: nowrap;
        cursor: pointer;
        transition: all .2s ease;
    }

    .kn-auth-button:hover {
        background: var(--kn-gold);
        color: var(--kn-deep);
        transform: translateY(-2px);
    }

    .kn-auth-button.active {
        background: var(--kn-gold);
        color: var(--kn-deep);
    }

    .kn-toggle {
        display: none;
        width: 42px;
        height: 40px;
        align-items: center;
        justify-content: center;
        border: 1px solid rgba(255,255,255,.35);
        border-radius: 9px;
        background: transparent;
        color: #fff;
        font-size: 1.3rem;
        cursor: pointer;
    }

    .kn-toggle:hover {
        background: rgba(255,255,255,.1);
    }

    .kn-brand:focus-visible,
    .kn-cta:focus-visible,
    .kn-auth-button:focus-visible,
    .kn-toggle:focus-visible {
        outline: 3px solid var(--kn-gold);
        outline-offset: 4px;
    }

    @media (max-width: 767.98px) {
        .kn-inner {
            min-height: 66px;
        }

        .kn-toggle {
            display: inline-flex;
        }

        .kn-menu {
            display: none;
            position: absolute;
            top: 100%;
            left: 0;
            right: 0;
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding: 20px 22px 24px;
            background: var(--kn-deep);
            border-bottom: 3px solid var(--kn-gold);
            box-shadow: 0 12px 20px rgba(0,0,0,.15);
        }

        .kn-menu.open {
            display: flex;
        }

        .kn-cta {
            width: 100%;
            padding: 12px;
        }

        .kn-auth-group {
            flex-direction: column;
            align-items: stretch;
            gap: 12px;
            padding-top: 12px;
            border-top: 1px solid rgba(255,255,255,.14);
        }

        .kn-auth-group form,
        .kn-auth-button {
            width: 100%;
        }

        .kn-auth-button {
            padding: 11px;
        }
    }
</style>

<header class="kn-navbar">
    <div class="container kn-inner">

        <a class="kn-brand" href="{{ url('/') }}">
            KursusKu<span>.</span>
        </a>

        <button
            type="button"
            class="kn-toggle"
            id="knToggle"
            aria-label="Buka menu"
            aria-expanded="false"
            aria-controls="knMenu">
            &#9776;
        </button>

        <nav class="kn-menu" id="knMenu">

            <a
                class="kn-cta {{ request()->is('/') ? 'active' : '' }}"
                href="{{ url('/') }}">
                Beranda
            </a>

            <a
                class="kn-cta {{ request()->routeIs('courses.*') ? 'active' : '' }}"
                href="{{ route('courses.index') }}">
                Daftar Kursus
            </a>

            <a
                class="kn-cta {{ request()->is('pendaftaran*') ? 'active' : '' }}"
                href="{{ url('/pendaftaran') }}">
                Pendaftaran
            </a>

            @auth
                <div class="kn-auth-group">

                    <a
                        class="kn-auth-button {{ request()->routeIs('profile', 'profile.edit') ? 'active' : '' }}"
                        href="{{ route('profile') }}">
                        Profil Saya
                    </a>

                    <form action="{{ route('logout') }}" method="POST">
                        @csrf

                        <button type="submit" class="kn-auth-button">
                            Logout
                        </button>
                    </form>

                </div>
            @else
                <a
                    class="kn-auth-button {{ request()->routeIs('login') ? 'active' : '' }}"
                    href="{{ route('login') }}">
                    Login
                </a>
            @endauth

        </nav>
    </div>
</header>

<script>
    (function () {
        const btn = document.getElementById('knToggle');
        const menu = document.getElementById('knMenu');

        if (!btn || !menu) return;

        function closeMenu() {
            menu.classList.remove('open');
            btn.setAttribute('aria-expanded', 'false');
            btn.setAttribute('aria-label', 'Buka menu');
        }

        function toggleMenu() {
            const isOpen = menu.classList.toggle('open');

            btn.setAttribute(
                'aria-expanded',
                isOpen ? 'true' : 'false'
            );

            btn.setAttribute(
                'aria-label',
                isOpen ? 'Tutup menu' : 'Buka menu'
            );
        }

        btn.addEventListener('click', toggleMenu);

        menu.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', closeMenu);
        });

        document.addEventListener('keydown', function (event) {
            if (event.key === 'Escape') {
                closeMenu();
            }
        });

        document.addEventListener('click', function (event) {
            if (
                !menu.contains(event.target) &&
                !btn.contains(event.target)
            ) {
                closeMenu();
            }
        });

        window.addEventListener('resize', function () {
            if (window.innerWidth > 767) {
                closeMenu();
            }
        });
    })();
</script>
