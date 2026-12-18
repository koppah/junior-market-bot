<!doctype html>
<html lang="fr">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Junior Market Bot</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { background: radial-gradient(circle at 15% 10%, #183b63 0, #0b1220 42%, #070b13 100%); }
        .glass { background: rgba(17, 29, 48, .78); border: 1px solid rgba(148, 163, 184, .16); backdrop-filter: blur(18px); }
    </style>
</head>
<body class="min-h-screen text-slate-100">
    <main class="mx-auto flex min-h-screen max-w-6xl items-center px-6 py-16">
        <section class="grid w-full gap-12 md:grid-cols-2 md:items-center">
            <div>
                <div class="mb-6 inline-flex items-center gap-2 rounded-full border border-blue-400/30 bg-blue-400/10 px-4 py-2 text-sm text-blue-200">
                    <span class="h-2 w-2 rounded-full bg-emerald-400"></span> Junior Digital · Gestion d'annonces
                </div>
                <h1 class="text-5xl font-black tracking-tight md:text-6xl">Junior Market <span class="text-blue-400">Bot</span></h1>
                <p class="mt-6 max-w-xl text-lg leading-8 text-slate-300">Préparez vos annonces, contrôlez chaque publication et gardez la main avant leur diffusion sur votre Page Facebook.</p>
                <div class="mt-8 flex flex-wrap gap-3">
                    <span class="rounded-xl bg-blue-500 px-5 py-3 font-semibold text-white">Validation humaine</span>
                    <span class="rounded-xl border border-white/15 px-5 py-3 text-slate-200">Publication contrôlée</span>
                </div>
            </div>
            <div class="glass rounded-3xl p-8 shadow-2xl shadow-blue-950/40">
                <div class="flex items-center justify-between">
                    <div><p class="text-sm text-slate-400">Espace de gestion</p><h2 class="mt-1 text-2xl font-bold">Votre tableau de bord</h2></div>
                    <div class="rounded-2xl bg-blue-500/15 p-3 text-2xl">✦</div>
                </div>
                <div class="mt-8 grid grid-cols-2 gap-4">
                    <div class="rounded-2xl bg-slate-900/70 p-5"><p class="text-sm text-slate-400">À vérifier</p><p class="mt-2 text-3xl font-bold">—</p></div>
                    <div class="rounded-2xl bg-slate-900/70 p-5"><p class="text-sm text-slate-400">Publiées</p><p class="mt-2 text-3xl font-bold">—</p></div>
                </div>
                <div class="mt-5 rounded-2xl border border-dashed border-slate-600 p-5 text-sm leading-6 text-slate-400">Le socle du projet est installé. Les prochaines étapes sont la base de données, l'authentification, la gestion des annonces et la connexion officielle à Meta.</div>
            </div>
        </section>
    </main>
</body>
</html>
