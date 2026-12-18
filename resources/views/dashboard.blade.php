<!doctype html>
<html lang="fr"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><title>Tableau de bord · Junior Market Bot</title><script src="https://cdn.tailwindcss.com"></script></head>
<body class="min-h-screen bg-slate-950 text-slate-100">
<header class="border-b border-white/10 bg-slate-900/80"><div class="mx-auto flex max-w-7xl items-center justify-between px-5 py-4"><div><p class="text-xs font-bold uppercase tracking-[.25em] text-blue-400">Junior Digital</p><h1 class="text-xl font-black">Junior Market Bot</h1></div><form method="POST" action="{{ route('logout') }}">@csrf<button class="rounded-xl border border-white/10 px-4 py-2 text-sm text-slate-300 hover:bg-white/5">Déconnexion</button></form></div></header>
<main class="mx-auto max-w-7xl space-y-8 px-5 py-8">
@if(session('success'))<div class="rounded-xl border border-emerald-500/30 bg-emerald-500/10 p-4 text-emerald-200">{{ session('success') }}</div>@endif
<div><p class="text-sm text-slate-400">Vue d’ensemble</p><h2 class="mt-1 text-3xl font-black">Tableau de bord</h2><p class="mt-2 text-slate-400">Ajoute les annonces, vérifie-les et décide lesquelles peuvent être publiées.</p></div>
<section class="grid gap-3 sm:grid-cols-2 lg:grid-cols-5">
@foreach([['Toutes',$counts['all']],['À vérifier',$counts['pending']],['Approuvées',$counts['approved']],['Refusées',$counts['rejected']],['Publiées',$counts['published']]] as $stat)
<div class="rounded-2xl border border-white/10 bg-slate-900 p-5"><p class="text-sm text-slate-400">{{ $stat[0] }}</p><p class="mt-2 text-3xl font-black">{{ $stat[1] }}</p></div>
@endforeach
</section>
<section class="grid gap-6 lg:grid-cols-[360px,1fr]">
<div class="h-fit rounded-2xl border border-white/10 bg-slate-900 p-5"><h3 class="text-lg font-bold">Ajouter une annonce</h3><p class="mb-5 mt-1 text-sm text-slate-400">Elle sera enregistrée avec le statut « À vérifier ».</p>
@if($errors->any())<div class="mb-4 rounded-xl bg-red-500/10 p-3 text-sm text-red-200">@foreach($errors->all() as $error)<p>{{ $error }}</p>@endforeach</div>@endif
<form method="POST" action="{{ route('ads.store') }}" class="space-y-3">@csrf
<input name="title" required maxlength="180" placeholder="Titre de l’annonce" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-3 text-sm">
<textarea name="description" required maxlength="5000" rows="4" placeholder="Description" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-3 text-sm"></textarea>
<div class="grid grid-cols-2 gap-3"><input name="price" type="number" min="0" step="1" placeholder="Prix (FCFA)" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-3 text-sm"><input name="category" placeholder="Catégorie" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-3 text-sm"></div>
<input name="seller_name" placeholder="Nom du vendeur (facultatif)" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-3 text-sm">
<input name="seller_phone" placeholder="Téléphone du vendeur (facultatif)" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-3 text-sm">
<input name="source" value="Saisie manuelle" placeholder="Source" class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-3 text-sm">
<button class="w-full rounded-xl bg-blue-600 px-4 py-3 font-bold hover:bg-blue-500">Enregistrer pour vérification</button></form>
<div class="my-6 border-t border-white/10"></div>
<h3 class="text-lg font-bold">Importer plusieurs annonces</h3>
<p class="mb-3 mt-1 text-sm text-slate-400">Importe un fichier CSV (maximum 2 Mo et 100 annonces conseillées). Chaque annonce sera ajoutée « À vérifier ».</p>
<form method="POST" action="{{ route('ads.import') }}" enctype="multipart/form-data" class="space-y-3">@csrf
<input type="file" name="csv_file" accept=".csv,text/csv" required class="block w-full text-sm text-slate-300 file:mr-3 file:rounded-lg file:border-0 file:bg-blue-600 file:px-3 file:py-2 file:font-semibold file:text-white">
<button class="w-full rounded-xl border border-blue-500/40 bg-blue-500/10 px-4 py-3 font-bold text-blue-200 hover:bg-blue-500/20">Importer le fichier CSV</button>
</form>
<div class="mt-4 rounded-xl bg-slate-950 p-3 text-xs leading-6 text-slate-400">
<p class="font-semibold text-slate-300">Colonnes obligatoires :</p>
<p>title, description</p>
<p class="mt-1 font-semibold text-slate-300">Colonnes facultatives :</p>
<p>price, category, seller_name, seller_phone</p>
<p class="mt-2">Séparateur accepté : virgule ou point-virgule. Les doublons (même titre et téléphone) sont ignorés.</p>
</div></div>
<div class="rounded-2xl border border-white/10 bg-slate-900 p-5"><div class="mb-5 flex flex-wrap items-center justify-between gap-3"><h3 class="text-lg font-bold">Annonces récentes</h3><span class="text-xs text-slate-500">{{ $ads->total() }} résultat(s)</span></div>
<form method="GET" action="{{ route('dashboard') }}" class="mb-5 grid gap-3 sm:grid-cols-[1fr,190px,auto,auto]">
<input type="search" name="q" value="{{ $filters['q'] ?? '' }}" maxlength="120" placeholder="Rechercher une annonce, un vendeur..." class="w-full rounded-xl border border-white/10 bg-slate-950 px-3 py-3 text-sm">
<select name="status" class="rounded-xl border border-white/10 bg-slate-950 px-3 py-3 text-sm"><option value="">Tous les statuts</option><option value="pending" @selected(($filters['status'] ?? '')==='pending')>À vérifier</option><option value="approved" @selected(($filters['status'] ?? '')==='approved')>Approuvées</option><option value="rejected" @selected(($filters['status'] ?? '')==='rejected')>Refusées</option><option value="published" @selected(($filters['status'] ?? '')==='published')>Publiées</option></select>
<button class="rounded-xl bg-blue-600 px-4 py-3 text-sm font-bold hover:bg-blue-500">Rechercher</button>
<a href="{{ route('dashboard') }}" class="rounded-xl border border-white/10 px-4 py-3 text-center text-sm text-slate-300 hover:bg-white/5">Effacer</a>
</form>
<div class="space-y-4">@forelse($ads as $ad)
<article class="rounded-xl border border-white/10 bg-slate-950/70 p-4"><div class="flex flex-wrap items-start justify-between gap-3"><div class="min-w-0 flex-1"><h4 class="font-bold">{{ $ad->title }}</h4><p class="mt-1 whitespace-pre-line text-sm text-slate-400">{{ $ad->description }}</p><p class="mt-3 text-xs text-slate-500">{{ $ad->category ?: 'Sans catégorie' }} · {{ $ad->seller_name ?: 'Vendeur non renseigné' }} · {{ $ad->seller_phone ?: 'Pas de téléphone' }}</p></div><span class="rounded-full px-3 py-1 text-xs font-semibold {{ $ad->status === 'approved' ? 'bg-emerald-500/15 text-emerald-300' : ($ad->status === 'rejected' ? 'bg-red-500/15 text-red-300' : ($ad->status === 'published' ? 'bg-blue-500/15 text-blue-300' : 'bg-amber-500/15 text-amber-300')) }}">{{ ['pending'=>'À vérifier','approved'=>'Approuvée','rejected'=>'Refusée','published'=>'Publiée'][$ad->status] ?? $ad->status }}</span></div>
@if($ad->price)<p class="mt-2 font-bold text-blue-300">{{ number_format((float)$ad->price, 0, ',', ' ') }} FCFA</p>@endif
<form method="POST" action="{{ route('ads.status', $ad) }}" class="mt-4 flex flex-wrap gap-2">@csrf @method('PATCH')
<select name="status" class="rounded-lg border border-white/10 bg-slate-900 px-3 py-2 text-xs"><option value="pending" @selected($ad->status==='pending')>À vérifier</option><option value="approved" @selected($ad->status==='approved')>Approuver</option><option value="rejected" @selected($ad->status==='rejected')>Refuser</option></select>
<input name="admin_note" value="{{ $ad->admin_note }}" placeholder="Note interne (facultatif)" class="min-w-0 flex-1 rounded-lg border border-white/10 bg-slate-900 px-3 py-2 text-xs">
<button class="rounded-lg bg-blue-600 px-3 py-2 text-xs font-bold">Mettre à jour</button></form>
<form method="POST" action="{{ route('ads.destroy', $ad) }}" class="mt-2" onsubmit="return confirm('Supprimer cette annonce ?')">@csrf @method('DELETE')<button class="text-xs text-red-400 hover:text-red-300">Supprimer</button></form></article>
@empty<div class="rounded-xl border border-dashed border-white/15 p-10 text-center text-sm text-slate-500">Aucune annonce pour le moment. Ajoute la première avec le formulaire.</div>@endforelse</div>
<div class="mt-5">{{ $ads->links() }}</div></div>
</section>
<p class="text-xs leading-6 text-slate-500">La validation est manuelle. L’approbation ne publie pas encore automatiquement sur Facebook : l’intégration Meta sera ajoutée après configuration des accès officiels de ta Page.</p>
</main></body></html>
