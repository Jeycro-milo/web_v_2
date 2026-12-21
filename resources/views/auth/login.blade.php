<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Cabildo Indígena de Yascual | Login</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/png" sizes="357x497" href="{{ asset('resguardo_de_yascual.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('resguardo_de_yascual.png') }}">
    <style>
        *{
            margin:0;
            padding:0;
            box-sizing:border-box;
            font-family: 'Segoe UI', sans-serif;
        }

        body{
            height:100vh;
            background: radial-gradient(circle at top, #0a2e36, #020b14);
            overflow:hidden;
            display:flex;
            align-items:center;
            justify-content:center;
            color:#fff;
        }

        canvas{
            position:fixed;
            top:0;
            left:0;
            z-index:0;
        }

        .login-box{
            position:relative;
            z-index:1;
            width:380px;
            padding:45px;
            border-radius:22px;
            background:rgba(255,255,255,0.08);
            backdrop-filter: blur(18px);
            box-shadow:0 30px 60px rgba(0,0,0,0.6);
            text-align:center;
            animation:fadeIn 1.2s ease;
        }

        @keyframes fadeIn{
            from{opacity:0; transform:translateY(40px);}
            to{opacity:1; transform:translateY(0);}
        }

        .logo{
            width:100px;
            height:100px;
            margin:0 auto 15px;
            border-radius:50%;
            background:conic-gradient(#f5c542, #2ecc71, #3498db, #f5c542);
            display:flex;
            align-items:center;
            justify-content:center;
            font-size:36px;
            font-weight:bold;
            color:#021c1f;
            animation:float 4s ease-in-out infinite;
        }

        @keyframes float{
            0%,100%{transform:translateY(0);}
            50%{transform:translateY(-12px);}
        }

        h1{
            font-size:22px;
            margin-bottom:6px;
        }

        p{
            font-size:14px;
            color:#d0d0d0;
            margin-bottom:28px;
        }

        .field{
            position:relative;
            margin-bottom:22px;
        }

        .field input{
            width:100%;
            padding:14px;
            border-radius:12px;
            border:none;
            outline:none;
            font-size:14px;
        }

        .field label{
            position:absolute;
            left:14px;
            top:50%;
            transform:translateY(-50%);
            color:#777;
            pointer-events:none;
            transition:0.3s;
            font-size:13px;
        }

        .field input:focus + label,
        .field input:not(:placeholder-shown) + label{
            top:-8px;
            font-size:11px;
            color:#f5c542;
        }

        button{
            width:100%;
            padding:15px;
            border:none;
            border-radius:14px;
            font-size:16px;
            font-weight:bold;
            background:linear-gradient(135deg, #f5c542, #f39c12);
            color:#021c1f;
            cursor:pointer;
            position:relative;
            overflow:hidden;
        }

        button span{
            position:absolute;
            border-radius:50%;
            background:rgba(255,255,255,0.6);
            transform:scale(0);
            animation:ripple 0.6s linear;
        }

        @keyframes ripple{
            to{
                transform:scale(4);
                opacity:0;
            }
        }

        .footer{
            margin-top:20px;
            font-size:12px;
            color:#cfcfcf;
        }

        .errors{
            text-align:left;
            font-size:12px;
            color:#ffb4b4;
            margin-bottom:12px;
        }

        .links{
            display:flex;
            justify-content:space-between;
            font-size:12px;
            color:#cfcfcf;
            margin-top:14px;
        }

        .links a{
            color:#f5c542;
            text-decoration:none;
        }

        .info-msg{
            font-size:13px;
            color:#a8e6cf;
            margin-bottom:14px;
            line-height:1.4;
            text-align:left;
        }

        button.btn-activate{
            width:100%;
            margin-top:14px;
            padding:14px 16px;
            border-radius:14px;
            font-size:15px;
            font-weight:700;
            background:transparent;
            border:2px solid rgba(245,197,66,0.75);
            color:#f5c542;
            cursor:pointer;
            transition:background .2s;
        }

        button.btn-activate:hover{
            background:rgba(245,197,66,0.12);
        }

        .activate-hint{
            margin-top:8px;
            font-size:11px;
            color:#9ca3af;
        }

        .modal-backdrop{
            display:none;
            position:fixed;
            inset:0;
            z-index:100;
            background:rgba(2,11,20,0.88);
            align-items:center;
            justify-content:center;
            padding:16px;
        }

        .modal-backdrop.open{ display:flex; }

        .modal-box{
            width:100%;
            max-width:400px;
            padding:28px;
            border-radius:22px;
            background:rgba(255,255,255,0.1);
            backdrop-filter:blur(18px);
            border:1px solid rgba(255,255,255,0.12);
            text-align:left;
        }

        .modal-box h2{
            font-size:18px;
            margin-bottom:6px;
        }

        .modal-box .sub{
            font-size:13px;
            color:#c8c8c8;
            margin-bottom:18px;
            line-height:1.4;
        }

        .modal-close{
            float:right;
            background:none;
            border:none;
            color:#fff;
            font-size:24px;
            line-height:1;
            cursor:pointer;
            padding:0 4px;
            width:auto;
        }

        .modal-box .field{ margin-bottom:18px; }
    </style>
</head>

<body>
    <canvas id="particles"></canvas>

    <div class="login-box">
        <div class="logo">CY</div>
        <h1>Cabildo Indígena de Yascual</h1>
        <p>Acceso al Sistema Institucional</p>

        @if (session('status'))
            <div class="errors">{{ session('status') }}</div>
        @endif

        @if (session('info'))
            <div class="info-msg">{{ session('info') }}</div>
        @endif

        @if ($errors->any() && ! old('from_activation'))
            <div class="errors">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form id="login-form" method="POST" action="{{ route('login') }}">
            @csrf
            <div class="field">
                <input type="email" name="email" required placeholder=" " value="{{ old('from_activation') ? '' : old('email') }}" autocomplete="username">
                <label>Correo</label>
            </div>

            <div class="field">
                <input type="password" name="password" required placeholder=" " autocomplete="current-password">
                <label>Contraseña</label>
            </div>

            <button type="submit">Ingresar</button>

            <div class="links">
                <label>
                    <input type="checkbox" name="remember"> Recordarme
                </label>
                @if (Route::has('password.request'))
                    <a href="{{ route('password.request') }}">¿Olvidaste tu contraseña?</a>
                @endif
            </div>
        </form>

        <button type="button" class="btn-activate" id="open-activate-modal">Activar</button>
        <p class="activate-hint">Si ya tienes el código del administrador, actívala aquí e iniciarás sesión al confirmar.</p>

        @if (Route::has('register'))
            <p class="activate-hint" style="margin-top:12px;">
                <a href="{{ route('register') }}" style="color:#f5c542;">Crear cuenta</a>
            </p>
        @endif

        <div class="modal-backdrop" id="activate-modal" role="dialog" aria-modal="true" aria-labelledby="activate-title">
            <div class="modal-box">
                <button type="button" class="modal-close" id="close-activate-modal" aria-label="Cerrar">&times;</button>
                <h2 id="activate-title">Activar cuenta</h2>
                <p class="sub">Correo con el que te registraste y el código que te envió el administrador. Al validar, <strong style="color:#f5c542;">entrarás automáticamente</strong>.</p>

                @if ($errors->any() && old('from_activation'))
                    <div class="errors" style="margin-bottom:12px;">
                        <ul>
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="{{ route('activation.verify') }}">
                    @csrf
                    <input type="hidden" name="from_activation" value="1">

                    <div class="field">
                        <input type="email" name="email" id="activation-email" required placeholder=" " value="{{ old('from_activation') ? old('email') : '' }}" autocomplete="email">
                        <label>Correo</label>
                    </div>

                    <div class="field">
                        <input type="text" name="code" id="activation-code" required placeholder=" " value="{{ old('from_activation') ? old('code') : '' }}" autocomplete="one-time-code" inputmode="numeric" maxlength="12">
                        <label>Código de activación</label>
                    </div>

                    <button type="submit">Activar e ingresar</button>
                </form>
            </div>
        </div>

        <div class="footer">
            © 2026 · Autoridad Indígena
        </div>
    </div>

    <script>
        const canvas = document.getElementById("particles");
        const ctx = canvas.getContext("2d");
        canvas.width = window.innerWidth;
        canvas.height = window.innerHeight;

        let particles = [];
        for(let i=0;i<70;i++){
            particles.push({
                x:Math.random()*canvas.width,
                y:Math.random()*canvas.height,
                r:Math.random()*2+1,
                dx:(Math.random()-0.5)*0.6,
                dy:(Math.random()-0.5)*0.6
            });
        }

        function animate(){
            ctx.clearRect(0,0,canvas.width,canvas.height);
            particles.forEach(p=>{
                ctx.beginPath();
                ctx.arc(p.x,p.y,p.r,0,Math.PI*2);
                ctx.fillStyle="rgba(245,197,66,0.7)";
                ctx.fill();
                p.x+=p.dx;
                p.y+=p.dy;
                if(p.x<0||p.x>canvas.width) p.dx*=-1;
                if(p.y<0||p.y>canvas.height) p.dy*=-1;
            });
            requestAnimationFrame(animate);
        }
        animate();

        const loginSubmit = document.querySelector('#login-form button[type="submit"]');
        if (loginSubmit) {
            loginSubmit.addEventListener("click",function(e){
                const circle = document.createElement("span");
                const size = Math.max(this.clientWidth,this.clientHeight);
                circle.style.width = circle.style.height = size+"px";
                circle.style.left = e.offsetX - size/2 + "px";
                circle.style.top = e.offsetY - size/2 + "px";
                this.appendChild(circle);
                setTimeout(()=>circle.remove(),600);
            });
        }

        const activateModal = document.getElementById('activate-modal');
        const openActivate = document.getElementById('open-activate-modal');
        const closeActivate = document.getElementById('close-activate-modal');

        function openActivationModal() {
            if (activateModal) activateModal.classList.add('open');
        }
        function closeActivationModal() {
            if (activateModal) activateModal.classList.remove('open');
        }

        if (openActivate) openActivate.addEventListener('click', openActivationModal);
        if (closeActivate) closeActivate.addEventListener('click', closeActivationModal);
        if (activateModal) {
            activateModal.addEventListener('click', function(e) {
                if (e.target === activateModal) closeActivationModal();
            });
        }

        @if (old('from_activation'))
            openActivationModal();
        @endif
    </script>
</body>
</html>
