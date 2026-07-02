<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Reçu de Paiement - N° #00{{ $paiement->id }}</title>
    <style>
        body { 
            font-family: 'Helvetica Neue', Arial, sans-serif; 
            color: #333; 
            margin: 10px; 
            background-color: #fff; 
            font-size: 14px;
        }
        
        /* Remplacement du conteneur flex par une boîte standard */
        .receipt-box { 
            max-width: 100%; 
            margin: auto; 
            padding: 20px; 
            border: 2px dashed #3498db; 
            border-radius: 10px; 
        }

        /* Utilisation d'un tableau pour simuler le Header Flexbox display:space-between */
        .header-table {
            width: 100%;
            border-collapse: collapse;
            border-bottom: 2px solid #3498db;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header-table td {
            vertical-align: top;
            padding-bottom: 10px;
        }

        /* Style des tables de contenu */
        .details-table { 
            width: 100%; 
            margin-top: 25px; 
            border-collapse: collapse; 
        }
        .details-table th, .details-table td { 
            padding: 12px; 
            text-align: left; 
            border-bottom: 1px solid #ddd; 
        }
        .details-table th { 
            background-color: #f8f9fa; 
            color: #2c3e50;
        }
        
        /* Alignements */
        .text-right { text-align: right; }
        
        .total-box { 
            margin-top: 25px; 
            text-align: right; 
            font-size: 15px; 
            line-height: 1.6; 
        }
        .reste-a-payer { 
            font-size: 18px; 
            color: #e74c3c; 
            margin-top: 5px; 
            font-weight: bold; 
        }

        /* Remplacement de la zone signatures Flexbox par un tableau */
        .signatures-table { 
            width: 100%; 
            margin-top: 50px; 
            font-style: italic; 
        }
        .signatures-table td {
            width: 50%;
            vertical-align: top;
        }
        .space-signature {
            height: 70px; /* Espace pour que le parent ou caissier puisse signer physiquement */
        }
    </style>
</head>
<body>

    <div class="receipt-box">
        
        <table class="header-table">
            <tr>
                <td>
                    <h2 style="margin: 0 0 5px 0; color: #2c3e50;">SCOLARITÉ ÉLITE</h2>
                    <p style="margin: 0; color: #7f8c8d;">Ouagadougou, Burkina Faso</p>
                </td>
                <td class="text-right">
                    <h3 style="color: #3498db; margin: 0 0 10px 0; font-size: 18px;">REÇU DE PAIEMENT</h3>
                    <p style="margin: 4px 0;"><strong>N° Reçu :</strong> #00{{ $paiement->id }}</p>
                    <p style="margin: 4px 0;"><strong>Date :</strong> {{ $paiement->created_at->format('d/m/Y à H:i') }}</p>
                </td>
            </tr>
        </table>

        <div style="line-height: 1.7; margin-top: 10px;">
            <p style="margin: 5px 0;"><strong>Reçu de :</strong> M./Mme{{ $paiement->eleve->prenom }} {{ $paiement->eleve->nom }}</p>
            <p style="margin: 5px 0;"><strong>Classe :</strong> {{ $paiement->eleve->classe->nom ?? 'Non définie' }}</p>
            <p style="margin: 5px 0;"><strong>Mode de paiement :</strong> {{ $paiement->mode_paiement ?? 'Espèces' }}</p>
        </div>

        <table class="details-table">
            <thead>
                <tr>
                    <th>Libellé</th>
                    <th class="text-right" style="width: 200px;">Montant</th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <td>Frais de Scolarité Annuel (Tarif Public)</td>
                    <td class="text-right">{{ number_format($totalDu, 0, ',', ' ') }} FCFA</td>
                </tr>
                <tr>
                    <td><strong>Versement effectué ce jour</strong></td>
                    <td class="text-right" style="color: #2ecc71; font-weight: bold;">+ {{ number_format($paiement->montant, 0, ',', ' ') }} FCFA</td>
                </tr>
            </tbody>
        </table>

        <div class="total-box">
            <div>Total déjà payé (Cumul) : <strong>{{ number_format($totalPaye, 0, ',', ' ') }} FCFA</strong></div>
            <div class="reste-a-payer">
                Reste à Payer : {{ number_format($resteAPayer, 0, ',', ' ') }} FCFA
            </div>
        </div>

        <table class="signatures-table">
            <tr>
                <td>
                    <div>Le Caissier (Signature)</div>
                    <div class="space-signature"></div>
                </td>
                <td class="text-right">
                    <div>Le Parent (Signature)</div>
                    <div class="space-signature"></div>
                </td>
            </tr>
        </table>
        
    </div>

</body>
</html>