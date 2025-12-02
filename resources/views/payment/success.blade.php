<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement réussi</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <div class="container py-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card border-success text-center">
                    <div class="card-header bg-success text-white">
                        <h4><i class="bi bi-check-circle"></i> Paiement réussi</h4>
                    </div>
                    
                    <div class="card-body">
                        <div class="mb-4">
                            <i class="bi bi-check-circle-fill text-success" style="font-size: 4rem;"></i>
                        </div>
                        
                        <h3>Merci pour votre paiement !</h3>
                        
                        <div class="alert alert-success mt-4">
                            <p><strong>Référence:</strong> {{ $payment->reference }}</p>
                            <p><strong>Montant:</strong> {{ number_format($payment->amount, 0, ',', ' ') }} XOF</p>
                            <p><strong>Date:</strong> {{ $payment->paid_at->format('d/m/Y H:i') }}</p>
                            <p><strong>Méthode:</strong> {{ $payment->payment_method }}</p>
                        </div>
                        
                        <p>Un reçu a été envoyé à <strong>{{ $payment->customer_email }}</strong></p>
                        
                        <div class="mt-4">
                            <a href="{{ route('payment.form') }}" class="btn btn-primary">
                                Nouveau paiement
                            </a>
                            <a href="/" class="btn btn-outline-secondary">
                                Accueil
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>