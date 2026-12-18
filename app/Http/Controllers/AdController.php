<?php

namespace App\Http\Controllers;

use App\Models\Ad;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class AdController extends Controller
{
    public function index(Request $request)
    {
        $counts = [
            'all' => Ad::count(),
            'pending' => Ad::where('status', 'pending')->count(),
            'approved' => Ad::where('status', 'approved')->count(),
            'rejected' => Ad::where('status', 'rejected')->count(),
            'published' => Ad::where('status', 'published')->count(),
        ];

        $filters = $request->validate([
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', 'in:pending,approved,rejected,published'],
        ]);

        $adsQuery = Ad::query()->latest();

        if (! empty($filters['q'])) {
            $term = trim($filters['q']);
            $adsQuery->where(function ($query) use ($term) {
                $query->where('title', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('seller_name', 'like', "%{$term}%")
                    ->orWhere('seller_phone', 'like', "%{$term}%");
            });
        }

        if (! empty($filters['status'])) {
            $adsQuery->where('status', $filters['status']);
        }

        $ads = $adsQuery->paginate(10)->withQueryString();

        return view('dashboard', compact('counts', 'ads', 'filters'));
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'title' => ['required', 'string', 'max:180'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['nullable', 'numeric', 'min:0'],
            'category' => ['nullable', 'string', 'max:100'],
            'seller_name' => ['nullable', 'string', 'max:120'],
            'seller_phone' => ['nullable', 'string', 'max:40'],
            'source' => ['nullable', 'string', 'max:120'],
        ]);
        $data['source'] = $data['source'] ?: 'Saisie manuelle';
        $data['status'] = 'pending';
        Ad::create($data);

        return redirect()->route('dashboard')->with('success', 'Annonce enregistrée et envoyée en vérification.');
    }

    public function import(Request $request)
    {
        $request->validate([
            'csv_file' => ['required', 'file', 'mimes:csv,txt', 'max:2048'],
        ]);

        $path = $request->file('csv_file')->getRealPath();
        $handle = fopen($path, 'r');

        if ($handle === false) {
            return back()->withErrors(['csv_file' => 'Impossible de lire ce fichier.']);
        }

        $firstLine = fgets($handle);
        if ($firstLine === false) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'Le fichier CSV est vide.']);
        }

        $delimiter = substr_count($firstLine, ';') > substr_count($firstLine, ',') ? ';' : ',';
        rewind($handle);
        $headers = fgetcsv($handle, 0, $delimiter);

        if (! $headers) {
            fclose($handle);
            return back()->withErrors(['csv_file' => 'La première ligne doit contenir les noms des colonnes.']);
        }

        $headers = array_map(function ($header) {
            $header = preg_replace('/^\xEF\xBB\xBF/', '', (string) $header);
            return strtolower(trim($header));
        }, $headers);

        foreach (['title', 'description'] as $requiredHeader) {
            if (! in_array($requiredHeader, $headers, true)) {
                fclose($handle);
                return back()->withErrors(['csv_file' => "Colonne obligatoire manquante : {$requiredHeader}."]);
            }
        }

        $imported = 0;
        $duplicates = 0;
        $invalid = 0;
        $line = 1;
        $errors = [];

        while (($values = fgetcsv($handle, 0, $delimiter)) !== false) {
            $line++;
            if ($values === [null] || count(array_filter($values, fn ($value) => trim((string) $value) !== '')) === 0) {
                continue;
            }

            $row = [];
            foreach ($headers as $index => $header) {
                $row[$header] = isset($values[$index]) ? trim((string) $values[$index]) : null;
            }

            $data = [
                'title' => $row['title'] ?? '',
                'description' => $row['description'] ?? '',
                'price' => ($row['price'] ?? '') === '' ? null : str_replace([' ', ','], ['', '.'], $row['price']),
                'category' => $row['category'] ?? null,
                'seller_name' => $row['seller_name'] ?? null,
                'seller_phone' => $row['seller_phone'] ?? null,
            ];

            $validator = Validator::make($data, [
                'title' => ['required', 'string', 'max:180'],
                'description' => ['required', 'string', 'max:5000'],
                'price' => ['nullable', 'numeric', 'min:0'],
                'category' => ['nullable', 'string', 'max:100'],
                'seller_name' => ['nullable', 'string', 'max:120'],
                'seller_phone' => ['nullable', 'string', 'max:40'],
            ]);

            if ($validator->fails()) {
                $invalid++;
                if (count($errors) < 5) {
                    $errors[] = "Ligne {$line} : " . $validator->errors()->first();
                }
                continue;
            }

            $duplicateQuery = Ad::whereRaw('LOWER(title) = ?', [mb_strtolower($data['title'])]);
            if (! empty($data['seller_phone'])) {
                $duplicateQuery->where('seller_phone', $data['seller_phone']);
            }
            if ($duplicateQuery->exists()) {
                $duplicates++;
                continue;
            }

            $data['source'] = 'Import CSV';
            $data['status'] = 'pending';
            Ad::create($data);
            $imported++;
        }

        fclose($handle);

        $message = "{$imported} annonce(s) importée(s) et envoyée(s) en vérification. {$duplicates} doublon(s) ignoré(s), {$invalid} ligne(s) invalide(s).";
        if ($errors) {
            $message .= ' ' . implode(' ', $errors);
        }

        return redirect()->route('dashboard')->with('success', $message);
    }

    public function updateStatus(Request $request, Ad $ad)
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,rejected,pending'],
            'admin_note' => ['nullable', 'string', 'max:1000'],
        ]);
        $ad->update($data);

        return redirect()->route('dashboard')->with('success', 'Statut de l’annonce mis à jour.');
    }

    public function destroy(Ad $ad)
    {
        $ad->delete();
        return redirect()->route('dashboard')->with('success', 'Annonce supprimée.');
    }
}
