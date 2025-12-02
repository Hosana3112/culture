<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Paiement</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #f8f9fa; }
        .payment-card { max-width: 500px; margin: 50px auto; }
    </style>
</head>
<body>
    <div class="container">
        <div class="card payment-card shadow">
            <div class="card-header bg-primary text-white">
                <h4 class="mb-0">Paiement sécurisé</h4>
            </div>
            
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                
                <form method="POST" action="{{ route('payment.process') }}">
                    @csrf
                    
                    <div class="mb-3">
                        <label for="amount" class="form-label">Montant (XOF)</label>
                        <input type="number" class="form-control" id="amount" name="amount" 
                               value="{{ old('amount', 1000) }}" min="100" required>
                        <div class="form-text">Minimum: 100 XOF</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="customer_name" class="form-label">Nom complet</label>
                        <input type="text" class="form-control" id="customer_name" name="customer_name" 
                               value="{{ old('customer_name') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="customer_email" class="form-label">Email</label>
                        <input type="email" class="form-control" id="customer_email" name="customer_email" 
                               value="{{ old('customer_email') }}" required>
                    </div>
                    
                    <div class="mb-3">
                        <label for="customer_phone" class="form-label">Téléphone</label>
                        <input type="text" class="form-control" id="customer_phone" name="customer_phone" 
                               value="{{ old('customer_phone') }}">
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control" id="description" name="description" rows="2">{{ old('description') }}</textarea>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-primary btn-lg">
                            Payer maintenant
                        </button>
                    </div>
                </form>
                
                <div class="mt-4 text-center">
                    <img src="https://fedapay.com/images/logo.png" alt="FedaPay" height="30">
                    <p class="text-muted small mt-2">
                        Paiement 100% sécurisé par FedaPay
                    </p>
                </div>
            </div>
        </div>
    </div>
    
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>