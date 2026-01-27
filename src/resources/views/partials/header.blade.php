<header class="header">
    <div class="header-logo">
        <img src="{{ asset('CoachTech_White 1.png') }}" alt="coachtech">
    </div>

    {{-- ログイン・登録・認証画面では非表示 --}}
    @if(!request()->routeIs(
        'login',
        'register',
        'verification.notice',
        'admin.login'
    ))

        {{-- 管理者 --}}
        @auth('admin')
            <nav>
                <ul class="header-nav">
                    <li>
                        <a class="header-nav__button"
                           href="{{ route('admin.attendance.list') }}">
                            勤怠一覧
                        </a>
                    </li>
                    <li>
                        <a class="header-nav__button"
                           href="{{ route('admin.staff.list') }}">
                            スタッフ一覧
                        </a>
                    </li>
                    <li>
                        @if(auth()->check() || auth('admin')->check())
                        <a class="header-nav__button"
                           href="{{ route('stamp_correction_request.list') }}">
                            申請一覧
                        </a>
                        @endif
                    </li>
                    <li>
                        <form method="POST" action="{{ route('admin.logout') }}">
                            @csrf
                            <button class="header-nav__button" type="submit">
                                ログアウト
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>

        {{-- 一般ユーザー --}}
        @elseif(auth()->check())
            <nav>
                <ul class="header-nav">
                    <li>
                        <a class="header-nav__button"
                           href="{{ route('attendance.index') }}">
                            勤怠
                        </a>
                    </li>
                    <li>
                        <a class="header-nav__button"
                           href="{{ route('attendance.list') }}">
                            勤怠一覧
                        </a>
                    </li>
                    <li>
                        <a class="header-nav__button"
                           href="{{ route('stamp_correction_request.list') }}">
                            申請
                        </a>
                    </li>
                    <li>
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <button class="header-nav__button" type="submit">
                                ログアウト
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        @endif

    @endif
</header>
