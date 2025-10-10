<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ config('app.name', 'Laravel') }}</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif
    <style>
        html,
        body {
            min-height: 100vh;
            margin: 0;
            padding: 0;
            background: #000;
            color: #fff;
            font-family: 'Instrument Sans', ui-sans-serif, system-ui, sans-serif;
            position: relative;
            overflow-x: hidden;
        }

        .starfall-bg {
            position: fixed;
            top: 0;
            left: 0;
            width: 100vw;
            height: 100vh;
            z-index: 0;
            pointer-events: none;
        }

        .navbar {
            width: 100%;
            display: flex;
            align-items: center;
            background: rgba(20, 20, 20, 0.7);
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.24);
            padding: 0.5rem 2rem;
            min-height: 64px;
            position: relative;
            z-index: 2;
            backdrop-filter: blur(8px);
        }

        .logo {
            height: 48px;
            width: auto;
            display: flex;
            align-items: center;
            filter: drop-shadow(0 2px 8px #fff2);
        }

        .header-container {
            width: 100%;
            max-width: 600px;
            margin: 3rem auto 0 auto;
            background: rgba(30, 30, 30, 0.6);
            border-radius: 1.5rem;
            padding: 2rem;
            box-shadow: 0 4px 32px 0 #000a, 0 1.5px 8px #fff1;
            backdrop-filter: blur(12px);
            z-index: 2;
            position: relative;
        }

        h1,
        h2,
        h3,
        h4,
        h5,
        h6,
        label,
        span,
        p,
        input,
        textarea,
        button {
            color: #fff !important;
        }

        h1 {
            text-align: center;
            font-size: 2rem;
            font-weight: bold;
            margin: 0;
            letter-spacing: 1px;
        }

        .modern-form {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }

        .modern-form input,
        .modern-form textarea {
            background: rgba(255, 255, 255, 0.08);
            border: 1.5px solid #fff2;
            border-radius: 0.7rem;
            padding: 0.9rem 1.2rem;
            font-size: 1.1rem;
            color: #fff;
            outline: none;
            transition: border 0.2s, box-shadow 0.2s;
            box-shadow: 0 1.5px 8px #fff1;
        }

        .modern-form input:focus,
        .modern-form textarea:focus {
            border: 1.5px solid #fff8;
            box-shadow: 0 2px 16px #fff2;
        }

        .modern-form button {
            padding: 0.9rem;
            font-size: 1.1rem;
            background: linear-gradient(90deg, #1b1b18 60%, #333 100%);
            color: #fff;
            border: none;
            border-radius: 0.7rem;
            font-weight: 600;
            letter-spacing: 1px;
            cursor: pointer;
            box-shadow: 0 2px 16px #fff1;
            transition: background 0.2s, box-shadow 0.2s;
        }

        .modern-form button:hover {
            background: linear-gradient(90deg, #333 0%, #1b1b18 100%);
            box-shadow: 0 4px 32px #fff2;
        }

        .pudiya-card {
            border: 1.5px solid #fff2;
            background: rgba(30, 30, 30, 0.7);
            border-radius: 1rem;
            padding: 1.5rem;
            margin-bottom: 1.5rem;
            box-shadow: 0 2px 16px #fff1;
            position: relative;
            backdrop-filter: blur(8px);
        }

        .pudiya-card strong {
            font-size: 1.2rem;
            color: #fff;
        }

        .pudiya-card span {
            color: #fff;
        }

        .pudiya-card .actions {
            position: absolute;
            top: 1.2rem;
            right: 1.2rem;
            display: flex;
            gap: 0.5rem;
        }

        .pudiya-card button {
            background: #222;
            border: none;
            padding: 0.4rem 0.9rem;
            border-radius: 0.4rem;
            color: #fff;
            font-weight: 500;
            cursor: pointer;
            transition: background 0.2s;
        }

        .pudiya-card button:hover {
            background: #444;
        }

        .pudiya-card button.delete {
            background: #d9534f;
        }

        .pudiya-card button.delete:hover {
            background: #b52a25;
        }

        .pudiya-card button.edit {
            background: #f0ad4e;
            color: #222;
        }

        .pudiya-card button.edit:hover {
            background: #f7c873;
        }
    </style>
</head>

<body>
    <canvas class="starfall-bg" id="starfall"></canvas>
    <nav class="navbar">
        <a href="/">
            <img src="/back2.jpg" alt="Logo" class="logo">
        </a>
    </nav>
    <div class="header-container">
        <h1>
            meka pudiyata pudiyak denna hadana website ekak wagema pudiyta honor ekk widihata dena page ekak
        </h1>
    </div>
    <div style="max-width:600px;margin:2rem auto;padding:2rem;background:rgba(30,30,30,0.6);border-radius:1.5rem;box-shadow:0 2px 16px #fff1;backdrop-filter:blur(8px);z-index:2;position:relative;">
        <h2 style="text-align:center;font-size:1.5rem;margin-bottom:1rem;letter-spacing:1px;">Add Pudiya</h2>
        <form id="pudiyaForm" class="modern-form">
            <input type="text" id="title" placeholder="Pudiya (Title)" required>
            <textarea id="description" placeholder="Pudiye Hati (Description)" required></textarea>
            <input type="text" id="denaPudiya" placeholder="Dena Pudiya" required>
            <button type="submit">Add Pudiya</button>
        </form>
        <div id="pudiyaList" style="margin-top:2rem;"></div>
    </div>
    <script>
        // Starfall animation
        const canvas = document.getElementById('starfall');
        const ctx = canvas.getContext('2d');
        let w = window.innerWidth,
            h = window.innerHeight;
        canvas.width = w;
        canvas.height = h;
        let stars = [];

        function randomStar() {
            return {
                x: Math.random() * w,
                y: Math.random() * h,
                len: 1 + Math.random() * 2,
                speed: 1 + Math.random() * 3,
                opacity: 0.5 + Math.random() * 0.5
            };
        }
        for (let i = 0; i < 120; i++) stars.push(randomStar());

        function drawStars() {
            ctx.clearRect(0, 0, w, h);
            ctx.save();
            ctx.globalCompositeOperation = 'lighter';
            for (let s of stars) {
                ctx.beginPath();
                ctx.moveTo(s.x, s.y);
                ctx.lineTo(s.x, s.y + s.len * 8);
                ctx.strokeStyle = `rgba(255,255,255,${s.opacity})`;
                ctx.lineWidth = 1.2;
                ctx.shadowBlur = 8;
                ctx.shadowColor = '#fff';
                ctx.stroke();
            }
            ctx.restore();
        }

        function animateStars() {
            for (let s of stars) {
                s.y += s.speed;
                if (s.y > h) {
                    s.x = Math.random() * w;
                    s.y = -10;
                    s.len = 1 + Math.random() * 2;
                    s.speed = 1 + Math.random() * 3;
                    s.opacity = 0.5 + Math.random() * 0.5;
                }
            }
            drawStars();
            requestAnimationFrame(animateStars);
        }
        window.addEventListener('resize', () => {
            w = window.innerWidth;
            h = window.innerHeight;
            canvas.width = w;
            canvas.height = h;
        });
        animateStars();

        // Pudiya CRUD
        window.firebaseConfig = @json(config('services.firebase'));
    </script>
    <script type="module">
        import {
            initializeApp
        } from 'https://www.gstatic.com/firebasejs/10.12.5/firebase-app.js';
        import {
            getFirestore,
            collection,
            addDoc,
            doc,
            updateDoc,
            deleteDoc,
            onSnapshot,
            serverTimestamp
        } from 'https://www.gstatic.com/firebasejs/10.12.5/firebase-firestore.js';

        const fbCfg = window.firebaseConfig;
        if (!fbCfg || !fbCfg.projectId) {
            console.warn('Firebase config missing. Set FIREBASE_* in .env');
        }
        const app = initializeApp(fbCfg);
        const db = getFirestore(app);

        const form = document.getElementById('pudiyaForm');
        const list = document.getElementById('pudiyaList');

        function renderList(snapshot) {
            list.innerHTML = '';
            if (snapshot.empty) {
                list.innerHTML = '<p style="text-align:center;color:#bbb;">No pudiya yet.</p>';
                return;
            }
            snapshot.forEach(d => {
                const data = d.data();
                const div = document.createElement('div');
                div.className = 'pudiya-card';
                div.innerHTML = `
                    <strong>${data.title || ''}</strong><br>
                    <span>${data.description || ''}</span><br>
                    <span style='color:#fff;'>Dena Pudiya: ${data.denaPudiya || ''}</span>
                    <div class='actions'>
                        <button class='edit' data-id='${d.id}'>Edit</button>
                        <button class='delete' data-id='${d.id}'>Delete</button>
                    </div>
                `;
                list.appendChild(div);
            });
            // Wire actions
            list.querySelectorAll('button.delete').forEach(btn => {
                btn.onclick = async () => {
                    if (confirm('Delete this pudiya?')) {
                        await deleteDoc(doc(db, 'pudiyas', btn.dataset.id));
                    }
                };
            });
            list.querySelectorAll('button.edit').forEach(btn => {
                btn.onclick = async () => {
                    const id = btn.dataset.id;
                    const card = btn.closest('.pudiya-card');
                    const title = prompt('Edit title', card.querySelector('strong').textContent) || '';
                    const spans = card.querySelectorAll('span');
                    const description = prompt('Edit description', spans[0]?.textContent || '') || '';
                    const denaPudiya = prompt('Edit dena pudiya', (spans[1]?.textContent || '').replace('Dena Pudiya: ', '')) || '';
                    await updateDoc(doc(db, 'pudiyas', id), {
                        title,
                        description,
                        denaPudiya
                    });
                };
            });
        }

        onSnapshot(collection(db, 'pudiyas'), renderList);

        form.onsubmit = async (e) => {
            e.preventDefault();
            const title = document.getElementById('title').value.trim();
            const description = document.getElementById('description').value.trim();
            const denaPudiya = document.getElementById('denaPudiya').value.trim();
            if (!title || !description || !denaPudiya) return;
            await addDoc(collection(db, 'pudiyas'), {
                title,
                description,
                denaPudiya,
                createdAt: serverTimestamp()
            });
            form.reset();
        };
    </script>
</body>

</html>