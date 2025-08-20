<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rapport du Projet: {{ $project->name }}</title>
    <style>
        body {
            font-family: 'Helvetica', sans-serif;
            font-size: 12px;
            color: #333;
        }
        .container {
            width: 100%;
            margin: 0 auto;
        }
        .header {
            text-align: center;
            margin-bottom: 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 24px;
        }
        .header p {
            margin: 5px 0;
        }
        .section {
            margin-bottom: 25px;
        }
        .section-title {
            font-size: 16px;
            font-weight: bold;
            border-bottom: 2px solid #eee;
            padding-bottom: 5px;
            margin-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 8px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
            font-weight: bold;
        }
        .details-grid {
            display: table;
            width: 100%;
        }
        .details-grid-row {
            display: table-row;
        }
        .details-grid-cell {
            display: table-cell;
            padding: 5px;
        }
        .text-right {
            text-align: right;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>Rapport de Projet</h1>
            <p>Généré le: {{ now()->format('d/m/Y') }}</p>
        </div>

        <div class="section">
            <div class="section-title">Détails du Projet</div>
            <h2>{{ $project->name }}</h2>
            <p><strong>Adresse:</strong> {{ $project->address }}</p>
            <p><strong>Dates:</strong> du {{ $project->start_date?->format('d/m/Y') }} au {{ $project->end_date?->format('d/m/Y') }}</p>
            <p><strong>Budget Initial:</strong> {{ number_format($project->budget, 0, ',', ' ') }} FCFA</p>
            <p><strong>Statut:</strong> {{ $project->status }}</p>
        </div>

        <div class="section">
            <div class="section-title">Résumé Financier</div>
            @php
                $totalApprovedExpenses = $project->expenses->sum('amount');
                $totalPaid = $project->paymentSchedules->flatMap->payments->sum('amount');
            @endphp
            <table>
                <tr>
                    <td>Budget Initial</td>
                    <td class="text-right">{{ number_format($project->budget, 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td>Total des Dépenses Approuvées</td>
                    <td class="text-right">{{ number_format($totalApprovedExpenses, 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td><strong>Budget Restant</strong></td>
                    <td class="text-right"><strong>{{ number_format($project->budget - $totalApprovedExpenses, 0, ',', ' ') }} FCFA</strong></td>
                </tr>
                <tr>
                    <td>Total des Paiements Reçus</td>
                    <td class="text-right">{{ number_format($totalPaid, 0, ',', ' ') }} FCFA</td>
                </tr>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Dépenses Approuvées</div>
            <table>
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Type</th>
                        <th>Bénéficiaire</th>
                        <th class="text-right">Montant</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->expenses as $expense)
                        <tr>
                            <td>{{ $expense->date?->format('d/m/Y') }}</td>
                            <td>{{ $expense->type }}</td>
                            <td>{{ $expense->beneficiary }}</td>
                            <td class="text-right">{{ number_format($expense->amount, 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4">Aucune dépense approuvée.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="section">
            <div class="section-title">Échéancier de Paiement</div>
            <table>
                <thead>
                    <tr>
                        <th>Date d'échéance</th>
                        <th>Statut</th>
                        <th class="text-right">Montant Prévu</th>
                        <th class="text-right">Montant Payé</th>
                        <th class="text-right">Solde</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($project->paymentSchedules as $schedule)
                        <tr>
                            <td>{{ $schedule->due_date?->format('d/m/Y') }}</td>
                            <td>{{ $schedule->status->label() }}</td>
                            <td class="text-right">{{ number_format($schedule->amount, 0, ',', ' ') }} FCFA</td>
                            <td class="text-right">{{ number_format($schedule->payments->sum('amount'), 0, ',', ' ') }} FCFA</td>
                            <td class="text-right">{{ number_format($schedule->amount - $schedule->payments->sum('amount'), 0, ',', ' ') }} FCFA</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5">Aucun échéancier de paiement.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</body>
</html>
