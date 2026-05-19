<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<style>
    body  { font-family: DejaVu Sans, sans-serif; font-size: 11px; color: #333; }
    h1    { font-size: 16px; color: #1a3a6b; margin-bottom: 4px; }
    .sub  { color: #666; font-size: 10px; margin-bottom: 20px; }
    table { width: 100%; border-collapse: collapse; }
    th    { background: #1a3a6b; color: white; padding: 6px 8px; font-size: 10px; text-align: left; }
    td    { padding: 5px 8px; border-bottom: 1px solid #eee; }
    tr:nth-child(even) td { background: #f9f9f9; }
    .num  { text-align: center; }
    .warn { color: #c00; font-weight: bold; }
    .footer { margin-top: 20px; font-size: 10px; color: #999; text-align: right; }
</style>
</head>
<body>
<h1>{{ $titre }}</h1>
<div class="sub">
    Année {{ $annee }} — Généré le {{ now()->format('d/m/Y à H:i') }} — Université
</div>

<table>
    <thead>
        <tr>
            <th>N°</th>
            <th>Nom & Prénom</th>
            <th>Matricule de solde</th>
            <th>Lieu d'affectation</th>
            <th class="num">Jours dus</th>
            <th class="num">Jours pris</th>
            <th class="num">Absences</th>
            <th class="num">Jours restants</th>
        </tr>
    </thead>
    <tbody>
        @foreach($agentsData as $i => $row)
        <tr>
            <td>{{ $i + 1 }}</td>
            <td>{{ $row['agent']->nom_complet }}</td>
            <td>{{ $row['agent']->matricule_solde }}</td>
            <td>{{ $row['agent']->lieu_affectation }}</td>
            <td class="num">{{ $row['jours_dus'] }}</td>
            <td class="num">{{ $row['jours_pris'] }}</td>
            <td class="num">{{ $row['absences'] }}</td>
            <td class="num {{ $row['restants'] <= 5 ? 'warn' : '' }}">
                {{ $row['restants'] }}
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="footer">
    Total agents : {{ count($agentsData) }} |
    Total jours dus : {{ collect($agentsData)->sum('jours_dus') }} |
    Total jours restants : {{ collect($agentsData)->sum('restants') }}
</div>
</body>
</html>
